<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookChapter;
use App\Models\BookGroup;
use App\Models\BookPage;
use App\Models\Department;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookController extends Controller
{
    public function books(Request $request): View
    {
        $validated = $request->validate([
            'publisher' => ['nullable', Rule::in(['haq', 'technical', 'others'])],
            'department' => ['nullable', 'integer', 'exists:departments,id'],
            'semester' => ['nullable', 'integer', 'between:1,8'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $search = isset($validated['q']) ? trim($validated['q']) : null;
        $search = $search !== '' ? $search : null;
        $publisher = $validated['publisher'] ?? null;

        /** @var \Closure(Builder|Relation): void $editionFilter */
        $editionFilter = static function ($query) use ($publisher): void {
            $query->where('is_published', true)
                ->when($publisher, fn ($editionQuery) => $editionQuery->where('publisher', $publisher));
        };

        $departments = Department::query()->orderBy('name')->get();

        $books = BookGroup::query()
            ->whereHas('editions', $editionFilter)
            ->with([
                'department',
                'editions' => static function ($query) use ($editionFilter): void {
                    $editionFilter($query);
                    $query->withCount('chapters');
                },
            ])
            ->when($validated['department'] ?? null, fn (Builder $query, $departmentId) => $query->where('department_id', $departmentId))
            ->when($validated['semester'] ?? null, fn (Builder $query, $semester) => $query->where('semester', $semester))
            ->when($search, function (Builder $query, string $term) {
                $escaped = DB::getPdo()
                    ? addcslashes($term, '%_\\')
                    : str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);

                $query->where(function (Builder $bookQuery) use ($escaped) {
                    $bookQuery->where('title', 'like', "%{$escaped}%")
                        ->orWhere('subject_code', 'like', "%{$escaped}%");
                });
            })
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('user.books.list', compact('books', 'departments'));
    }

    public function myBooks(Request $request): View
    {
        $user = $request->user();

        $myBooks = BookGroup::query()
            ->with('department')
            ->when($user?->department_id, fn (Builder $query, int|string $departmentId) => $query->where('department_id', $departmentId))
            ->when($user?->semester, fn (Builder $query, int|string $semester) => $query->where('semester', $semester))
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('user.books.my', compact('myBooks'));
    }

    public function show(Book $book): View
    {
        abort_unless($book->is_published, 404);
        $book->load(['department', 'bookGroup.editions', 'chapters.pages']);

        $chapters = $book->chapters;

        if ($chapters->isEmpty() && $book->format === 'pdf' && $book->pdf_path !== null) {
            $chapterList = collect([[
                'id' => null,
                'number' => 1,
                'title' => 'সম্পূর্ণ বই',
                'format' => 'pdf',
                'pdf_url' => route('books.stream.pdf', $book),
                'pages' => [],
            ]]);
        } else {
            $legacyPages = $chapters->isEmpty()
                ? $book->pages()->whereNull('book_chapter_id')->orderBy('page_number')->get()
                : collect();

            $chapterList = $chapters->map(fn (BookChapter $chapter): array => [
                'id' => $chapter->id,
                'number' => $chapter->chapter_number,
                'title' => $chapter->title,
                'format' => $chapter->format,
                'pdf_url' => $chapter->format === 'pdf' ? route('books.chapters.pdf', [$book, $chapter]) : null,
                'pages' => $chapter->pages->map(fn (BookPage $page): array => [
                    'id' => $page->id,
                    'number' => $page->page_number,
                    'title' => $page->chapter_title ?: $chapter->title,
                    'url' => route('books.stream.page', [$book, $page]),
                ])->values()->all(),
            ])->values();

            if ($chapters->isEmpty() && $legacyPages->isNotEmpty()) {
                $chapterList = collect([[
                    'id' => null,
                    'number' => 1,
                    'title' => 'সম্পূর্ণ বই',
                    'format' => 'image',
                    'pdf_url' => null,
                    'pages' => $legacyPages->map(fn (BookPage $page): array => [
                        'id' => $page->id,
                        'number' => $page->page_number,
                        'title' => $page->chapter_title ?: 'পৃষ্ঠা '.$page->page_number,
                        'url' => route('books.stream.page', [$book, $page]),
                    ])->values()->all(),
                ]]);
            }
        }

        return view('books.show', compact('book', 'chapterList'));
    }

    public function streamPdf(Book $book): StreamedResponse
    {
        abort_unless($book->is_published && $book->format === 'pdf' && $book->pdf_path, 404);
        abort_unless(Storage::disk('local')->exists($book->pdf_path), 404);

        return response()->stream(function () use ($book) {
            $stream = Storage::disk('local')->readStream($book->pdf_path);

            if ($stream !== false) {
                fpassthru($stream);
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="reader.pdf"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
        ]);
    }

    public function streamChapterPdf(Book $book, BookChapter $chapter): StreamedResponse
    {
        abort_unless(
            $book->is_published && $chapter->book_id === $book->id && $chapter->format === 'pdf' && $chapter->pdf_path,
            404,
        );
        abort_unless(Storage::disk('local')->exists($chapter->pdf_path), 404);

        return response()->stream(function () use ($chapter) {
            $stream = Storage::disk('local')->readStream($chapter->pdf_path);

            if ($stream !== false) {
                fpassthru($stream);
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="chapter.pdf"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
        ]);
    }

    public function streamPage(Book $book, BookPage $page): StreamedResponse
    {
        abort_unless($page->book_id === $book->id && $book->is_published, 404);
        abort_unless(Storage::disk('local')->exists($page->image_path), 404);

        return response()->stream(function () use ($page) {
            $stream = Storage::disk('local')->readStream($page->image_path);

            if ($stream !== false) {
                fpassthru($stream);
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => mime_content_type(Storage::disk('local')->path($page->image_path)) ?: 'application/octet-stream',
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
        ]);
    }
}
