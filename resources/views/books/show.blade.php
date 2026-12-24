<x-app-layout>
    @section('title', $book->title.' · '.$book->publisherLabel().' · DiplomaBooks BD')

    <div x-data="bookReader({ chapters: @js($chapterList) })" x-init="init()" @keydown.window.left="previousPage()" @keydown.window.right="nextPage()" class="flex min-h-[100dvh] flex-col bg-slate-950 text-white" @contextmenu.prevent>
        <header class="sticky top-0 z-30 border-b border-white/10 bg-slate-950/95 px-3 py-2 backdrop-blur sm:px-5">
            <div class="flex min-h-12 items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-3">
                    <a href="{{ route('user.dashboard') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-slate-200 transition hover:bg-white/15" aria-label="লাইব্রেরিতে ফিরুন"><i class="fa-solid fa-arrow-left"></i></a>
                    <div class="min-w-0">
                        <h1 class="truncate text-sm font-bold sm:text-base">{{ $book->title }}</h1>
                        <p class="truncate text-[11px] text-slate-400 sm:text-xs">বিষয় কোড {{ $book->subject_code }} · {{ $book->department?->name }} · {{ $book->semester }}ম পর্ব</p>
                    </div>
                </div>
                <a href="{{ route('ai.exam') }}" class="flex h-10 shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-3 text-xs font-bold text-white transition hover:bg-indigo-500" aria-label="AI কুইজ"><i class="fa-solid fa-robot"></i><span class="hidden sm:inline">AI কুইজ</span></a>
            </div>

            @if ($book->bookGroup && $book->bookGroup->editions->where('is_published', true)->count() > 1)
                <nav class="mx-auto mt-2 flex max-w-7xl gap-2 overflow-x-auto pb-1" aria-label="প্রকাশনী সংস্করণ বাছাই">
                    @foreach ($book->bookGroup->editions->where('is_published', true) as $edition)
                        <a href="{{ route('books.show', $edition) }}" @class(['shrink-0 rounded-lg border px-3 py-1.5 text-[11px] font-bold transition', 'border-indigo-400 bg-indigo-500/20 text-indigo-100' => $edition->is($book), 'border-white/10 bg-white/5 text-slate-300 hover:bg-white/10' => ! $edition->is($book)])>
                            {{ $edition->publisherLabel() }} সংস্করণ
                        </a>
                    @endforeach
                </nav>
            @endif
        </header>

        <div class="flex min-h-0 flex-1">
            <aside class="hidden w-72 shrink-0 flex-col border-r border-white/10 bg-slate-900 lg:flex">
                <div class="border-b border-white/10 px-5 py-5">
                    <p class="text-[10px] font-bold uppercase tracking-[.18em] text-indigo-300">{{ $book->publisherLabel() }} সংস্করণ</p>
                    <h2 class="mt-1 font-bold text-white">অধ্যায়সমূহ</h2>
                    <p class="mt-1 text-xs text-slate-400">{{ $chapterList->count() }}টি অধ্যায়</p>
                </div>
                @if ($chapterList->isNotEmpty())
                    <nav class="min-h-0 flex-1 space-y-1 overflow-y-auto p-3" aria-label="অধ্যায় তালিকা">
                        @foreach ($chapterList as $index => $chapter)
                            <button type="button" @click="selectChapter({{ $index }})" :aria-current="chapterIndex === {{ $index }} ? 'true' : null" :class="chapterIndex === {{ $index }} ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/5'" class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left transition">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-xs font-bold">{{ $chapter['number'] }}</span>
                                <span class="min-w-0 flex-1"><span class="block truncate text-xs font-semibold">{{ $chapter['title'] }}</span><span class="mt-0.5 block text-[10px] opacity-70">{{ $chapter['format'] === 'pdf' ? 'PDF অধ্যায়' : count($chapter['pages']).'টি ছবি-পৃষ্ঠা' }}</span></span>
                            </button>
                        @endforeach
                    </nav>
                @else
                    <p class="p-5 text-sm text-slate-400">এই সংস্করণে অধ্যায় যোগ হয়নি।</p>
                @endif
                <div class="border-t border-white/10 p-4">
                    <div class="rounded-2xl bg-white/5 p-3"><p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">প্রকাশনী</p><p class="mt-1 text-xs font-semibold text-white">{{ $book->publisherLabel() }}</p></div>
                </div>
            </aside>

            <main class="flex min-w-0 flex-1 flex-col bg-slate-800">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-slate-900/70 px-3 py-2.5 sm:px-5">
                    <div class="flex min-w-0 flex-1 items-center gap-2 sm:flex-initial">
                        <label for="chapter-picker" class="sr-only">অধ্যায় বাছাই করুন</label>
                        <select id="chapter-picker" x-model.number="chapterIndex" @change="selectChapter(chapterIndex)" class="max-w-[52vw] rounded-xl border border-white/10 bg-slate-800 px-3 py-2 text-xs font-semibold text-slate-100 outline-none focus:border-indigo-400 sm:max-w-72 lg:hidden">
                            @foreach ($chapterList as $index => $chapter)
                                <option value="{{ $index }}">{{ $chapter['number'] }} · {{ $chapter['title'] }}</option>
                            @endforeach
                        </select>
                        <span class="hidden truncate text-xs font-semibold text-slate-300 lg:inline" x-text="activeChapter()?.title || 'অধ্যায় নির্বাচন করুন'"></span>
                        <template x-if="activeChapter()?.format === 'image' && activeChapter()?.pages?.length">
                            <select x-model.number="currentIndex" @change="goToPage(currentIndex)" aria-label="এই অধ্যায়ের পৃষ্ঠা বাছাই করুন" class="max-w-[36vw] rounded-xl border border-white/10 bg-slate-800 px-3 py-2 text-xs font-semibold text-slate-100 outline-none focus:border-indigo-400">
                                <template x-for="(page, index) in activeChapter().pages" :key="page.id"><option :value="index" x-text="'পৃষ্ঠা ' + page.number"></option></template>
                            </select>
                        </template>
                        <template x-if="activeChapter()?.format === 'pdf'"><span class="text-xs font-semibold text-slate-300">PDF · <span x-text="pdfPage"></span> / <span x-text="pdfTotal || '…'"></span></span></template>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" @click="zoomOut()" :disabled="zoom <= 60" class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-slate-200 transition hover:bg-white/10 disabled:opacity-40" aria-label="ছোট করুন"><i class="fa-solid fa-minus text-xs"></i></button>
                        <span class="w-12 text-center text-[11px] font-bold tabular-nums text-slate-300" x-text="zoom + '%'"></span>
                        <button type="button" @click="zoomIn()" :disabled="zoom >= 180" class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-slate-200 transition hover:bg-white/10 disabled:opacity-40" aria-label="বড় করুন"><i class="fa-solid fa-plus text-xs"></i></button>
                        <button type="button" @click="fitToScreen()" class="ml-1 hidden h-9 items-center gap-2 rounded-lg border border-white/10 bg-white/5 px-3 text-[11px] font-semibold text-slate-200 transition hover:bg-white/10 sm:flex"><i class="fa-solid fa-expand"></i>ফিট</button>
                    </div>
                </div>

                <div class="relative flex min-h-0 flex-1 flex-col items-center overflow-auto px-2 py-4 sm:px-5 sm:py-6" @touchstart.passive="touchStart($event)" @touchend.passive="touchEnd($event)">
                    <div x-show="readerError" x-cloak role="alert" class="mb-4 w-full max-w-3xl rounded-xl border border-rose-300/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-100" x-text="readerError"></div>
                    <div x-show="!activeChapter()" class="flex min-h-80 w-full max-w-xl flex-col items-center justify-center rounded-3xl border border-white/10 bg-slate-900 px-6 text-center">
                        <i class="fa-solid fa-book-open text-4xl text-slate-500"></i><h2 class="mt-4 font-bold text-white">অধ্যায় প্রস্তুত হচ্ছে</h2><p class="mt-2 text-sm text-slate-400">এই প্রকাশনী সংস্করণে এখনো অধ্যায় যোগ করা হয়নি।</p>
                    </div>
                    <template x-if="activeChapter()?.format === 'image' && activeChapter()?.pages?.length">
                        <div class="flex w-full flex-1 justify-center">
                            <img :src="activeChapter().pages[currentIndex]?.url" :alt="activeChapter().title + ' · পৃষ্ঠা ' + activeChapter().pages[currentIndex]?.number" :style="'width: ' + zoom + '%; max-width: ' + (zoom <= 100 ? '100%' : 'none')" class="h-auto self-start rounded-lg bg-white object-contain shadow-2xl transition-[width] duration-150" draggable="false" decoding="async">
                        </div>
                    </template>
                    <template x-if="activeChapter()?.format === 'image' && !activeChapter()?.pages?.length">
                        <div class="flex min-h-80 w-full max-w-xl flex-col items-center justify-center rounded-3xl border border-white/10 bg-slate-900 px-6 text-center"><i class="fa-regular fa-images text-4xl text-slate-500"></i><h2 class="mt-4 font-bold text-white">এই অধ্যায়ের পৃষ্ঠা যোগ হয়নি</h2><p class="mt-2 text-sm text-slate-400">অন্য অধ্যায় বাছুন অথবা পরে আবার দেখুন।</p></div>
                    </template>
                    <template x-if="activeChapter()?.format === 'pdf'"><div class="flex w-full flex-1 justify-center"><div class="w-full max-w-[900px] self-start overflow-hidden rounded-lg bg-white p-1 shadow-2xl sm:p-2"><canvas x-ref="pdfCanvas" class="block h-auto max-w-full"></canvas></div></div></template>
                    <template x-if="activeChapter() && !['pdf', 'image'].includes(activeChapter().format)"><div class="flex min-h-80 w-full max-w-xl flex-col items-center justify-center rounded-3xl border border-white/10 bg-slate-900 px-6 text-center"><i class="fa-solid fa-file-circle-question text-4xl text-slate-500"></i><h2 class="mt-4 font-bold text-white">এই অধ্যায়ের পাঠক প্রস্তুত নয়</h2><p class="mt-2 text-sm text-slate-400">PDF অথবা স্ক্যান করা পৃষ্ঠা হলে এখানে পড়া যাবে।</p></div></template>
                </div>

                <footer class="sticky bottom-0 z-20 border-t border-white/10 bg-slate-950/95 px-3 py-3 pb-[calc(.75rem+env(safe-area-inset-bottom))] backdrop-blur sm:px-5">
                    <div class="mx-auto flex w-full max-w-4xl items-center justify-between gap-3">
                        <button type="button" @click="previousPage()" :disabled="!canGoPrevious()" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 text-xs font-bold text-white transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-left"></i><span>আগের পৃষ্ঠা</span></button>
                        <div class="min-w-0 flex-1 text-center"><p class="truncate text-xs font-bold text-slate-100" x-text="currentPageLabel()"></p><p class="mt-0.5 text-[10px] text-slate-400">তীর চিহ্ন বা সোয়াইপ করেও পৃষ্ঠা বদলান</p></div>
                        <button type="button" @click="nextPage()" :disabled="!canGoNext()" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 text-xs font-bold text-white transition hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-40"><span>পরের পৃষ্ঠা</span><i class="fa-solid fa-chevron-right"></i></button>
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
                let pdfDocument = null;
                let currentRenderTask = null;

                return {
                    chapters,
                    chapterIndex: 0,
                    currentIndex: 0,
                    pdfPage: 1,
                    pdfTotal: 0,
                    zoom: 100,
                    readerError: '',
                    touchStartX: 0,
                    touchStartY: 0,
                    resizeHandler: null,
                    activeChapter() { return this.chapters[this.chapterIndex] ?? null; },
                    async init() {
                        if (this.activeChapter()?.format === 'pdf') await this.loadPdfChapter();
                    },
                    async selectChapter(index) {
                        if (index < 0 || index >= this.chapters.length) return;
                        currentRenderTask?.cancel();
                        currentRenderTask = null;
                        pdfDocument = null;
                        this.chapterIndex = index;
                        this.currentIndex = 0;
                        this.pdfPage = 1;
                        this.pdfTotal = 0;
                        this.readerError = '';
                        if (this.activeChapter()?.format === 'pdf') await this.loadPdfChapter();
                    },
                    async loadPdfChapter() {
                        if (!this.activeChapter()?.pdf_url) {
                            this.readerError = 'এই অধ্যায়ের PDF ফাইল পাওয়া যায়নি।';
                            return;
                        }
                        try {
                            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                            pdfDocument = await pdfjsLib.getDocument(this.activeChapter().pdf_url).promise;
                            this.pdfTotal = pdfDocument.numPages;
                            await this.$nextTick();
                            await this.renderPdfPage();
                            this.resizeHandler = () => this.renderPdfPage();
                            window.addEventListener('resize', this.resizeHandler);
                        } catch (error) {
                            this.readerError = 'PDF লোড করা যায়নি। ইন্টারনেট সংযোগ পরীক্ষা করে আবার চেষ্টা করুন।';
                            console.error('Unable to load chapter PDF.', error);
                        }
                    },
                    currentPageLabel() {
                        const chapter = this.activeChapter();
                        if (!chapter) return 'অধ্যায় নেই';
                        if (chapter.format === 'pdf') return `${chapter.title} · PDF পৃষ্ঠা ${this.pdfPage} / ${this.pdfTotal || '…'}`;
                        const page = chapter.pages[this.currentIndex];
                        return page ? `${chapter.title} · ${page.title} (${this.currentIndex + 1} / ${chapter.pages.length})` : chapter.title;
                    },
                    canGoPrevious() {
                        const chapter = this.activeChapter();
                        return chapter?.format === 'pdf' ? this.pdfPage > 1 : this.currentIndex > 0;
                    },
                    canGoNext() {
                        const chapter = this.activeChapter();
                        return chapter?.format === 'pdf' ? this.pdfPage < this.pdfTotal : this.currentIndex < (chapter?.pages.length || 0) - 1;
                    },
                    async previousPage() {
                        if (!this.canGoPrevious()) return;
                        if (this.activeChapter().format === 'pdf') { this.pdfPage--; await this.renderPdfPage(); return; }
                        this.goToPage(this.currentIndex - 1);
                    },
                    async nextPage() {
                        if (!this.canGoNext()) return;
                        if (this.activeChapter().format === 'pdf') { this.pdfPage++; await this.renderPdfPage(); return; }
                        this.goToPage(this.currentIndex + 1);
                    },
                    goToPage(index) {
                        const pages = this.activeChapter()?.pages ?? [];
                        if (index >= 0 && index < pages.length) this.currentIndex = index;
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
                    },
                    touchStart(event) {
                        this.touchStartX = event.changedTouches[0].screenX;
                        this.touchStartY = event.changedTouches[0].screenY;
                    },
                    touchEnd(event) {
                        const deltaX = event.changedTouches[0].screenX - this.touchStartX;
                        const deltaY = event.changedTouches[0].screenY - this.touchStartY;
                        if (Math.abs(deltaX) > 70 && Math.abs(deltaX) > Math.abs(deltaY) * 1.3) {
                            if (deltaX < 0) this.nextPage(); else this.previousPage();
                        }
                    },
                    async renderPdfPage() {
                        if (!pdfDocument || !this.$refs.pdfCanvas) return;
                        if (currentRenderTask) { currentRenderTask.cancel(); currentRenderTask = null; }
                        const page = await pdfDocument.getPage(this.pdfPage);
                        const baseViewport = page.getViewport({ scale: 1 });
                        const containerWidth = this.$refs.pdfCanvas.parentElement.clientWidth - 16;
                        const fitScale = Math.min(containerWidth / baseViewport.width, 1.5);
                        const viewport = page.getViewport({ scale: fitScale * (this.zoom / 100) });
                        const canvas = this.$refs.pdfCanvas;
                        const context = canvas.getContext('2d');
                        const pixelRatio = window.devicePixelRatio || 1;
                        canvas.width = Math.floor(viewport.width * pixelRatio);
                        canvas.height = Math.floor(viewport.height * pixelRatio);
                        canvas.style.width = `${viewport.width}px`;
                        canvas.style.height = `${viewport.height}px`;
                        context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
                        const renderTask = page.render({ canvasContext: context, viewport });
                        currentRenderTask = renderTask;
                        try {
                            await renderTask.promise;
                        } catch (error) {
                            if (error?.name !== 'RenderingCancelledException') {
                                this.readerError = 'এই PDF পৃষ্ঠা দেখানো যাচ্ছে না। আবার চেষ্টা করুন।';
                                console.error('Unable to render PDF page.', error);
                            }
                        } finally {
                            if (currentRenderTask === renderTask) currentRenderTask = null;
                        }
                    },
                    destroy() {
                        if (this.resizeHandler) window.removeEventListener('resize', this.resizeHandler);
                        currentRenderTask?.cancel();
                    },
                };
            }
        </script>
    @endpush
</x-app-layout>
