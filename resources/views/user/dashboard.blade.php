<x-app-layout>
    @section('title', 'স্টুডেন্ট লাইব্রেরি - DiplomaBooks BD')

    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        <section class="relative isolate overflow-hidden rounded-[2rem] bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-600 px-6 py-8 text-white shadow-xl shadow-indigo-200/60 sm:px-10 sm:py-10 lg:px-12">
            <div class="absolute -right-16 -top-24 -z-10 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-28 left-1/3 -z-10 h-64 w-64 rounded-full bg-violet-300/20 blur-3xl"></div>
            <div class="relative flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-indigo-50"><i class="fa-solid fa-book-open-reader"></i> আপনার ডিজিটাল লাইব্রেরি</span>
                    <h1 class="mt-5 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">স্বাগতম, {{ auth()->user()->name }}</h1>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-indigo-100 sm:text-base">বিভাগ ও পর্ব অনুযায়ী বই খুঁজুন, অধ্যায় বাছুন এবং ফোন বা কম্পিউটারে সহজে পড়ুন।</p>
                </div>
                <div class="flex w-fit items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur-sm">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 text-xl"><i class="fa-solid fa-mobile-screen-button"></i></span>
                    <span><span class="block text-sm font-bold">যেকোনো ডিভাইসে পড়ুন</span><span class="block text-xs text-indigo-100">PDF ও স্ক্যান করা পৃষ্ঠা</span></span>
                </div>
            </div>
        </section>

        <section class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5" aria-label="লাইব্রেরির পরিসংখ্যান">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600"><i class="fa-solid fa-book-open"></i></span>
                <p class="mt-4 text-2xl font-bold text-slate-900">{{ number_format($stats['total']) }}</p>
                <p class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">পড়ার জন্য বই</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i class="fa-solid fa-building"></i></span>
                <p class="mt-4 text-2xl font-bold text-slate-900">{{ number_format($stats['publishers']) }}</p>
                <p class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">প্রকাশনী</p>
            </div>
            <div class="col-span-2 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:col-span-1 sm:p-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i class="fa-solid fa-graduation-cap"></i></span>
                <p class="mt-4 text-2xl font-bold text-slate-900">১ম–৮ম</p>
                <p class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">পর্ব অনুযায়ী সাজানো</p>
            </div>
        </section>

        <section class="mt-8" aria-label="বইয়ের সংগ্রহ">
            <div class="mb-5 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">বইয়ের সংগ্রহ</h2>
                    <p class="mt-1 text-sm text-slate-500">পছন্দের বই খুলে পড়া শুরু করুন</p>
                </div>
                <span class="mt-2 inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 sm:mt-0"><i class="fa-solid fa-circle-check"></i> সহজ পাঠক · মোবাইল উপযোগী</span>
            </div>

            <div class="mb-5 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <nav class="-mx-1 flex items-center gap-2 overflow-x-auto px-1 pb-1" aria-label="প্রকাশনী ফিল্টার">
                    <a href="{{ route('user.dashboard', array_filter(['q' => request('q'), 'semester' => request('semester')])) }}" @class(['shrink-0 rounded-xl px-4 py-2 text-sm font-semibold transition', 'bg-slate-900 text-white' => ! request('publisher'), 'bg-slate-100 text-slate-600 hover:bg-slate-200' => request('publisher')])>সব বই</a>
                    <a href="{{ route('user.dashboard', array_filter(['publisher' => 'haq', 'q' => request('q'), 'semester' => request('semester')])) }}" @class(['shrink-0 rounded-xl px-4 py-2 text-sm font-semibold transition', 'bg-emerald-600 text-white' => request('publisher') === 'haq', 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' => request('publisher') !== 'haq'])>হক পাবলিকেশন্স</a>
                    <a href="{{ route('user.dashboard', array_filter(['publisher' => 'technical', 'q' => request('q'), 'semester' => request('semester')])) }}" @class(['shrink-0 rounded-xl px-4 py-2 text-sm font-semibold transition', 'bg-blue-600 text-white' => request('publisher') === 'technical', 'bg-blue-50 text-blue-700 hover:bg-blue-100' => request('publisher') !== 'technical'])>টেকনিক্যাল</a>
                    <a href="{{ route('user.dashboard', array_filter(['publisher' => 'others', 'q' => request('q'), 'semester' => request('semester')])) }}" @class(['shrink-0 rounded-xl px-4 py-2 text-sm font-semibold transition', 'bg-violet-600 text-white' => request('publisher') === 'others', 'bg-violet-50 text-violet-700 hover:bg-violet-100' => request('publisher') !== 'others'])>অন্যান্য</a>
                </nav>

                <form method="GET" action="{{ route('user.dashboard') }}" class="grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-[minmax(0,1fr)_13rem_auto]">
                    @if (request('publisher'))<input type="hidden" name="publisher" value="{{ request('publisher') }}">@endif
                    <label class="relative">
                        <span class="sr-only">বই বা কোড খুঁজুন</span>
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="বইয়ের নাম বা বিষয় কোড লিখুন..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-8 pr-4 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                    </label>
                    <label>
                        <span class="sr-only">পর্ব নির্বাচন করুন</span>
                        <select name="semester" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                            <option value="">সকল পর্ব</option>
                            @foreach (range(1, 8) as $semester)
                                <option value="{{ $semester }}" @selected((string) request('semester') === (string) $semester)>{{ $semester }}ম পর্ব</option>
                            @endforeach
                        </select>
                    </label>
                    <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"><i class="fa-solid fa-filter mr-1.5"></i>খুঁজুন</button>
                </form>
            </div>

            @if ($books->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-xl text-indigo-500"><i class="fa-solid fa-book-open"></i></span>
                    <h3 class="mt-4 font-bold text-slate-900">এই খোঁজে কোনো বই পাওয়া যায়নি</h3>
                    <p class="mt-1 text-sm text-slate-500">ফিল্টার পরিবর্তন করুন অথবা পরে আবার দেখুন।</p>
                    <a href="{{ route('user.dashboard') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-indigo-600 hover:text-indigo-700">সব বই দেখুন <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            @else
                <div class="mb-4 flex items-center justify-between text-xs text-slate-500"><span>{{ number_format($books->total()) }}টি বই পাওয়া গেছে</span><span>পাতা {{ $books->currentPage() }} / {{ max(1, $books->lastPage()) }}</span></div>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-2 sm:gap-5 xl:grid-cols-3 xl:gap-6">
                    @foreach ($books as $bookGroup)
                        @php($coverEdition = $bookGroup->editions->first())
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/70">
                            <a href="{{ route('books.show', $coverEdition) }}" class="relative flex h-32 items-center justify-center overflow-hidden bg-gradient-to-br from-indigo-100 via-violet-50 to-white p-2.5 sm:h-52 sm:p-4">
                                @if ($coverEdition->cover_path)
                                    <img src="{{ Storage::disk('public')->url($coverEdition->cover_path) }}" alt="{{ $bookGroup->title }} বইয়ের কভার" loading="lazy" class="h-full w-full rounded-lg object-contain transition duration-300 group-hover:scale-[1.03] sm:rounded-xl">
                                @else
                                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/80 text-2xl text-indigo-600 shadow-sm sm:h-20 sm:w-20 sm:rounded-3xl sm:text-3xl"><i class="fa-solid fa-book-open"></i></span>
                                @endif
                                <span class="absolute left-2 top-2 rounded-md bg-indigo-600 px-1.5 py-0.5 text-[9px] font-bold text-white sm:left-3 sm:top-3 sm:rounded-lg sm:px-2.5 sm:py-1 sm:text-[10px]">{{ $bookGroup->editions->count() }} সংস্করণ</span>
                                <span class="absolute right-2 top-2 rounded-md bg-white/90 px-1.5 py-0.5 text-[9px] font-bold text-slate-700 shadow-sm sm:right-3 sm:top-3 sm:rounded-lg sm:px-2 sm:py-1 sm:text-[10px]">{{ $bookGroup->subject_code }}</span>
                            </a>
                
                            <div class="flex flex-1 flex-col p-3 sm:p-5">
                                <p class="truncate text-[10px] font-medium text-slate-500 sm:text-xs">{{ $bookGroup->department?->name ?? 'বিভাগ উল্লেখ নেই' }} · {{ $bookGroup->semester }}ম</p>
                                <h3 class="mt-1 line-clamp-2 min-h-8 text-xs font-bold leading-snug text-slate-900 sm:min-h-12 sm:text-base">{{ $bookGroup->title }}</h3>
                
                                <div class="mt-2.5 space-y-1.5 sm:mt-4 sm:space-y-2">
                                    @foreach ($bookGroup->editions as $edition)
                                        <a href="{{ route('books.show', $edition) }}" class="flex items-center justify-between gap-1.5 rounded-lg border border-slate-200 px-2 py-1.5 text-[10px] font-semibold transition hover:border-indigo-300 hover:bg-indigo-50/50 sm:gap-3 sm:rounded-xl sm:px-3 sm:py-2.5 sm:text-xs">
                                            <span class="flex min-w-0 items-center gap-1.5 text-slate-700 sm:gap-2">
                                                <i class="fa-solid {{ $edition->publisher === 'haq' ? 'fa-book text-emerald-600' : 'fa-book-open text-indigo-600' }} shrink-0"></i>
                                                <span class="truncate">{{ $edition->publisherLabel() }}</span>
                                            </span>
                                            <span class="shrink-0 whitespace-nowrap text-[9px] text-slate-500 sm:text-xs">{{ $edition->chapters_count }} অ. <i class="fa-solid fa-chevron-right ml-0.5 text-[8px] sm:ml-1 sm:text-[9px]"></i></span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($books->hasPages())
                    <div class="mt-7">{{ $books->links() }}</div>
                @endif
            @endif
        </section>
    </div>
</x-app-layout>
