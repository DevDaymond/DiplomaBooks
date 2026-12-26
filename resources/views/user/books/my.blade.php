<x-app-layout>
    @section('title', 'আমার বই - DiplomaBooks BD')

    @php($user = auth()->user())

    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        <section aria-label="আমার বইয়ের তালিকা">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">আমার বই</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        আপনার বিভাগ ও পর্ব অনুযায়ী নির্ধারিত বইগুলো নিচে দেখানো হয়েছে
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                    <span class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-slate-700 shadow-sm">
                        <i class="fa-solid fa-building-columns mr-1.5 text-indigo-600"></i>
                        {{ $user?->department?->name ?? 'বিভাগ সেট করা নেই' }}
                    </span>
                    <span class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-slate-700 shadow-sm">
                        <i class="fa-solid fa-layer-group mr-1.5 text-emerald-600"></i>
                        {{ $user?->semester ? $user->semester . 'ম পর্ব' : 'পর্ব সেট করা নেই' }}
                    </span>
                    <a href="{{ route('books.list') }}"
                        class="rounded-xl bg-slate-900 px-3.5 py-1.5 text-white transition hover:bg-indigo-700">
                        সব বই দেখুন
                    </a>
                </div>
            </div>

            @if ($myBooks->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                    <span
                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-xl text-indigo-500">
                        <i class="fa-solid fa-book-open"></i>
                    </span>
                    <h3 class="mt-4 font-bold text-slate-900">আপনার বিভাগ ও পর্বের কোনো বই পাওয়া যায়নি</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        প্রোফাইলে বিভাগ/পর্ব যাচাই করুন অথবা সম্পূর্ণ লাইব্রেরি ঘুরে দেখুন।
                    </p>
                    <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('books.list') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                            সব বই দেখুন <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @else
                <div class="mb-4 flex items-center justify-between text-xs text-slate-500">
                    <span>{{ number_format($myBooks->total()) }}টি বই পাওয়া গেছে</span>
                    <span>পাতা {{ $myBooks->currentPage() }} / {{ max(1, $myBooks->lastPage()) }}</span>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-2 sm:gap-5 xl:grid-cols-3 xl:gap-6">
                    @foreach ($myBooks as $bookGroup)
                        @php($coverEdition = $bookGroup->editions->first())
                        <article
                            class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/70">
                            @if ($coverEdition)
                                <a href="{{ route('books.show', $coverEdition) }}"
                                    class="relative flex h-32 items-center justify-center overflow-hidden bg-gradient-to-br from-indigo-100 via-violet-50 to-white p-2.5 sm:h-52 sm:p-4">
                                    @if ($coverEdition->cover_path)
                                        <img src="{{ Storage::disk('public')->url($coverEdition->cover_path) }}"
                                            alt="{{ $bookGroup->title }} বইয়ের কভার" loading="lazy"
                                            class="h-full w-full rounded-lg object-contain transition duration-300 group-hover:scale-[1.03] sm:rounded-xl">
                                    @else
                                        <span
                                            class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/80 text-2xl text-indigo-600 shadow-sm sm:h-20 sm:w-20 sm:rounded-3xl sm:text-3xl">
                                            <i class="fa-solid fa-book-open"></i>
                                        </span>
                                    @endif
                                    <span
                                        class="absolute left-2 top-2 rounded-md bg-indigo-600 px-1.5 py-0.5 text-[9px] font-bold text-white sm:left-3 sm:top-3 sm:rounded-lg sm:px-2.5 sm:py-1 sm:text-[10px]">
                                        {{ $bookGroup->editions->count() }} সংস্করণ
                                    </span>
                                    <span
                                        class="absolute right-2 top-2 rounded-md bg-white/90 px-1.5 py-0.5 text-[9px] font-bold text-slate-700 shadow-sm sm:right-3 sm:top-3 sm:rounded-lg sm:px-2 sm:py-1 sm:text-[10px]">
                                        {{ $bookGroup->subject_code }}
                                    </span>
                                </a>
                            @else
                                <div
                                    class="relative flex h-32 items-center justify-center overflow-hidden bg-gradient-to-br from-slate-100 to-white p-2.5 sm:h-52 sm:p-4">
                                    <span
                                        class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-2xl text-slate-400 shadow-sm sm:h-20 sm:w-20 sm:rounded-3xl sm:text-3xl">
                                        <i class="fa-solid fa-book-open"></i>
                                    </span>
                                    <span
                                        class="absolute right-2 top-2 rounded-md bg-white/90 px-1.5 py-0.5 text-[9px] font-bold text-slate-700 shadow-sm sm:right-3 sm:top-3 sm:rounded-lg sm:px-2 sm:py-1 sm:text-[10px]">
                                        {{ $bookGroup->subject_code }}
                                    </span>
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col p-3 sm:p-5">
                                <p class="truncate text-[10px] font-medium text-slate-500 sm:text-xs">
                                    {{ $bookGroup->department?->name ?? 'বিভাগ উল্লেখ নেই' }} ·
                                    {{ $bookGroup->semester }}ম
                                </p>
                                <h3
                                    class="mt-1 line-clamp-2 min-h-8 text-xs font-bold leading-snug text-slate-900 sm:min-h-12 sm:text-base">
                                    {{ $bookGroup->title }}
                                </h3>

                                @if ($bookGroup->editions->isNotEmpty())
                                    <div class="mt-2.5 space-y-1.5 sm:mt-4 sm:space-y-2">
                                        @foreach ($bookGroup->editions as $edition)
                                            <a href="{{ route('books.show', $edition) }}"
                                                class="flex items-center justify-between gap-1.5 rounded-lg border border-slate-200 px-2 py-1.5 text-[10px] font-semibold transition hover:border-indigo-300 hover:bg-indigo-50/50 sm:gap-3 sm:rounded-xl sm:px-3 sm:py-2.5 sm:text-xs">
                                                <span class="flex min-w-0 items-center gap-1.5 text-slate-700 sm:gap-2">
                                                    <i
                                                        class="fa-solid {{ $edition->publisher === 'haq' ? 'fa-book text-emerald-600' : 'fa-book-open text-indigo-600' }} shrink-0"></i>
                                                    <span class="truncate">{{ $edition->publisherLabel() }}</span>
                                                </span>
                                                <span
                                                    class="shrink-0 whitespace-nowrap text-[9px] text-slate-500 sm:text-xs">
                                                    {{ $edition->chapters_count ?? $edition->chapters()->count() }} অ.
                                                    <i
                                                        class="fa-solid fa-chevron-right ml-0.5 text-[8px] sm:ml-1 sm:text-[9px]"></i>
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="mt-3 text-xs text-slate-400">প্রকাশিত সংস্করণ নেই</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($myBooks->hasPages())
                    <div class="mt-7">{{ $myBooks->links() }}</div>
                @endif
            @endif
        </section>
    </div>
</x-app-layout>