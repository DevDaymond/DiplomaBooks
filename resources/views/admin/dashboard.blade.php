@extends('layouts.admin')

@section('title', 'অ্যাডমিন ওভারভিউ · DiplomaBooks BD')
@section('page-heading', 'কন্ট্রোল প্যানেল')

@section('content')
    <section class="relative isolate overflow-hidden rounded-[2rem] bg-gradient-to-br from-slate-950 via-indigo-950 to-indigo-800 p-6 text-white shadow-xl shadow-indigo-200/50 sm:p-9">
        <div class="absolute -right-10 -top-20 -z-10 h-72 w-72 rounded-full bg-indigo-400/20 blur-3xl"></div>
        <div class="absolute -bottom-28 left-1/3 -z-10 h-64 w-64 rounded-full bg-violet-400/20 blur-3xl"></div>
        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-indigo-100"><i class="fa-solid fa-shield-halved"></i> নিরাপদ অ্যাডমিন ওয়ার্কস্পেস</span>
                <h2 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">স্বাগতম, {{ auth()->user()->name }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-indigo-100 sm:text-base">বইয়ের সংগ্রহ, পৃষ্ঠা এবং শিক্ষার্থীদের অ্যাকাউন্ট—সবকিছু এক জায়গা থেকে পরিচালনা করুন।</p>
            </div>
            <a href="{{ route('admin.books.create') }}" class="inline-flex w-fit items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-800 shadow-lg transition hover:bg-indigo-50"><i class="fa-solid fa-plus"></i> নতুন বই যোগ করুন</a>
        </div>
    </section>

    <section class="mt-7 grid grid-cols-2 gap-3 xl:grid-cols-4 sm:gap-5" aria-label="অ্যাডমিন পরিসংখ্যান">
        <a href="{{ route('admin.books.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg sm:p-5">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600"><i class="fa-solid fa-book-open"></i></span>
            <p class="mt-4 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ number_format($stats['total']) }}</p>
            <p class="mt-1 text-xs font-semibold text-slate-500 sm:text-sm">মোট বই</p>
        </a>
        <a href="{{ route('admin.books.index', ['publisher' => 'haq']) }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg sm:p-5">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i class="fa-solid fa-book-bookmark"></i></span>
            <p class="mt-4 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ number_format($stats['haq']) }}</p>
            <p class="mt-1 text-xs font-semibold text-slate-500 sm:text-sm">হক পাবলিকেশন্স</p>
        </a>
        <a href="{{ route('admin.books.index', ['publisher' => 'technical']) }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg sm:p-5">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-600"><i class="fa-solid fa-layer-group"></i></span>
            <p class="mt-4 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ number_format($stats['technical']) }}</p>
            <p class="mt-1 text-xs font-semibold text-slate-500 sm:text-sm">টেকনিক্যাল প্রকাশনী</p>
        </a>
        <a href="{{ route('admin.users.index') }}" class="group col-span-2 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg xl:col-span-1 sm:p-5">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600"><i class="fa-solid fa-users"></i></span>
            <p class="mt-4 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ number_format($stats['users']) }}</p>
            <p class="mt-1 text-xs font-semibold text-slate-500 sm:text-sm">রেজিস্টার্ড ইউজার</p>
        </a>
    </section>

    <section class="mt-8 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-indigo-600">লাইব্রেরি কনটেন্ট</p>
                <h2 class="mt-1 text-xl font-bold text-slate-900">সাম্প্রতিক বই</h2>
            </div>
            <a href="{{ route('admin.books.index') }}" class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:border-indigo-200 hover:text-indigo-700">সব বই দেখুন <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>

        @if ($recentBooks->isEmpty())
            <div class="px-6 py-14 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-xl text-indigo-500"><i class="fa-solid fa-book-open"></i></span>
                <h3 class="mt-4 font-bold text-slate-900">এখনো কোনো বই যোগ করা হয়নি</h3>
                <p class="mt-1 text-sm text-slate-500">নতুন বই যোগ করে লাইব্রেরির সংগ্রহ শুরু করুন।</p>
                <a href="{{ route('admin.books.create') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"><i class="fa-solid fa-plus"></i> প্রথম বই যোগ করুন</a>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($recentBooks as $book)
                    <article class="flex flex-col gap-4 px-5 py-4 sm:flex-row sm:items-center sm:px-7">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $book->publisher === 'haq' ? 'bg-emerald-50 text-emerald-600' : 'bg-indigo-50 text-indigo-600' }}"><i class="fa-solid {{ $book->format === 'pdf' ? 'fa-file-pdf' : 'fa-images' }} text-lg"></i></span>
                        <div class="min-w-0 flex-1">
                            <h3 class="truncate font-bold text-slate-900">{{ $book->title }}</h3>
                            <p class="mt-1 text-xs text-slate-500">{{ $book->subject_code }} <span class="px-1">·</span> {{ $book->department?->name ?? 'বিভাগ নেই' }} <span class="px-1">·</span> {{ $book->semester }}ম পর্ব</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $book->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $book->is_published ? 'প্রকাশিত' : 'ড্রাফট' }}</span>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $book->pages_count }} পৃষ্ঠা</span>
                            <a href="{{ route('admin.books.edit', $book) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-indigo-200 hover:text-indigo-700"><i class="fa-solid fa-pen"></i> পরিচালনা</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
