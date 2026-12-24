<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'DiplomaBooks BD'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        body {
            font-family: 'Inter', 'Hind Siliguri', sans-serif;
            background-color: #f8fafc;
        }

        .app-glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }
    </style>
</head>
<body @class([
    'min-h-screen text-slate-800 antialiased',
    'overflow-hidden bg-slate-950' => request()->routeIs('books.show'),
    'bg-slate-50' => ! request()->routeIs('books.show'),
])>
    <div @class([
        'flex min-h-screen flex-col',
        'h-dvh overflow-hidden' => request()->routeIs('books.show'),
    ])>
        @unless (request()->routeIs('books.show'))
        <header class="app-glass-nav sticky top-0 z-40 border-b border-slate-200/80">
            <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-2.5" aria-label="DiplomaBooks home">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </span>
                    <span>
                        <span class="block text-lg font-bold leading-tight tracking-tight text-slate-900">Diploma<span class="text-indigo-600">Books</span></span>
                        <span class="hidden text-[10px] font-medium text-slate-500 sm:block">BTEB Online Library</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-2 md:flex" aria-label="Primary navigation">
                    <a href="{{ route('user.dashboard') }}" @class([
                        'rounded-xl px-4 py-2 text-sm font-semibold transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('user.dashboard'),
                        'text-slate-600 hover:bg-slate-100 hover:text-indigo-600' => ! request()->routeIs('user.dashboard'),
                    ])>
                        <i class="fa-solid fa-book-open mr-2"></i>লাইব্রেরি
                    </a>
                    @hasanyrole('admin|super-admin')
                        <a href="{{ route('admin.dashboard') }}" @class([
                            'rounded-xl px-4 py-2 text-sm font-semibold transition',
                            'bg-indigo-50 text-indigo-700' => request()->routeIs('admin.dashboard'),
                            'text-slate-600 hover:bg-slate-100 hover:text-indigo-600' => ! request()->routeIs('admin.dashboard'),
                        ])>
                            <i class="fa-solid fa-gauge-high mr-2"></i>অ্যাডমিন
                        </a>
                    @endhasanyrole
                </nav>

                <div class="flex items-center gap-2 sm:gap-3">
                    @auth
                        <a href="{{ route('profile.edit') }}" class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-700 sm:inline-flex">
                            @if (auth()->user()->profile_photo_path)
                                <img src="{{ Storage::disk('public')->url(auth()->user()->profile_photo_path) }}" alt="" class="h-7 w-7 rounded-full object-cover">
                            @else
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                            @endif
                            <span class="max-w-32 truncate">{{ auth()->user()->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                            @csrf
                            <button type="submit" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                <i class="fa-solid fa-arrow-right-from-bracket mr-1.5"></i>লগআউট
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 transition hover:text-indigo-600">লগইন</a>
                    @endauth
                </div>
            </div>
        </header>
        @endunless

        @isset($header)
            <div class="mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                <div class="rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm sm:px-6">
                    {{ $header }}
                </div>
            </div>
        @endisset

        <main @class([
            'w-full flex-1',
            'min-h-0 overflow-hidden pb-0' => request()->routeIs('books.show'),
            'pb-24 md:pb-10' => ! request()->routeIs('books.show'),
        ])>
            {{ $slot }}
        </main>

        @auth
            @unless (request()->routeIs('books.show'))
            <nav class="app-glass-nav fixed inset-x-0 bottom-0 z-50 border-t border-slate-200/90 pb-[env(safe-area-inset-bottom)] md:hidden" aria-label="Mobile navigation">
                <div class="mx-auto grid max-w-lg grid-cols-4 px-2 pt-2">
                    <a href="{{ url('/') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold text-slate-500 transition hover:text-indigo-600">
                        <i class="fa-solid fa-house text-base"></i><span>হোম</span>
                    </a>
                    <a href="{{ route('user.dashboard') }}" @class([
                        'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold transition',
                        'text-indigo-700' => request()->routeIs('user.dashboard'),
                        'text-slate-500 hover:text-indigo-600' => ! request()->routeIs('user.dashboard'),
                    ]) @if (request()->routeIs('user.dashboard')) aria-current="page" @endif>
                        <i class="fa-solid fa-book-open text-base"></i><span>লাইব্রেরি</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" @class([
                        'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold transition',
                        'text-indigo-700' => request()->routeIs('profile.*'),
                        'text-slate-500 hover:text-indigo-600' => ! request()->routeIs('profile.*'),
                    ]) @if (request()->routeIs('profile.*')) aria-current="page" @endif>
                        <i class="fa-solid fa-user text-base"></i><span>প্রোফাইল</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex">
                        @csrf
                        <button type="submit" class="flex min-h-14 w-full flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold text-slate-500 transition hover:text-rose-600">
                            <i class="fa-solid fa-arrow-right-from-bracket text-base"></i><span>লগআউট</span>
                        </button>
                    </form>
                </div>
            </nav>
            @endunless
        @endauth
    </div>
    @stack('scripts')
</body>
</html>
