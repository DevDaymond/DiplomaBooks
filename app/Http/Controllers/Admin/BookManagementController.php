<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookChapter;
use App\Models\BookGroup;
use App\Models\BookPage;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Notifications\NewBookPublishedNotification;
use Illuminate\Support\Facades\Notification;

use RuntimeException;
use Throwable;

class BookManagementController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Book::count(),
            'haq' => Book::where('publisher', 'haq')->count(),
            'technical' => Book::where('publisher', 'technical')->count(),
            'users' => User::count(),
            'pages' => BookPage::count(),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentBooks' => Book::query()->with('department')->withCount('pages')->latest()->limit(6)->get(),
        ]);
    }

    public function books(Request $request): View
    {
        $books = Book::query()
            ->with('department')
            ->withCount('pages')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->string('q')->toString();
                $query->where(function ($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('subject_code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('publisher'), fn ($query) => $query->where('publisher', $request->string('publisher')->toString()))
            ->when($request->filled('status'), fn ($query) => $query->where('is_published', $request->boolean('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create(): View
    {
        return view('admin.books.create', [
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subject_code' => ['required', 'string', 'max:30'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'semester' => ['required', 'integer', 'between:1,8'],
            'publisher' => ['required', 'in:haq,technical,others'],
            'format' => ['required', 'in:image,pdf'],
            'chapter_title' => ['required', 'string', 'max:255'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'pdf_file' => ['required_if:format,pdf', 'nullable', 'mimes:pdf', 'max:51200'],
            'page_images' => ['required_if:format,image', 'array', 'min:1'],
            'page_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $bookGroup = BookGroup::firstOrCreate([
            'subject_code' => $validated['subject_code'],
            'department_id' => $validated['department_id'],
            'semester' => $validated['semester'],
            'title' => $validated['title'],
        ]);

        if ($bookGroup->editions()->where('publisher', $validated['publisher'])->exists()) {
            return back()
                ->withErrors(['publisher' => 'এই বইয়ের এই প্রকাশনী সংস্করণটি আগে থেকেই আছে।'])
                ->withInput();
        }

        $coverPath = $request->hasFile('cover') ? $request->file('cover')->store('books/covers', 'public') : null;
        $pdfPath = $validated['format'] === 'pdf' ? $request->file('pdf_file')->store('books/pdfs', 'local') : null;

        if (($request->hasFile('cover') && ! $coverPath) || ($validated['format'] === 'pdf' && ! $pdfPath)) {
            throw new RuntimeException('বইয়ের ফাইল সংরক্ষণ করা যায়নি।');
        }

        try {
            $book = DB::transaction(function () use ($request, $validated, $bookGroup, $coverPath, $pdfPath): Book {
                $book = Book::create([
                    'book_group_id' => $bookGroup->id,
                    'title' => $validated['title'],
                    'subject_code' => $validated['subject_code'],
                    'department_id' => $validated['department_id'],
                    'semester' => $validated['semester'],
                    'publisher' => $validated['publisher'],
                    'format' => $validated['format'],
                    'cover_path' => $coverPath,
                    'pdf_path' => $pdfPath,
                    'is_published' => true,
                ]);

                $chapter = $book->chapters()->create([
                    'chapter_number' => 1,
                    'title' => $validated['chapter_title'],
                    'format' => $validated['format'],
                    'pdf_path' => $pdfPath,
                ]);

                if ($validated['format'] === 'image') {
                    foreach ($request->file('page_images') as $index => $image) {
                        $imagePath = $image->store("books/pages/{$book->id}", 'local');

                        if (! $imagePath) {
                            throw new RuntimeException('বইয়ের পৃষ্ঠা সংরক্ষণ করা যায়নি।');
                        }

                        $book->pages()->create([
                            'book_chapter_id' => $chapter->id,
                            'page_number' => $index + 1,
                            'chapter_title' => $chapter->title,
                            'image_path' => $imagePath,
                        ]);
                    }
                }

                return $book;
            });
        } catch (Throwable $exception) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            if ($pdfPath) {
                Storage::disk('local')->delete($pdfPath);
            }
            if (isset($book)) {
                Storage::disk('local')->deleteDirectory("books/pages/{$book->id}");
            }

            throw $exception;
        }

        $this->notifyMatchingUsers($book);
        return redirect()->route('admin.books.edit', $book)->with('success', 'বই সফলভাবে যোগ হয়েছে।');

    }

    public function edit(Book $book): View
    {
        $book->load(['department', 'bookGroup.editions', 'chapters.pages', 'pages']);

        return view('admin.books.edit', [
            'book' => $book,
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $wasPublished = $book->is_published;
        
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subject_code' => ['required', 'string', 'max:30'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'semester' => ['required', 'integer', 'between:1,8'],
            'publisher' => ['required', 'in:haq,technical,others'],
            'is_published' => ['nullable', 'boolean'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'pdf_file' => ['nullable', 'mimes:pdf', 'max:51200'],
            'extra_pages' => ['nullable', 'array'],
            'extra_pages.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $bookGroup = $book->bookGroup;

        if ($bookGroup !== null && $bookGroup->editions()
            ->where('publisher', $validated['publisher'])
            ->where('id', '!=', $book->id)
            ->exists()) {
            return back()
                ->withErrors(['publisher' => 'এই বইয়ের এই প্রকাশনী সংস্করণটি আগে থেকেই আছে।'])
                ->withInput();
        }

        if ($bookGroup !== null) {
            $bookGroup->update([
                'title' => $validated['title'],
                'subject_code' => $validated['subject_code'],
                'department_id' => $validated['department_id'],
                'semester' => $validated['semester'],
            ]);

            $bookGroup->editions()->update([
                'title' => $validated['title'],
                'subject_code' => $validated['subject_code'],
                'department_id' => $validated['department_id'],
                'semester' => $validated['semester'],
            ]);
        }

        $book->update([
            'title' => $validated['title'],
            'subject_code' => $validated['subject_code'],
            'department_id' => $validated['department_id'],
            'semester' => $validated['semester'],
            'publisher' => $validated['publisher'],
            'is_published' => $request->boolean('is_published'),
        ]);

        if ($request->hasFile('cover')) {
            $newCoverPath = $request->file('cover')->store('books/covers', 'public');
            if (! $newCoverPath) {
                throw new RuntimeException('কভার সংরক্ষণ করা যায়নি।');
            }
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }
            $book->update(['cover_path' => $newCoverPath]);
        }

        if ($request->hasFile('pdf_file')) {
            abort_unless($book->format === 'pdf', 422, 'শুধু PDF বইয়ের ফাইল পরিবর্তন করা যাবে।');
            $newPdfPath = $request->file('pdf_file')->store('books/pdfs', 'local');
            if (! $newPdfPath) {
                throw new RuntimeException('PDF সংরক্ষণ করা যায়নি।');
            }
            if ($book->pdf_path) {
                Storage::disk('local')->delete($book->pdf_path);
            }
            $book->update(['pdf_path' => $newPdfPath]);

            $book->chapters()->where('format', 'pdf')->orderBy('chapter_number')->first()?->update([
                'pdf_path' => $newPdfPath,
            ]);
        }

        if ($book->format === 'image' && $request->hasFile('extra_pages')) {
            $nextPage = (int) $book->pages()->max('page_number') + 1;
            foreach ($request->file('extra_pages') as $image) {
                $imagePath = $image->store("books/pages/{$book->id}", 'local');
                if (! $imagePath) {
                    throw new RuntimeException('নতুন পৃষ্ঠা সংরক্ষণ করা যায়নি।');
                }
                $book->pages()->create([
                    'page_number' => $nextPage++,
                    'image_path' => $imagePath,
                ]);
            }
        }
        
        if (! $wasPublished && $book->fresh()?->is_published) {
            $this->notifyMatchingUsers($book->fresh());
        }


        return back()->with('success', 'বইয়ের তথ্য আপডেট হয়েছে।');
    }

    public function storeChapter(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'format' => ['required', 'in:image,pdf'],
            'pdf_file' => ['required_if:format,pdf', 'nullable', 'mimes:pdf', 'max:51200'],
            'page_images' => ['required_if:format,image', 'array', 'min:1'],
            'page_images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $chapterNumber = (int) $book->chapters()->max('chapter_number') + 1;
        $pdfPath = $validated['format'] === 'pdf'
            ? $request->file('pdf_file')->store("books/chapters/{$book->id}", 'local')
            : null;
        $storedPagePaths = [];

        if ($validated['format'] === 'pdf' && ! $pdfPath) {
            throw new RuntimeException('অধ্যায়ের PDF সংরক্ষণ করা যায়নি।');
        }

        try {
            DB::transaction(function () use ($request, $validated, $book, $chapterNumber, $pdfPath, &$storedPagePaths): void {
                $chapter = $book->chapters()->create([
                    'chapter_number' => $chapterNumber,
                    'title' => $validated['title'],
                    'format' => $validated['format'],
                    'pdf_path' => $pdfPath,
                ]);

                if ($validated['format'] === 'image') {
                    foreach ($request->file('page_images') as $index => $image) {
                        $imagePath = $image->store("books/pages/{$book->id}/{$chapter->id}", 'local');

                        if (! $imagePath) {
                            throw new RuntimeException('অধ্যায়ের ছবি সংরক্ষণ করা যায়নি।');
                        }

                        $storedPagePaths[] = $imagePath;
                        $book->pages()->create([
                            'book_chapter_id' => $chapter->id,
                            'page_number' => $index + 1,
                            'chapter_title' => $chapter->title,
                            'image_path' => $imagePath,
                        ]);
                    }
                }
            });
        } catch (Throwable $exception) {
            if ($pdfPath) {
                Storage::disk('local')->delete($pdfPath);
            }
            Storage::disk('local')->delete($storedPagePaths);

            throw $exception;
        }

        return back()->with('success', 'অধ্যায় ও কনটেন্ট যোগ হয়েছে।');
    }

    public function updateChapter(Request $request, Book $book, BookChapter $chapter): RedirectResponse
    {
        abort_unless($chapter->book_id === $book->id, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'pdf_file' => ['nullable', 'mimes:pdf', 'max:51200'],
        ]);

        $chapter->update(['title' => $validated['title']]);
        $book->pages()->where('book_chapter_id', $chapter->id)->update(['chapter_title' => $validated['title']]);

        if ($request->hasFile('pdf_file')) {
            abort_unless($chapter->format === 'pdf', 422, 'শুধু PDF অধ্যায়ের ফাইল বদলানো যাবে।');
            $newPdfPath = $request->file('pdf_file')->store("books/chapters/{$book->id}", 'local');
            if (! $newPdfPath) {
                throw new RuntimeException('PDF সংরক্ষণ করা যায়নি।');
            }
            if ($chapter->pdf_path) {
                Storage::disk('local')->delete($chapter->pdf_path);
            }
            $chapter->update(['pdf_path' => $newPdfPath]);
        }

        return back()->with('success', 'অধ্যায়ের তথ্য আপডেট হয়েছে।');
    }

    public function storeChapterPages(Request $request, Book $book, BookChapter $chapter): RedirectResponse
    {
        abort_unless($chapter->book_id === $book->id && $chapter->format === 'image', 404);

        $validated = $request->validate([
            'page_images' => ['required', 'array', 'min:1'],
            'page_images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $nextPageNumber = (int) $chapter->pages()->max('page_number') + 1;
        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, $book, $chapter, $nextPageNumber, &$storedPaths): void {
                foreach ($request->file('page_images') as $index => $image) {
                    $imagePath = $image->store("books/pages/{$book->id}/{$chapter->id}", 'local');

                    if (! $imagePath) {
                        throw new RuntimeException('অধ্যায়ের পৃষ্ঠা সংরক্ষণ করা যায়নি।');
                    }

                    $storedPaths[] = $imagePath;
                    $book->pages()->create([
                        'book_chapter_id' => $chapter->id,
                        'page_number' => $nextPageNumber + $index,
                        'chapter_title' => $chapter->title,
                        'image_path' => $imagePath,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPaths);
            throw $exception;
        }

        return back()->with('success', 'অধ্যায়ের পৃষ্ঠা যোগ হয়েছে।');
    }

    public function destroyChapter(Book $book, BookChapter $chapter): RedirectResponse
    {
        abort_unless($chapter->book_id === $book->id, 404);

        if ($chapter->pdf_path) {
            Storage::disk('local')->delete($chapter->pdf_path);
        }

        Storage::disk('local')->deleteDirectory("books/pages/{$book->id}/{$chapter->id}");
        $chapter->delete();

        return back()->with('success', 'অধ্যায় মুছে ফেলা হয়েছে।');
    }

    public function updateChapterTitle(Request $request, Book $book, BookPage $page): RedirectResponse
    {
        abort_unless($page->book_id === $book->id, 404);

        $validated = $request->validate([
            'chapter_title' => ['nullable', 'string', 'max:160'],
        ]);

        $page->update(['chapter_title' => $validated['chapter_title']]);

        return back()->with('success', 'অধ্যায়ের শিরোনাম সংরক্ষিত হয়েছে।');
    }

    public function storePages(Request $request, Book $book): RedirectResponse
    {
        abort_unless($book->format === 'image', 422, 'শুধু ছবি-ভিত্তিক বইয়ে পৃষ্ঠা যোগ করা যাবে।');

        $validated = $request->validate([
            'page_images' => ['required', 'array', 'min:1'],
            'page_images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $chapter = $book->chapters()->where('format', 'image')->orderBy('chapter_number')->first();

        if ($chapter === null) {
            $chapter = $book->chapters()->create([
                'chapter_number' => (int) $book->chapters()->max('chapter_number') + 1,
                'title' => 'নতুন অধ্যায়',
                'format' => 'image',
            ]);
        }

        $nextPageNumber = (int) $chapter->pages()->max('page_number') + 1;
        $storedPaths = [];

        try {
            DB::transaction(function () use ($book, $chapter, $request, $nextPageNumber, &$storedPaths): void {
                foreach ($request->file('page_images') as $index => $image) {
                    $imagePath = $image->store("books/pages/{$book->id}", 'local');

                    if (! $imagePath) {
                        throw new RuntimeException('বইয়ের পৃষ্ঠা সংরক্ষণ করা যায়নি।');
                    }

                    $storedPaths[] = $imagePath;
                    $book->pages()->create([
                        'book_chapter_id' => $chapter->id,
                        'page_number' => $nextPageNumber + $index,
                        'chapter_title' => $chapter->title,
                        'image_path' => $imagePath,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPaths);
            throw $exception;
        }

        return back()->with('success', 'নতুন পৃষ্ঠাগুলো যোগ হয়েছে।');
    }

    public function destroyPage(Book $book, BookPage $page): RedirectResponse
    {
        abort_unless($page->book_id === $book->id, 404);

        Storage::disk('local')->delete($page->image_path);
        $page->delete();

        return back()->with('success', 'বইয়ের পৃষ্ঠা মুছে ফেলা হয়েছে।');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $book->load(['chapters.pages']);

        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }
        if ($book->pdf_path) {
            Storage::disk('local')->delete($book->pdf_path);
        }
        Storage::disk('local')->deleteDirectory("books/pages/{$book->id}");
        foreach ($book->chapters as $chapter) {
            if ($chapter->pdf_path && $chapter->pdf_path !== $book->pdf_path) {
                Storage::disk('local')->delete($chapter->pdf_path);
            }
            Storage::disk('local')->deleteDirectory("books/pages/{$book->id}/{$chapter->id}");
        }

        $bookGroup = $book->bookGroup;

        $book->delete();

        if ($bookGroup !== null && ! $bookGroup->editions()->exists()) {
            $bookGroup->delete();
        }

        return back()->with('success', 'বই মুছে ফেলা হয়েছে।');
    }
    
    
    
    
    private function notifyMatchingUsers(Book $book): void
    {
        if (! $book->is_published) {
            return;
        }
    
        DB::afterCommit(function () use ($book): void {
            $book->loadMissing('department');
    
            User::query()
                ->select(['id', 'department_id', 'semester'])
                ->where('department_id', $book->department_id)
                ->where('semester', $book->semester)
                ->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', ['admin', 'super-admin']))
                ->chunkById(200, function ($users) use ($book): void {
                    Notification::send($users, new NewBookPublishedNotification($book));
                });
        });
    }

}
