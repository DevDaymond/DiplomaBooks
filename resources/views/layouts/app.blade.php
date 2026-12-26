<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'DiplomaBooks BD'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        body {
            font-family: 'Inter', 'Hind Siliguri', sans-serif;
        }

        .glass-nav,
        .app-glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .protected-view {
            user-select: none;
            -webkit-user-select: none;
        }
    </style>
</head>

<body class='min-h-screen bg-slate-50 text-slate-800 antialiased'>
    <div class='flex min-h-screen flex-col'>
        <header @class([
            'glass-nav sticky top-0 z-40 border-b border-slate-200/80',
            'hidden' => request()->routeIs('books.show'),
        ])>
            <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-2.5" aria-label="DiplomaBooks home">
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </span>
                    <span>
                        <span class="block text-lg font-bold leading-tight tracking-tight text-slate-900">Diploma<span
                                class="text-indigo-600">Books</span></span>
                        <span class="text-[10px] font-medium text-slate-500 sm:block">BTEB Online Library</span>
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                    <a href="#publishers" class="hover:text-indigo-600 transition">প্রকাশনীসমূহ</a>
                    <a href="#books" class="hover:text-indigo-600 transition">সকল বই</a>
                    <a href="#ai-exam" class="hover:text-indigo-600 transition flex items-center gap-1.5">
                        AI এক্সাম পোর্টাল <span
                            class="px-2 py-0.5 text-[10px] bg-amber-100 text-amber-700 rounded-full font-semibold">Soon</span>
                    </a>

                    <a href="{{ route('books.list') }}" @class([
                        'rounded-xl px-4 py-2 text-sm font-semibold transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('books.list'),
                        'text-slate-600 hover:bg-slate-100 hover:text-indigo-600' => !request()->routeIs(
                            'books.list'),
                    ])>
                        <i class="fa-solid fa-book-open mr-2"></i>লাইব্রেরি
                    </a>
                </nav>

                <div class="flex items-center gap-2 sm:gap-3">
                    @auth
                        {{-- Notification Icon --}}
                        <a href="{{ route('notifications.index') }}"
                            class="relative flex h-10 w-10 items-center justify-center rounded-xl text-slate-600 transition hover:bg-indigo-50 hover:text-indigo-600"
                            aria-label="Notifications">

                            <i class="fa-regular fa-bell text-lg"></i>

                            @if (auth()->user()->unreadNotifications()->count() > 0)
                                <span
                                    class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-white">
                                    {{ auth()->user()->unreadNotifications()->count() > 99 ? '99+' : auth()->user()->unreadNotifications()->count() }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('profile.edit') }}"
                            class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-700 sm:inline-flex">
                            @if (auth()->user()->profile_photo_path)
                                <img src="{{ Storage::disk('public')->url(auth()->user()->profile_photo_path) }}"
                                    alt="" class="h-7 w-7 rounded-full object-cover">
                            @else
                                <span
                                    class="flex h-7 w-7 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                            @endif
                            <span class="max-w-32 truncate">{{ auth()->user()->name }}</span>
                        </a>
                        {{-- <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                            @csrf
                            <button type="submit"
                                class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                <i class="fa-solid fa-arrow-right-from-bracket mr-1.5"></i>লগআউট
                            </button>
                        </form> --}}
                    @else
                        <a href="{{ route('login') }}"
                            class="rounded-xl sm:bg-transparent bg-indigo-600 sm:hover:bg-transparent hover:bg-indigo-700 sm:shadow-none shadow-sm px-3 py-2 text-sm font-semibold text-white sm:text-slate-600 transition hover:text-indigo-600 sm:hover:text-slate-700">লগইন</a>
                        <a href="{{ route('register') }}"
                            class="hidden sm:block rounded-xl bg-indigo-600 hover:bg-indigo-700 shadow-sm px-3 py-2 text-sm font-semibold text-white transition hover:text-slate-300">রেজিস্টার</a>
                    @endauth
                </div>
            </div>
        </header>
        <main @class([
            'w-full flex-1',
            'min-h-0 overflow-hidden pb-0' => request()->routeIs('books.show'),
            'pb-24 md:pb-10' => !request()->routeIs('books.show'),
        ])>
            {{ $slot }}
        </main>
        @if (!request()->routeIs('books.show'))
            @include('partials.mobile-nav')
        @endif
    </div>
    @stack('scripts')
</body>

</html>
