<x-app-layout>
    @section('title', $book->title.' · '.$book->publisherLabel().' · DiplomaBooks BD')

    <div
        x-data="bookReader({ chapters: @js($chapterList) })"
        x-init="init()"
        @keydown.window.left.prevent="previousPage()"
        @keydown.window.right.prevent="nextPage()"
        @keydown.window.escape="sidebarOpen = false"
        class="fixed inset-0 z-40 flex h-[100dvh] max-h-[100dvh] flex-col overflow-hidden overscroll-none bg-slate-950 text-white"
        @contextmenu.prevent
    >
        <!-- Header -->
        <header class="z-30 shrink-0 border-b border-white/10 bg-slate-950/95 px-3 py-2 backdrop-blur sm:px-5">
            <div class="flex min-h-12 items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-3">
                    <a href="{{ route('user.dashboard') }}"
                       class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-slate-200 transition hover:bg-white/15"
                       aria-label="লাইব্রেরিতে ফিরুন">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>

                    <div class="min-w-0">
                        <h1 class="truncate text-sm font-bold sm:text-base">{{ $book->title }}</h1>
                        <p class="truncate text-[11px] text-slate-400 sm:text-xs">
                            বিষয় কোড {{ $book->subject_code }} · {{ $book->department?->name }} · {{ $book->semester }}ম পর্ব
                        </p>
                    </div>
                </div>

                <a href="{{ route('ai.exam') }}"
                   class="flex h-10 shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-3 text-xs font-bold text-white transition hover:bg-indigo-500"
                   aria-label="AI কুইজ">
                    <i class="fa-solid fa-robot"></i>
                    <span class="hidden sm:inline">AI কুইজ</span>
                </a>
                <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="flex h-9 shrink-0 items-center gap-2 rounded-lg border border-white/10 bg-white/5 px-3 text-xs font-bold text-white hover:bg-white/10 lg:hidden"
                    >
                        <i class="fa-solid fa-bars"></i>
                    </button>
            </div>

            @if ($book->bookGroup && $book->bookGroup->editions->where('is_published', true)->count() > 1)
                <nav class="mx-auto mt-2 flex max-w-7xl gap-2 overflow-x-auto pb-1" aria-label="প্রকাশনী সংস্করণ বাছাই">
                    @foreach ($book->bookGroup->editions->where('is_published', true) as $edition)
                        <a href="{{ route('books.show', $edition) }}"
                           @class([
                               'shrink-0 rounded-lg border px-3 py-1.5 text-[11px] font-bold transition',
                               'border-indigo-400 bg-indigo-500/20 text-indigo-100' => $edition->is($book),
                               'border-white/10 bg-white/5 text-slate-300 hover:bg-white/10' => ! $edition->is($book),
                           ])>
                            {{ $edition->publisherLabel() }} সংস্করণ
                        </a>
                    @endforeach
                </nav>
            @endif
        </header>

        <div class="flex min-h-0 flex-1 overflow-hidden">
            <!-- Desktop chapter sidebar -->
            <aside class="hidden w-72 shrink-0 flex-col border-r border-white/10 bg-slate-900 lg:flex">
                <div class="border-b border-white/10 px-5 py-5">
                    <p class="text-[10px] font-bold uppercase tracking-[.18em] text-indigo-300">{{ $book->publisherLabel() }} সংস্করণ</p>
                    <h2 class="mt-1 font-bold text-white">অধ্যায়সমূহ</h2>
                    <p class="mt-1 text-xs text-slate-400">{{ $chapterList->count() }}টি অধ্যায়</p>
                </div>

                @if ($chapterList->isNotEmpty())
                    <nav class="min-h-0 flex-1 space-y-1 overflow-y-auto overscroll-contain p-3" aria-label="অধ্যায় তালিকা">
                        @foreach ($chapterList as $index => $chapter)
                            <button
                                type="button"
                                @click="selectChapter({{ $index }})"
                                :aria-current="chapterIndex === {{ $index }} ? 'true' : null"
                                :class="chapterIndex === {{ $index }} ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/5'"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left transition"
                            >
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-xs font-bold">{{ $chapter['number'] }}</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-xs font-semibold">{{ $chapter['title'] }}</span>
                                    <span class="mt-0.5 block text-[10px] opacity-70">
                                        {{ $chapter['format'] === 'pdf' ? 'PDF অধ্যায়' : count($chapter['pages'] ?? []).'টি ছবি-পৃষ্ঠা' }}
                                    </span>
                                </span>
                            </button>
                        @endforeach
                    </nav>
                @else
                    <p class="p-5 text-sm text-slate-400">এই সংস্করণে অধ্যায় যোগ হয়নি।</p>
                @endif

                <div class="shrink-0 border-t border-white/10 p-4">
                    <div class="rounded-2xl bg-white/5 p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">প্রকাশনী</p>
                        <p class="mt-1 text-xs font-semibold text-white">{{ $book->publisherLabel() }}</p>
                    </div>
                </div>
            </aside>

            <!-- Mobile contents drawer -->
            <div
                x-cloak
                x-show="sidebarOpen"
                x-transition.opacity
                class="fixed inset-0 z-[100] lg:hidden"
                aria-label="Book contents drawer"
            >
                <button type="button"
                        class="absolute inset-0 h-full w-full cursor-default bg-black/70 backdrop-blur-sm"
                        @click="sidebarOpen = false"
                        aria-label="Close contents"></button>

                <aside
                    x-show="sidebarOpen"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="-translate-x-full"
                    x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="-translate-x-full"
                    class="absolute inset-y-0 left-0 flex w-[86%] max-w-[350px] flex-col border-r border-white/10 bg-slate-950 shadow-2xl"
                >
                    <div class="flex shrink-0 items-center justify-between border-b border-white/10 px-4 py-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-indigo-400">{{ $book->publisherLabel() }} সংস্করণ</p>
                            <h2 class="mt-1 text-base font-bold text-white">Book Contents</h2>
                            <p class="mt-1 text-xs text-slate-400">{{ $chapterList->count() }}টি অধ্যায়</p>
                        </div>

                        <button type="button"
                                @click="sidebarOpen = false"
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-white hover:bg-white/15"
                                aria-label="Close sidebar">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <nav class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-3" aria-label="অধ্যায় ও পৃষ্ঠা">
                        <div class="space-y-2">
                            <template x-for="(chapter, index) in chapters" :key="chapter.id ?? index">
                                <div class="overflow-hidden rounded-xl border border-white/5 bg-white/[0.03]">
                                    <button
                                        type="button"
                                        @click="toggleChapter(index)"
                                        class="flex w-full items-center gap-3 px-3 py-3 text-left transition hover:bg-white/5"
                                    >
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-500/15 text-xs font-bold text-indigo-300"
                                              x-text="chapter.number ?? (index + 1)"></span>

                                        <span class="min-w-0 flex-1">
                                            <span class="block truncate text-xs font-bold text-white" x-text="chapter.title"></span>
                                            <span class="mt-1 block text-[10px] text-slate-400"
                                                  x-text="chapter.format === 'pdf'
                                                    ? ((pdfPageNumbersByChapter[index]?.length ?? 0) + ' PDF pages')
                                                    : ((chapter.pages?.length ?? 0) + ' Pages')"></span>
                                        </span>

                                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform"
                                           :class="expandedChapters.includes(index) ? 'rotate-180' : ''"></i>
                                    </button>

                                    <div x-show="expandedChapters.includes(index)"
                                         x-transition
                                         class="border-t border-white/5 bg-black/20 px-3 py-2">

                                        <!-- Image page tree -->
                                        <template x-if="chapter.format === 'image'">
                                            <div class="space-y-1">
                                                <template x-for="(page, pageIndex) in (chapter.pages ?? [])" :key="page.id ?? pageIndex">
                                                    <button
                                                        type="button"
                                                        @click="selectTreePage(index, pageIndex)"
                                                        :class="chapterIndex === index && currentIndex === pageIndex
                                                            ? 'border-indigo-500/30 bg-indigo-600/20 text-indigo-300'
                                                            : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white'"
                                                        class="flex w-full items-center gap-3 rounded-lg border px-3 py-2.5 text-left transition"
                                                    >
                                                        <i class="fa-regular fa-file-image text-xs"></i>
                                                        <span class="flex-1 text-xs"
                                                              x-text="'পৃষ্ঠা ' + (page.number ?? (pageIndex + 1))"></span>
                                                        <i x-show="chapterIndex === index && currentIndex === pageIndex"
                                                           class="fa-solid fa-check text-[10px] text-indigo-400"></i>
                                                    </button>
                                                </template>

                                                <p x-show="!chapter.pages?.length" class="px-3 py-3 text-xs text-slate-500">
                                                    কোনো পৃষ্ঠা পাওয়া যায়নি।
                                                </p>
                                            </div>
                                        </template>

                                        <!-- PDF page tree -->
                                        <template x-if="chapter.format === 'pdf'">
                                            <div class="space-y-1">
                                                <template x-if="pdfPageNumbersByChapter[index]?.length">
                                                    <div class="space-y-1">
                                                        <template x-for="pageNumber in pdfPageNumbersByChapter[index]" :key="pageNumber">
                                                            <button
                                                                type="button"
                                                                @click="selectTreePage(index, pageNumber)"
                                                                :class="chapterIndex === index && pdfPage === pageNumber
                                                                    ? 'border-indigo-500/30 bg-indigo-600/20 text-indigo-300'
                                                                    : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white'"
                                                                class="flex w-full items-center gap-3 rounded-lg border px-3 py-2.5 text-left transition"
                                                            >
                                                                <i class="fa-regular fa-file-pdf text-xs"></i>
                                                                <span class="flex-1 text-xs" x-text="'PDF পৃষ্ঠা ' + pageNumber"></span>
                                                                <i x-show="chapterIndex === index && pdfPage === pageNumber"
                                                                   class="fa-solid fa-check text-[10px] text-indigo-400"></i>
                                                            </button>
                                                        </template>
                                                    </div>
                                                </template>

                                                <div x-show="!pdfPageNumbersByChapter[index]?.length"
                                                     class="flex items-center gap-2 px-3 py-3 text-xs text-slate-400">
                                                    <i class="fa-solid fa-spinner fa-spin"></i>
                                                    PDF পৃষ্ঠা লোড হচ্ছে...
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </nav>

                    <div class="shrink-0 border-t border-white/10 p-4">
                        <div class="rounded-xl bg-white/5 p-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Publisher</p>
                            <p class="mt-1 text-xs font-semibold text-white">{{ $book->publisherLabel() }}</p>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Reader -->
            <main class="flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden bg-slate-800">
                <!-- Reader toolbar: mobile only contents button; desktop title/page controls -->
                <div class="flex shrink-0 items-center justify-between gap-2 border-b border-white/10 bg-slate-900 px-3 py-2.5 sm:px-5">
                    

                    <span class="hidden min-w-0 flex-1 truncate text-xs font-semibold text-slate-300 lg:block"
                          x-text="activeChapter()?.title || 'অধ্যায় নির্বাচন করুন'"></span>

                    <template x-if="activeChapter()?.format === 'image' && activeChapter()?.pages?.length">
                        <select x-model.number="currentIndex"
                                @change="goToPage(currentIndex)"
                                aria-label="এই অধ্যায়ের পৃষ্ঠা বাছাই করুন"
                                class="hidden max-w-56 rounded-xl border border-white/10 bg-slate-800 px-3 py-2 text-xs font-semibold text-white outline-none focus:border-indigo-400 lg:block">
                            <template x-for="(page, index) in activeChapter().pages" :key="page.id ?? index">
                                <option :value="index" x-text="'পৃষ্ঠা ' + (page.number ?? (index + 1))"></option>
                            </template>
                        </select>
                    </template>

                    <span x-show="activeChapter()?.format === 'pdf'"
                          class="hidden text-xs font-semibold text-slate-300 lg:block">
                        PDF · <span x-text="pdfPage"></span> / <span x-text="pdfTotal || '…'"></span>
                    </span>
                </div>

                <!-- Only this viewer region scrolls -->
<!-- Viewer stage: holds the floating zoom bar outside the scroll container -->
<div class="relative flex min-h-0 flex-1 overflow-hidden">
    <!-- Floating zoom controls (pinned top-right of viewer, below header) -->
    <div
        x-show="['pdf', 'image'].includes(activeChapter()?.format)"
        x-cloak
        class="pointer-events-auto absolute top-3 right-3 z-20 flex items-center gap-1 rounded-xl border border-white/15 bg-slate-950/90 p-1.5 shadow-2xl shadow-black/40 backdrop-blur-md"
    >
        <button type="button" @click="zoomOut()" :disabled="zoom <= 60"
                class="flex h-8 w-8 items-center justify-center rounded-lg text-white transition hover:bg-white/15 disabled:opacity-30"
                aria-label="Zoom out">
            <i class="fa-solid fa-minus text-xs"></i>
        </button>

        <span class="min-w-11 text-center text-xs font-bold tabular-nums text-white"
              x-text="zoom + '%'"></span>

        <button type="button" @click="zoomIn()" :disabled="zoom >= 180"
                class="flex h-8 w-8 items-center justify-center rounded-lg text-white transition hover:bg-white/15 disabled:opacity-30"
                aria-label="Zoom in">
            <i class="fa-solid fa-plus text-xs"></i>
        </button>

        <div class="mx-0.5 h-4 w-px bg-white/15"></div>

        <button type="button" @click="fitToScreen()"
                class="flex h-8 w-8 items-center justify-center rounded-lg text-white transition hover:bg-white/15"
                aria-label="Fit to screen">
            <i class="fa-solid fa-expand text-xs"></i>
        </button>
    </div>

    <!-- Scrollable reader region -->
    <div
        x-ref="viewer"
        class="relative flex h-full w-full min-w-0 flex-1 items-start justify-center overflow-auto overscroll-contain px-2 py-3 touch-pan-x touch-pan-y sm:px-5 sm:py-6"
        @touchstart.passive="touchStart($event)"
        @touchend.passive="touchEnd($event)"
    >
        <div x-show="readerError" x-cloak role="alert"
             class="sticky top-2 z-30 mx-auto mb-4 w-full max-w-3xl rounded-xl border border-rose-300/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-100"
             x-text="readerError"></div>

        <div x-show="!activeChapter()"
             class="mx-auto flex min-h-80 w-full max-w-xl flex-col items-center justify-center rounded-3xl border border-white/10 bg-slate-900 px-6 text-center">
            <i class="fa-solid fa-book-open text-4xl text-slate-500"></i>
            <h2 class="mt-4 font-bold text-white">অধ্যায় প্রস্তুত হচ্ছে</h2>
            <p class="mt-2 text-sm text-slate-400">এই প্রকাশনী সংস্করণে এখনো অধ্যায় যোগ করা হয়নি।</p>
        </div>

        <!-- Image chapter -->
        <template x-if="activeChapter()?.format === 'image' && activeChapter()?.pages?.length">
            <div class="flex min-h-full w-full justify-center">
                <img
                    :src="activeChapter().pages[currentIndex]?.url"
                    :alt="activeChapter().title + ' · পৃষ্ঠা ' + (activeChapter().pages[currentIndex]?.number ?? (currentIndex + 1))"
                    :style="zoom <= 100
                        ? `width: min(100%, ${zoom * 4.2}px); max-width: 100%;`
                        : `width: ${zoom}%; max-width: none;`"
                    class="h-auto shrink-0 self-start rounded-lg bg-white object-contain shadow-2xl transition-[width] duration-150"
                    draggable="false"
                    decoding="async"
                >
            </div>
        </template>

        <template x-if="activeChapter()?.format === 'image' && !activeChapter()?.pages?.length">
            <div class="mx-auto flex min-h-80 w-full max-w-xl flex-col items-center justify-center rounded-3xl border border-white/10 bg-slate-900 px-6 text-center">
                <i class="fa-regular fa-images text-4xl text-slate-500"></i>
                <h2 class="mt-4 font-bold text-white">এই অধ্যায়ের পৃষ্ঠা যোগ হয়নি</h2>
                <p class="mt-2 text-sm text-slate-400">অন্য অধ্যায় বাছুন অথবা পরে আবার দেখুন।</p>
            </div>
        </template>

        <!-- PDF chapter -->
        <template x-if="activeChapter()?.format === 'pdf'">
            <div class="flex min-h-full w-full justify-center">
                <div class="w-full max-w-[900px] shrink-0 self-start rounded-lg bg-white p-1 shadow-2xl sm:p-2">
                    <canvas x-ref="pdfCanvas" class="block h-auto max-w-none"></canvas>
                </div>
            </div>
        </template>

        <template x-if="activeChapter() && !['pdf', 'image'].includes(activeChapter().format)">
            <div class="mx-auto flex min-h-80 w-full max-w-xl flex-col items-center justify-center rounded-3xl border border-white/10 bg-slate-900 px-6 text-center">
                <i class="fa-solid fa-file-circle-question text-4xl text-slate-500"></i>
                <h2 class="mt-4 font-bold text-white">এই অধ্যায়ের পাঠক প্রস্তুত নয়</h2>
                <p class="mt-2 text-sm text-slate-400">PDF অথবা স্ক্যান করা পৃষ্ঠা হলে এখানে পড়া যাবে।</p>
            </div>
        </template>
    </div>
</div>

                <!-- Fixed pagination -->
                <footer class="z-30 shrink-0 border-t border-white/10 bg-slate-950 px-2 pt-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] sm:px-5 sm:pt-3">
                    <div class="mx-auto flex w-full max-w-4xl items-center justify-between gap-2">
                        <button
                            type="button"
                            @click="previousPage()"
                            :disabled="!canGoPrevious()"
                            class="flex min-h-10 shrink-0 items-center justify-center gap-1.5 rounded-xl border border-white/10 bg-white/5 px-2.5 text-[11px] font-bold text-white transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-30 sm:min-h-11 sm:gap-2 sm:px-5 sm:text-xs"
                        >
                            <i class="fa-solid fa-chevron-left"></i>
                            <span>আগের পৃষ্ঠা</span>
                        </button>

                        <div class="hidden min-w-0 flex-1 text-center sm:block">
                            <p class="truncate text-xs font-bold text-white" x-text="currentPageLabel()"></p>
                            <p class="mt-1 text-[10px] text-slate-400">Swipe করে পৃষ্ঠা পরিবর্তন করুন</p>
                        </div>

                        <button
                            type="button"
                            @click="nextPage()"
                            :disabled="!canGoNext()"
                            class="flex min-h-10 shrink-0 items-center justify-center gap-1.5 rounded-xl bg-indigo-600 px-2.5 text-[11px] font-bold text-white shadow-lg shadow-indigo-950/30 transition hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-30 sm:min-h-11 sm:gap-2 sm:px-5 sm:text-xs"
                        >
                            <span>পরের পৃষ্ঠা</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </footer>
            </main>
        </div>
    </div>

    @push('scripts')
        @if ($chapterList->contains('format', 'pdf') || $book->format === 'pdf')
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
        @endif

        <script>
            function bookReader({ chapters }) {
                // Keep PDF.js documents outside Alpine's reactive proxy.
                const pdfDocuments = new Map();
                let pdfDocument = null;
                let currentRenderTask = null;
                let renderSequence = 0;

                return {
                    chapters: chapters ?? [],
                    chapterIndex: 0,
                    currentIndex: 0,
                    pdfPage: 1,
                    pdfTotal: 0,
                    pdfPageNumbersByChapter: {},
                    zoom: 100,
                    readerError: '',
                    sidebarOpen: false,
                    expandedChapters: [],
                    touchStartX: 0,
                    touchStartY: 0,
                    resizeHandler: null,

                    activeChapter() {
                        return this.chapters[this.chapterIndex] ?? null;
                    },

                    async init() {
                        this.resizeHandler = () => {
                            if (this.activeChapter()?.format === 'pdf') {
                                this.renderPdfPage();
                            }
                        };
                        window.addEventListener('resize', this.resizeHandler);

                        if (this.chapters.length) {
                            this.expandedChapters = [0];

                            if (this.activeChapter()?.format === 'pdf') {
                                await this.loadPdfChapter(1);
                            } else if (this.activeChapter()?.format === 'image') {
                                this.zoom = 100;
                            }
                        }
                    },

                    async getPdfDocument(index) {
                        const chapter = this.chapters[index];

                        if (!chapter?.pdf_url) {
                            throw new Error('এই অধ্যায়ের PDF ফাইল পাওয়া যায়নি।');
                        }

                        if (pdfDocuments.has(index)) {
                            return await pdfDocuments.get(index);
                        }

                        if (typeof pdfjsLib === 'undefined') {
                            throw new Error('PDF reader library লোড হয়নি।');
                        }

                        pdfjsLib.GlobalWorkerOptions.workerSrc =
                            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                        const loadingTask = pdfjsLib.getDocument(chapter.pdf_url);
                        const documentPromise = loadingTask.promise;
                        pdfDocuments.set(index, documentPromise);

                        try {
                            return await documentPromise;
                        } catch (error) {
                            pdfDocuments.delete(index);
                            throw error;
                        }
                    },

                    async toggleChapter(index) {
                        const isExpanded = this.expandedChapters.includes(index);

                        if (isExpanded) {
                            this.expandedChapters = this.expandedChapters.filter(item => item !== index);
                            return;
                        }

                        this.expandedChapters = [...this.expandedChapters, index];

                        const chapter = this.chapters[index];

                        if (chapter?.format === 'pdf' && !this.pdfPageNumbersByChapter[index]) {
                            try {
                                const document = await this.getPdfDocument(index);
                                this.pdfPageNumbersByChapter[index] = Array.from(
                                    { length: document.numPages },
                                    (_, pageIndex) => pageIndex + 1
                                );
                            } catch (error) {
                                this.readerError = error.message || 'PDF পৃষ্ঠা তালিকা লোড করা যায়নি।';
                            }
                        }
                    },

                    async selectTreePage(chapterIndex, pageValue) {
                        const chapter = this.chapters[chapterIndex];
                        if (!chapter) return;

                        this.expandedChapters = [chapterIndex];

                        if (chapter.format === 'image') {
                            await this.selectChapter(chapterIndex);
                            this.currentIndex = pageValue;
                            this.sidebarOpen = false;
                            return;
                        }

                        if (chapter.format === 'pdf') {
                            await this.selectChapter(chapterIndex, pageValue);
                            this.sidebarOpen = false;
                        }
                    },

                    async selectChapter(index, targetPage = 1) {
                        if (index < 0 || index >= this.chapters.length) return;

                        if (currentRenderTask) {
                            try { currentRenderTask.cancel(); } catch (_) {}
                            currentRenderTask = null;
                        }

                        renderSequence++;
                        this.chapterIndex = index;
                        this.currentIndex = 0;
                        this.pdfPage = Math.max(1, Number(targetPage) || 1);
                        this.pdfTotal = 0;
                        this.readerError = '';
                        this.zoom = 100;
                        pdfDocument = null;

                        const chapter = this.activeChapter();

                        if (chapter?.format === 'pdf') {
                            await this.loadPdfChapter(this.pdfPage);
                        } else {
                            this.$nextTick(() => {
                                if (this.$refs.viewer) {
                                    this.$refs.viewer.scrollTop = 0;
                                    this.$refs.viewer.scrollLeft = 0;
                                }
                            });
                        }
                    },

                    async loadPdfChapter(targetPage = 1) {
                        const chapterIndex = this.chapterIndex;

                        try {
                            pdfDocument = await this.getPdfDocument(chapterIndex);

                            // Ignore a late PDF response if the user selected another chapter.
                            if (chapterIndex !== this.chapterIndex) return;

                            this.pdfTotal = pdfDocument.numPages;
                            this.pdfPageNumbersByChapter[chapterIndex] ??= Array.from(
                                { length: this.pdfTotal },
                                (_, index) => index + 1
                            );

                            this.pdfPage = Math.max(1, Math.min(targetPage, this.pdfTotal));

                            await this.$nextTick();
                            await this.renderPdfPage();
                        } catch (error) {
                            if (chapterIndex === this.chapterIndex) {
                                this.readerError = error.message ||
                                    'PDF লোড করা যায়নি। ইন্টারনেট সংযোগ পরীক্ষা করে আবার চেষ্টা করুন।';
                            }
                            console.error('Unable to load chapter PDF.', error);
                        }
                    },

                    currentPageLabel() {
                        const chapter = this.activeChapter();
                        if (!chapter) return 'অধ্যায় নেই';

                        if (chapter.format === 'pdf') {
                            return `${chapter.title} · PDF পৃষ্ঠা ${this.pdfPage} / ${this.pdfTotal || '…'}`;
                        }

                        const page = chapter.pages?.[this.currentIndex];
                        return page
                            ? `${chapter.title} · ${page.title || 'পৃষ্ঠা ' + (page.number ?? (this.currentIndex + 1))} (${this.currentIndex + 1} / ${chapter.pages.length})`
                            : chapter.title;
                    },

                    canGoPrevious() {
                        const chapter = this.activeChapter();
                        if (chapter?.format === 'pdf') return this.pdfPage > 1;
                        return chapter?.format === 'image' && this.currentIndex > 0;
                    },

                    canGoNext() {
                        const chapter = this.activeChapter();
                        if (chapter?.format === 'pdf') return this.pdfPage < this.pdfTotal;
                        return chapter?.format === 'image' &&
                            this.currentIndex < (chapter.pages?.length ?? 0) - 1;
                    },

                    async previousPage() {
                        if (!this.canGoPrevious()) return;

                        if (this.activeChapter()?.format === 'pdf') {
                            this.pdfPage--;
                            await this.renderPdfPage();
                            return;
                        }

                        this.goToPage(this.currentIndex - 1);
                    },

                    async nextPage() {
                        if (!this.canGoNext()) return;

                        if (this.activeChapter()?.format === 'pdf') {
                            this.pdfPage++;
                            await this.renderPdfPage();
                            return;
                        }

                        this.goToPage(this.currentIndex + 1);
                    },

                    goToPage(index) {
                        const pages = this.activeChapter()?.pages ?? [];
                        if (index >= 0 && index < pages.length) {
                            this.currentIndex = index;

                            this.$nextTick(() => {
                                if (this.$refs.viewer) {
                                    this.$refs.viewer.scrollTop = 0;
                                    this.$refs.viewer.scrollLeft = 0;
                                }
                            });
                        }
                    },

                    zoomIn() {
                        this.zoom = Math.min(180, this.zoom + 10);
                        if (this.activeChapter()?.format === 'pdf') this.renderPdfPage();
                    },

                    zoomOut() {
                        this.zoom = Math.max(60, this.zoom - 10);
                        if (this.activeChapter()?.format === 'pdf') this.renderPdfPage();
                    },

                    fitToScreen() {
                        this.zoom = 100;
                        if (this.activeChapter()?.format === 'pdf') this.renderPdfPage();
                        else if (this.$refs.viewer) {
                            this.$refs.viewer.scrollTop = 0;
                            this.$refs.viewer.scrollLeft = 0;
                        }
                    },

                    touchStart(event) {
                        const touch = event.changedTouches?.[0];
                        if (!touch) return;
                        this.touchStartX = touch.screenX;
                        this.touchStartY = touch.screenY;
                    },

                    touchEnd(event) {
                        const touch = event.changedTouches?.[0];
                        if (!touch) return;

                        const deltaX = touch.screenX - this.touchStartX;
                        const deltaY = touch.screenY - this.touchStartY;

                        // Only interpret a clear horizontal swipe as page navigation.
                        if (Math.abs(deltaX) > 80 && Math.abs(deltaX) > Math.abs(deltaY) * 1.5) {
                            if (deltaX < 0) this.nextPage();
                            else this.previousPage();
                        }
                    },

                    async renderPdfPage() {
                        if (!pdfDocument || !this.$refs.pdfCanvas) return;

                        const sequence = ++renderSequence;

                        if (currentRenderTask) {
                            try { currentRenderTask.cancel(); } catch (_) {}
                            currentRenderTask = null;
                        }

                        try {
                            const page = await pdfDocument.getPage(this.pdfPage);
                            if (sequence !== renderSequence || !this.$refs.pdfCanvas) return;

                            const canvas = this.$refs.pdfCanvas;
                            const wrapper = canvas.parentElement;
                            const availableWidth = Math.max(240, (wrapper?.clientWidth ?? 800) - 16);

                            const baseViewport = page.getViewport({ scale: 1 });
                            const fitScale = Math.min(availableWidth / baseViewport.width, 1.5);
                            const viewport = page.getViewport({
                                scale: fitScale * (this.zoom / 100)
                            });

                            const context = canvas.getContext('2d');
                            const pixelRatio = Math.min(window.devicePixelRatio || 1, 2);

                            canvas.width = Math.floor(viewport.width * pixelRatio);
                            canvas.height = Math.floor(viewport.height * pixelRatio);
                            canvas.style.width = `${viewport.width}px`;
                            canvas.style.height = `${viewport.height}px`;

                            context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

                            const task = page.render({
                                canvasContext: context,
                                viewport
                            });

                            currentRenderTask = task;
                            await task.promise;

                            if (currentRenderTask === task) {
                                currentRenderTask = null;
                            }
                        } catch (error) {
                            if (error?.name !== 'RenderingCancelledException') {
                                this.readerError = 'এই PDF পৃষ্ঠা দেখানো যাচ্ছে না। আবার চেষ্টা করুন।';
                                console.error('Unable to render PDF page.', error);
                            }
                        }
                    },

                    destroy() {
                        if (this.resizeHandler) {
                            window.removeEventListener('resize', this.resizeHandler);
                        }

                        if (currentRenderTask) {
                            try { currentRenderTask.cancel(); } catch (_) {}
                        }

                        pdfDocuments.forEach(async (documentPromise) => {
                            try {
                                const document = await documentPromise;
                                await document.destroy();
                            } catch (_) {}
                        });
                    }
                };
            }
        </script>
    @endpush
</x-app-layout>
