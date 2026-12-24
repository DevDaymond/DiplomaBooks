<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('book_groups')) {
            Schema::create('book_groups', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('subject_code', 30);
                $table->foreignId('department_id')->constrained()->cascadeOnDelete();
                $table->unsignedTinyInteger('semester');
                $table->timestamps();

                $table->unique(['subject_code', 'department_id', 'semester', 'title'], 'book_groups_identity_unique');
            });
        }

        if (! Schema::hasColumn('books', 'book_group_id')) {
            Schema::table('books', function (Blueprint $table) {
                $table->foreignId('book_group_id')->nullable()->after('id')->constrained('book_groups')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('book_chapters')) {
            Schema::create('book_chapters', function (Blueprint $table) {
                $table->id();
                $table->foreignId('book_id')->constrained()->cascadeOnDelete();
                $table->unsignedSmallInteger('chapter_number');
                $table->string('title');
                $table->string('format', 20);
                $table->string('pdf_path')->nullable();
                $table->timestamps();

                $table->unique(['book_id', 'chapter_number']);
            });
        }

        if (! Schema::hasColumn('book_pages', 'book_chapter_id')) {
            Schema::table('book_pages', function (Blueprint $table) {
                $table->index('book_id', 'book_pages_book_id_index');
                $table->dropUnique('book_pages_book_id_page_number_unique');
                $table->foreignId('book_chapter_id')->nullable()->after('book_id')->constrained('book_chapters')->cascadeOnDelete();
                $table->unique(['book_chapter_id', 'page_number']);
            });
        }

        $legacyBooks = DB::table('books')->orderBy('id')->get();

        foreach ($legacyBooks as $legacyBook) {
            $bookGroupId = DB::table('book_groups')
                ->where('subject_code', $legacyBook->subject_code)
                ->where('department_id', $legacyBook->department_id)
                ->where('semester', $legacyBook->semester)
                ->where('title', $legacyBook->title)
                ->value('id');

            if ($bookGroupId === null) {
                $bookGroupId = DB::table('book_groups')->insertGetId([
                    'title' => $legacyBook->title,
                    'subject_code' => $legacyBook->subject_code,
                    'department_id' => $legacyBook->department_id,
                    'semester' => $legacyBook->semester,
                    'created_at' => $legacyBook->created_at,
                    'updated_at' => $legacyBook->updated_at,
                ]);
            }

            DB::table('books')->where('id', $legacyBook->id)->update(['book_group_id' => $bookGroupId]);

            $nextChapterNumber = 1;

            if ($legacyBook->format === 'pdf' && $legacyBook->pdf_path !== null) {
                DB::table('book_chapters')->insert([
                    'book_id' => $legacyBook->id,
                    'chapter_number' => $nextChapterNumber++,
                    'title' => 'সম্পূর্ণ বই',
                    'format' => 'pdf',
                    'pdf_path' => $legacyBook->pdf_path,
                    'created_at' => $legacyBook->created_at,
                    'updated_at' => $legacyBook->updated_at,
                ]);
            }

            $legacyPages = DB::table('book_pages')
                ->where('book_id', $legacyBook->id)
                ->orderBy('page_number')
                ->get()
                ->groupBy(fn (object $page): string => trim((string) $page->chapter_title) ?: '__untitled__');

            foreach ($legacyPages as $chapterTitle => $pages) {
                $title = $chapterTitle === '__untitled__' ? 'অধ্যায় '.$nextChapterNumber : $chapterTitle;
                $chapterId = DB::table('book_chapters')->insertGetId([
                    'book_id' => $legacyBook->id,
                    'chapter_number' => $nextChapterNumber++,
                    'title' => $title,
                    'format' => 'image',
                    'pdf_path' => null,
                    'created_at' => $legacyBook->created_at,
                    'updated_at' => $legacyBook->updated_at,
                ]);

                foreach ($pages as $page) {
                    DB::table('book_pages')->where('id', $page->id)->update([
                        'book_chapter_id' => $chapterId,
                        'chapter_title' => $title,
                    ]);
                }
            }

            if ($legacyPages->isEmpty() && $legacyBook->format === 'image') {
                DB::table('book_chapters')->insert([
                    'book_id' => $legacyBook->id,
                    'chapter_number' => $nextChapterNumber,
                    'title' => 'অধ্যায় 1',
                    'format' => 'image',
                    'pdf_path' => null,
                    'created_at' => $legacyBook->created_at,
                    'updated_at' => $legacyBook->updated_at,
                ]);
            }
        }

        Schema::table('books', function (Blueprint $table) {
            $table->unique(['book_group_id', 'publisher'], 'books_group_publisher_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasNewChapterPdfs = DB::table('book_chapters')
            ->join('books', 'books.id', '=', 'book_chapters.book_id')
            ->whereNotNull('book_chapters.pdf_path')
            ->where(function ($query) {
                $query->whereNull('books.pdf_path')
                    ->orWhereColumn('book_chapters.pdf_path', '!=', 'books.pdf_path');
            })
            ->exists();

        if ($hasNewChapterPdfs) {
            throw new RuntimeException('Move chapter PDF files back to book records before rolling back this migration.');
        }

        Schema::table('book_pages', function (Blueprint $table) {
            $table->dropUnique(['book_chapter_id', 'page_number']);
            $table->dropConstrainedForeignId('book_chapter_id');
            $table->unique(['book_id', 'page_number']);
            $table->dropIndex('book_pages_book_id_index');
        });

        Schema::dropIfExists('book_chapters');

        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique('books_group_publisher_unique');
            $table->dropConstrainedForeignId('book_group_id');
        });

        Schema::dropIfExists('book_groups');
    }
};
