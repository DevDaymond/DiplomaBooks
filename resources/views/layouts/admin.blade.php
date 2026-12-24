<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin · DiplomaBooks BD')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        body { font-family: 'Inter', 'Hind Siliguri', sans-serif; }
        .admin-glass { background: rgba(255, 255, 255, .9); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div x-data="{ mobileMenu: false }" class="min-h-screen">
        <div x-show="mobileMenu" x-cloak @click="mobileMenu = false" class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-sm lg:hidden"></div>

        <aside :class="mobileMenu ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-slate-950 text-slate-300 transition-transform duration-300 lg:translate-x-0">
            <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-lg text-white shadow-lg shadow-indigo-950/40"><i class="fa-solid fa-book-open-reader"></i></span>
                <span>
                    <span class="block text-lg font-extrabold tracking-tight text-white">Diploma<span class="text-indigo-400">Books</span></span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[.2em] text-slate-500">Admin workspace</span>
                </span>
                <button @click="mobileMenu = false" class="ml-auto flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-white/10 lg:hidden" aria-label="মেনু বন্ধ করুন"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="px-5 pt-6">
                <p class="px-3 text-[10px] font-bold uppercase tracking-[.2em] text-slate-500">কন্ট্রোল প্যানেল</p>
                <nav class="mt-3 space-y-1.5" aria-label="Admin navigation">
                    <a href="{{ route('admin.dashboard') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition',
                        'bg-indigo-600 text-white shadow-lg shadow-indigo-950/40' => request()->routeIs('admin.dashboard'),
                        'text-slate-400 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.dashboard'),
                    ]) @click="mobileMenu = false">
                        <i class="fa-solid fa-chart-pie w-5 text-center"></i>ওভারভিউ
                    </a>
                    <a href="{{ route('admin.books.index') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition',
                        'bg-indigo-600 text-white shadow-lg shadow-indigo-950/40' => request()->routeIs('admin.books.*'),
                        'text-slate-400 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.books.*'),
                    ]) @click="mobileMenu = false">
                        <i class="fa-solid fa-book w-5 text-center"></i>বই ম্যানেজমেন্ট
                    </a>
                    <a href="{{ route('admin.users.index') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition',
                        'bg-indigo-600 text-white shadow-lg shadow-indigo-950/40' => request()->routeIs('admin.users.*'),
                        'text-slate-400 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.users.*'),
                    ]) @click="mobileMenu = false">
                        <i class="fa-solid fa-users w-5 text-center"></i>ইউজার ম্যানেজমেন্ট
                    </a>
                </nav>
            </div>

            <div class="mt-auto space-y-1 border-t border-white/10 p-4">
                <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center"></i>লাইব্রেরি দেখুন
                </a>
                <a href="{{ url('/') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <i class="fa-solid fa-house w-5 text-center"></i>ওয়েবসাইটে ফিরুন
                </a>
                <div class="mt-3 flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-3">
                    @if (auth()->user()->profile_photo_path)
                        <img src="{{ Storage::disk('public')->url(auth()->user()->profile_photo_path) }}" alt="" class="h-10 w-10 rounded-xl object-cover">
                    @else
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500/20 font-bold text-indigo-200">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    @endif
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-bold text-white">{{ auth()->user()->name }}</span>
                        <span class="block truncate text-[11px] text-slate-500">{{ auth()->user()->getRoleNames()->first() }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 transition hover:bg-rose-500/10 hover:text-rose-300" aria-label="লগআউট"><i class="fa-solid fa-arrow-right-from-bracket"></i></button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="min-h-screen lg:pl-72">
            <header class="admin-glass sticky top-0 z-30 border-b border-slate-200/80">
                <div class="mx-auto flex h-16 max-w-[1600px] items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <button @click="mobileMenu = true" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm lg:hidden" aria-label="মেনু খুলুন"><i class="fa-solid fa-bars"></i></button>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-medium text-slate-400">DiplomaBooks BD <span class="px-1">/</span> Admin</p>
                            <h1 class="truncate text-base font-bold text-slate-900 sm:text-lg">@yield('page-heading', 'অ্যাডমিন ওভারভিউ')</h1>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                        <span class="hidden items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 sm:inline-flex"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>সিস্টেম সচল</span>
                        <a href="{{ route('profile.edit') }}" class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white text-sm font-bold text-indigo-700 shadow-sm" aria-label="প্রোফাইল সেটিংস">
                            @if (auth()->user()->profile_photo_path)
                                <img src="{{ Storage::disk('public')->url(auth()->user()->profile_photo_path) }}" alt="" class="h-full w-full object-cover">
                            @else
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            @endif
                        </a>
                    </div>
                </div>
            </header>

            <main class="mx-auto min-h-[calc(100vh-4rem)] max-w-[1600px] px-4 py-6 pb-24 sm:px-6 sm:py-8 sm:pb-24 lg:px-8 lg:pb-10">
                @if (session('success'))
                    <div role="status" class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>{{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>

        <nav class="admin-glass fixed inset-x-0 bottom-0 z-40 border-t border-slate-200/90 pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Admin mobile navigation">
            <div class="mx-auto grid max-w-lg grid-cols-4 px-2 pt-2">
                <a href="{{ route('admin.dashboard') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-semibold {{ request()->routeIs('admin.dashboard') ? 'text-indigo-700' : 'text-slate-500' }}"><i class="fa-solid fa-chart-pie text-base"></i><span>হোম</span></a>
                <a href="{{ route('admin.books.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-semibold {{ request()->routeIs('admin.books.*') ? 'text-indigo-700' : 'text-slate-500' }}"><i class="fa-solid fa-book text-base"></i><span>বই</span></a>
                <a href="{{ route('admin.users.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-semibold {{ request()->routeIs('admin.users.*') ? 'text-indigo-700' : 'text-slate-500' }}"><i class="fa-solid fa-users text-base"></i><span>ইউজার</span></a>
                <a href="{{ route('user.dashboard') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-semibold text-slate-500"><i class="fa-solid fa-arrow-up-right-from-square text-base"></i><span>লাইব্রেরি</span></a>
            </div>
        </nav>
    </div>
    @stack('scripts')
</body>
</html>
