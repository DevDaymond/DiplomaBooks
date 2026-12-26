@auth
    @php
        $navItems = [
            [
                'label' => 'হোম',
                'href' => url('/'),
                'icon' => 'fa-solid fa-house',
                'active' => request()->is('/'),
            ],
            [
                'label' => 'লাইব্রেরি',
                'href' => route('books.list'),
                'icon' => 'fa-solid fa-book-open',
                'active' => request()->routeIs('books.list'),
            ],
            [
                'label' => 'আমার বই',
                'href' => route('books.myBooks'),
                'icon' => 'fa-solid fa-bookmark',
                'active' => request()->routeIs('books.myBooks'),
            ],
            [
                'label' => 'প্রোফাইল',
                'href' => route('profile.edit'),
                'icon' => 'fa-solid fa-user',
                'active' => request()->routeIs('profile.edit'),
            ],
            [
                'label' => 'সেটিংস',
                'href' => route('profile.edit'),
                'icon' => 'fa-solid fa-gear',
                'active' => request()->routeIs('profile.settings'),
            ],
        ];
    @endphp

    <nav class="app-glass-nav fixed inset-x-0 bottom-0 z-50 border-t border-slate-200/90 pb-[env(safe-area-inset-bottom)] md:hidden"
        aria-label="Mobile navigation">
        <div class="mx-auto grid max-w-lg grid-cols-5 gap-1 px-2 py-2">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" @class([
                    'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold transition',
                    'bg-indigo-50/80 text-indigo-700' => $item['active'],
                    'text-slate-500 hover:text-indigo-600' => !$item['active'],
                ])
                    @if ($item['active']) aria-current="page" @endif>
                    <i class="{{ $item['icon'] }} text-base" aria-hidden="true"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>
@endauth
