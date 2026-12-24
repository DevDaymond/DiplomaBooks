@extends('layouts.admin')

@section('title', 'বই ম্যানেজমেন্ট · DiplomaBooks BD')
@section('page-heading', 'বই ম্যানেজমেন্ট')

@section('content')
    <section class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.16em] text-indigo-600">লাইব্রেরি ক্যাটালগ</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">সব বই</h2>
            <p class="mt-2 text-sm text-slate-500">বইয়ের তথ্য, প্রকাশনা অবস্থা এবং স্ক্যান করা পৃষ্ঠা পরিচালনা করুন।</p>
        </div>
        <a href="{{ route('admin.books.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700"><i class="fa-solid fa-plus"></i> নতুন বই যোগ করুন</a>
    </section>

    <form method="GET" action="{{ route('admin.books.index') }}" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[minmax(0,1fr)_12rem_12rem_auto]">
        <label class="relative">
            <span class="sr-only">বই খুঁজুন</span>
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="বইয়ের নাম বা বিষয় কোড..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
        </label>
        <select name="publisher" aria-label="প্রকাশনী" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-indigo-100">
            <option value="">সব প্রকাশনী</option>
            <option value="haq" @selected(request('publisher') === 'haq')>হক পাবলিকেশন্স</option>
            <option value="technical" @selected(request('publisher') === 'technical')>টেকনিক্যাল</option>
            <option value="others" @selected(request('publisher') === 'others')>অন্যান্য</option>
        </select>
        <select name="status" aria-label="প্রকাশনার অবস্থা" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-indigo-100">
            <option value="">সব অবস্থা</option>
            <option value="1" @selected(request('status') === '1')>প্রকাশিত</option>
            <option value="0" @selected(request('status') === '0')>ড্রাফট</option>
        </select>
        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">ফিল্টার</button>
    </form>

    <section class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h3 class="font-bold text-slate-900">ক্যাটালগ</h3>
                <p class="mt-1 text-xs text-slate-500">{{ number_format($books->total()) }}টি ফলাফল</p>
            </div>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600"><i class="fa-solid fa-books"></i></span>
        </div>

        @if ($books->isEmpty())
            <div class="px-6 py-14 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-xl text-slate-400"><i class="fa-solid fa-book-open"></i></span>
                <h3 class="mt-4 font-bold text-slate-900">কোনো বই পাওয়া যায়নি</h3>
                <p class="mt-1 text-sm text-slate-500">সার্চ বা ফিল্টার পরিবর্তন করুন, অথবা নতুন বই যোগ করুন।</p>
            </div>
        @else
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">বই</th>
                            <th class="px-6 py-3.5">প্রকাশনী / বিভাগ</th>
                            <th class="px-6 py-3.5">ফরম্যাট</th>
                            <th class="px-6 py-3.5">পৃষ্ঠা</th>
                            <th class="px-6 py-3.5">অবস্থা</th>
                            <th class="px-6 py-3.5 text-right">ম্যানেজ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($books as $book)
                            <tr class="transition hover:bg-slate-50/80">
                                <td class="px-6 py-4">
                                    <p class="max-w-xs truncate font-bold text-slate-900">{{ $book->title }}</p>
                                    <p class="mt-1 text-xs text-slate-500">কোড {{ $book->subject_code }} · {{ $book->semester }}ম পর্ব</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-700">{{ $book->publisherLabel() }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $book->department?->name ?? 'বিভাগ নেই' }}</p>
                                </td>
                                <td class="px-6 py-4"><span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold uppercase text-slate-600">{{ $book->format }}</span></td>
                                <td class="px-6 py-4 text-slate-600">{{ $book->pages_count }}</td>
                                <td class="px-6 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $book->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $book->is_published ? 'প্রকাশিত' : 'ড্রাফট' }}</span></td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.books.edit', $book) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-indigo-200 hover:text-indigo-700"><i class="fa-solid fa-list-ol"></i> পৃষ্ঠা</a>
                                        <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('এই বই এবং এর সব পৃষ্ঠা মুছে ফেলবেন?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-lg text-rose-600 hover:bg-rose-50" aria-label="{{ $book->title }} মুছুন"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 md:hidden">
                @foreach ($books as $book)
                    <article class="space-y-4 p-4">
                        <div class="flex items-start gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $book->publisher === 'haq' ? 'bg-emerald-50 text-emerald-600' : 'bg-indigo-50 text-indigo-600' }}"><i class="fa-solid {{ $book->format === 'pdf' ? 'fa-file-pdf' : 'fa-images' }}"></i></span>
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate font-bold text-slate-900">{{ $book->title }}</h3>
                                <p class="mt-1 text-xs text-slate-500">{{ $book->subject_code }} · {{ $book->department?->name ?? 'বিভাগ নেই' }} · {{ $book->semester }}ম</p>
                            </div>
                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $book->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $book->is_published ? 'লাইভ' : 'ড্রাফট' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-500"><span>{{ $book->publisherLabel() }}</span><span>{{ $book->format }} · {{ $book->pages_count }} পৃষ্ঠা</span></div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.books.edit', $book) }}" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-3 py-2.5 text-xs font-bold text-white"><i class="fa-solid fa-list-ol"></i> বই / পৃষ্ঠা পরিচালনা</a>
                            <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('এই বই এবং এর সব পৃষ্ঠা মুছে ফেলবেন?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex h-10 w-10 items-center justify-center rounded-xl border border-rose-200 text-rose-600" aria-label="{{ $book->title }} মুছুন"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @if ($books->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $books->links() }}</div>
        @endif
    </section>
@endsection
