@extends('layouts.admin')

@section('title', 'বই ও সংস্করণ পরিচালনা · DiplomaBooks BD')
@section('page-heading', 'বই, প্রকাশনী ও অধ্যায়')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-indigo-700"><i class="fa-solid fa-arrow-left"></i> বইয়ের তালিকায় ফিরুন</a>

        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-slate-100 bg-gradient-to-r from-indigo-50 to-violet-50 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-indigo-600">{{ $book->subject_code }} · {{ $book->department?->name }} · {{ $book->semester }}ম পর্ব</p>
                    <h2 class="mt-1 truncate text-xl font-extrabold text-slate-900 sm:text-2xl">{{ $book->title }}</h2>
                    <p class="mt-1 text-sm text-slate-500">প্রতিটি প্রকাশনী নিজস্ব অধ্যায় ও ফাইল রাখতে পারে।</p>
                </div>
                <span class="w-fit rounded-full px-3 py-1.5 text-xs font-bold {{ $book->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $book->is_published ? 'প্রকাশিত' : 'ড্রাফট' }}</span>
            </div>

            @if ($book->bookGroup)
                <div class="border-b border-slate-100 px-5 py-4 sm:px-7">
                    <p class="mb-2 text-xs font-bold text-slate-500">এই বইয়ের প্রকাশনী সংস্করণ</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($book->bookGroup->editions as $edition)
                            <a href="{{ route('admin.books.edit', $edition) }}" @class(['inline-flex items-center gap-2 rounded-xl border px-3 py-2 text-xs font-bold transition', 'border-indigo-300 bg-indigo-50 text-indigo-700' => $edition->is($book), 'border-slate-200 text-slate-600 hover:border-indigo-200 hover:text-indigo-700' => ! $edition->is($book)])>
                                <i class="fa-solid fa-book"></i>{{ $edition->publisherLabel() }}
                                <span class="rounded-full bg-white/80 px-2 py-0.5">{{ $edition->chapters_count ?? $edition->chapters->count() }} অধ্যায়</span>
                            </a>
                        @endforeach
                        <a href="{{ route('admin.books.create', ['title' => $book->title, 'subject_code' => $book->subject_code, 'department_id' => $book->department_id, 'semester' => $book->semester]) }}" class="inline-flex items-center gap-2 rounded-xl border border-dashed border-slate-300 px-3 py-2 text-xs font-semibold text-slate-500 transition hover:border-indigo-300 hover:text-indigo-700"><i class="fa-solid fa-plus"></i> অন্য প্রকাশনী যোগ করুন</a>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" class="space-y-5 p-5 sm:px-7 sm:py-7">
                @csrf
                @method('PATCH')
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <h3 class="font-bold text-slate-900">একই বইয়ের মূল তথ্য</h3>
                        <p class="mt-1 text-xs text-slate-500">নাম, কোড, বিভাগ বা পর্ব বদলালে এই বইয়ের সব publisher সংস্করণে বদলাবে।</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">বইয়ের নাম</label>
                        <input id="title" name="title" value="{{ old('title', $book->title) }}" required maxlength="255" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>
                    <div>
                        <label for="subject_code" class="mb-1.5 block text-sm font-semibold text-slate-700">বিষয় কোড</label>
                        <input id="subject_code" name="subject_code" value="{{ old('subject_code', $book->subject_code) }}" required maxlength="30" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                        <x-input-error :messages="$errors->get('subject_code')" class="mt-2" />
                    </div>
                    <div>
                        <label for="department_id" class="mb-1.5 block text-sm font-semibold text-slate-700">বিভাগ</label>
                        <select id="department_id" name="department_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected((string) old('department_id', $book->department_id) === (string) $department->id)>{{ $department->name }} ({{ $department->code }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
                    </div>
                    <div>
                        <label for="semester" class="mb-1.5 block text-sm font-semibold text-slate-700">পর্ব</label>
                        <select id="semester" name="semester" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                            @foreach (range(1, 8) as $semester)
                                <option value="{{ $semester }}" @selected((int) old('semester', $book->semester) === $semester)>{{ $semester }}ম পর্ব</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="publisher" class="mb-1.5 block text-sm font-semibold text-slate-700">এই সংস্করণের প্রকাশনী</label>
                        <select id="publisher" name="publisher" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                            <option value="haq" @selected(old('publisher', $book->publisher) === 'haq')>হক পাবলিকেশন্স</option>
                            <option value="technical" @selected(old('publisher', $book->publisher) === 'technical')>টেকনিক্যাল</option>
                            <option value="others" @selected(old('publisher', $book->publisher) === 'others')>অন্যান্য</option>
                        </select>
                        <x-input-error :messages="$errors->get('publisher')" class="mt-2" />
                    </div>
                    <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $book->is_published)) class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <label for="is_published" class="text-sm font-semibold text-slate-700">এই সংস্করণটি লাইব্রেরিতে প্রকাশ করুন</label>
                    </div>
                    @if ($book->cover_path)
                        <div class="sm:col-span-2"><img src="{{ Storage::disk('public')->url($book->cover_path) }}" alt="বর্তমান কভার" class="h-28 rounded-xl border border-slate-200 object-contain"></div>
                    @endif
                    <div class="sm:col-span-2">
                        <label for="cover" class="mb-1.5 block text-sm font-semibold text-slate-700">কভার ছবি বদলান <span class="font-normal text-slate-400">(ঐচ্ছিক)</span></label>
                        <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-indigo-700">
                        <x-input-error :messages="$errors->get('cover')" class="mt-2" />
                    </div>
                </div>
                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-700"><i class="fa-solid fa-floppy-disk"></i> মূল তথ্য সংরক্ষণ</button>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-7">
                <p class="text-xs font-bold uppercase tracking-[.16em] text-indigo-600">এই প্রকাশনী সংস্করণ</p>
                <h2 class="mt-1 text-xl font-bold text-slate-900">অধ্যায় ও কনটেন্ট ({{ $book->chapters->count() }})</h2>
                <p class="mt-1 text-sm text-slate-500">প্রতিটি অধ্যায় PDF হতে পারে, অথবা একাধিক স্ক্যান করা ছবি দিয়ে তৈরি হতে পারে।</p>
            </div>

            @forelse ($book->chapters as $chapter)
                <article class="border-b border-slate-100 last:border-b-0">
                    <div class="flex flex-col gap-4 p-5 sm:px-7 sm:py-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex items-center gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $chapter->format === 'pdf' ? 'bg-rose-50 text-rose-600' : 'bg-indigo-50 text-indigo-600' }}"><i class="fa-solid {{ $chapter->format === 'pdf' ? 'fa-file-pdf' : 'fa-images' }}"></i></span>
                                <div><p class="text-xs font-bold uppercase tracking-wide text-slate-400">অধ্যায় {{ $chapter->chapter_number }} · {{ strtoupper($chapter->format) }}</p><h3 class="font-bold text-slate-900">{{ $chapter->title }}</h3></div>
                            </div>
                            <form method="POST" action="{{ route('admin.books.chapters.destroy', [$book, $chapter]) }}" onsubmit="return confirm('এই অধ্যায় ও এর কনটেন্ট মুছে ফেলবেন?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50"><i class="fa-solid fa-trash-can mr-1"></i>অধ্যায় মুছুন</button>
                            </form>
                        </div>

                        <form method="POST" action="{{ route('admin.books.chapters.update', [$book, $chapter]) }}" enctype="multipart/form-data" class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto]">
                            @csrf
                            @method('PATCH')
                            <label><span class="sr-only">অধ্যায়ের নাম</span><input name="title" value="{{ $chapter->title }}" required maxlength="255" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-indigo-500"></label>
                            @if ($chapter->format === 'pdf')
                                <label><span class="sr-only">PDF ফাইল বদলান</span><input name="pdf_file" type="file" accept="application/pdf,.pdf" class="w-full rounded-xl border border-slate-200 bg-slate-50 p-2 text-xs file:mr-2 file:rounded-md file:border-0 file:bg-rose-50 file:px-2 file:py-1 file:font-bold file:text-rose-700"></label>
                            @else
                                <span class="flex items-center text-xs text-slate-500">{{ $chapter->pages->count() }}টি ছবি-পৃষ্ঠা</span>
                            @endif
                            <button type="submit" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-600 hover:border-indigo-200 hover:text-indigo-700">তথ্য সংরক্ষণ</button>
                        </form>

                        @if ($chapter->format === 'image')
                            <form method="POST" action="{{ route('admin.books.chapters.pages.store', [$book, $chapter]) }}" enctype="multipart/form-data" class="flex flex-col gap-3 rounded-2xl bg-indigo-50/60 p-4 sm:flex-row sm:items-end">
                                @csrf
                                <label class="min-w-0 flex-1"><span class="mb-1.5 block text-xs font-bold text-slate-700">এই অধ্যায়ে স্ক্যান পৃষ্ঠা যোগ করুন</span><input name="page_images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required class="block w-full rounded-xl border border-slate-200 bg-white p-2 text-xs file:mr-2 file:rounded-md file:border-0 file:bg-indigo-50 file:px-2 file:py-1 file:font-bold file:text-indigo-700"></label>
                                <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-indigo-700"><i class="fa-solid fa-plus mr-1"></i>পৃষ্ঠা যোগ</button>
                            </form>
                            <x-input-error :messages="$errors->get('page_images')" />
                            <x-input-error :messages="$errors->get('page_images.*')" />

                            @if ($chapter->pages->isNotEmpty())
                                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                                    @foreach ($chapter->pages as $page)
                                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                                            <img src="{{ route('books.stream.page', [$book, $page]) }}" alt="{{ $chapter->title }} · পৃষ্ঠা {{ $page->page_number }}" loading="lazy" class="h-36 w-full object-contain">
                                            <div class="flex items-center justify-between gap-2 border-t border-slate-200 px-3 py-2">
                                                <span class="text-xs font-semibold text-slate-600">পৃষ্ঠা {{ $page->page_number }}</span>
                                                <form method="POST" action="{{ route('admin.books.pages.destroy', [$book, $page]) }}" onsubmit="return confirm('এই পৃষ্ঠা মুছে ফেলবেন?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-rose-600 hover:bg-rose-50" aria-label="পৃষ্ঠা {{ $page->page_number }} মুছুন"><i class="fa-solid fa-trash-can"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                    </div>
                </article>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">এই সংস্করণে কোনো অধ্যায় নেই। নিচের ফর্ম দিয়ে যোগ করুন।</div>
            @endforelse
        </section>

        <section x-data="{ format: 'image' }" class="overflow-hidden rounded-3xl border border-indigo-200 bg-white shadow-sm">
            <div class="border-b border-indigo-100 bg-indigo-50/60 px-5 py-5 sm:px-7">
                <p class="text-xs font-bold uppercase tracking-[.16em] text-indigo-600">নতুন কনটেন্ট</p>
                <h2 class="mt-1 text-xl font-bold text-slate-900">আরেকটি অধ্যায় যোগ করুন</h2>
                <p class="mt-1 text-sm text-slate-500">অধ্যায়ের জন্য PDF ফাইল দিন অথবা একই অধ্যায়ের একাধিক পৃষ্ঠা-ছবি আপলোড করুন।</p>
            </div>
            <form method="POST" action="{{ route('admin.books.chapters.store', $book) }}" enctype="multipart/form-data" class="grid gap-5 p-5 sm:grid-cols-2 sm:px-7 sm:py-6">
                @csrf
                <div class="sm:col-span-2">
                    <label for="new_chapter_title" class="mb-1.5 block text-sm font-semibold text-slate-700">অধ্যায়ের নাম</label>
                    <input id="new_chapter_title" name="title" required maxlength="255" placeholder="যেমন: OSI ও TCP/IP মডেল" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                </div>
                <div>
                    <label for="new_chapter_format" class="mb-1.5 block text-sm font-semibold text-slate-700">অধ্যায়ের কনটেন্ট</label>
                    <select id="new_chapter_format" name="format" x-model="format" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100"><option value="image">একাধিক ছবি</option><option value="pdf">একটি PDF</option></select>
                </div>
                <div x-show="format === 'pdf'" x-cloak>
                    <label for="chapter_pdf" class="mb-1.5 block text-sm font-semibold text-slate-700">PDF ফাইল</label>
                    <input id="chapter_pdf" name="pdf_file" type="file" accept="application/pdf,.pdf" :required="format === 'pdf'" class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-sm file:mr-2 file:rounded-lg file:border-0 file:bg-rose-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-rose-700">
                </div>
                <div x-show="format === 'image'" x-cloak class="sm:col-span-2">
                    <label for="chapter_pages" class="mb-1.5 block text-sm font-semibold text-slate-700">এই অধ্যায়ের পৃষ্ঠা-ছবি</label>
                    <input id="chapter_pages" name="page_images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple :required="format === 'image'" class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-sm file:mr-2 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-indigo-700">
                </div>
                <div class="flex justify-end sm:col-span-2">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-700"><i class="fa-solid fa-plus"></i> অধ্যায় সংরক্ষণ</button>
                </div>
            </form>
        </section>
    </div>
@endsection
