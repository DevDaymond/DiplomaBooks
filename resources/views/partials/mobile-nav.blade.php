@auth
<nav class="app-glass-nav fixed inset-x-0 bottom-0 z-50 border-t border-slate-200/90 pb-[env(safe-area-inset-bottom)] md:hidden" aria-label="Mobile navigation">
    <div class="mx-auto grid max-w-lg grid-cols-4 px-2 pt-2">
        <a href="{{ url('/') }}"
           @class([
               'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold transition',
               'bg-indigo-50/80 text-indigo-700' => request()->is('/'),
               'text-slate-500 hover:text-indigo-600' => ! request()->is('/'),
           ])
           @if (request()->is('/')) aria-current="page" @endif>
            <i class="fa-solid fa-house text-base"></i>
            <span>হোম</span>
        </a>

        <a href="{{ route('user.dashboard') }}"
           @class([
               'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold transition',
               'bg-indigo-50/80 text-indigo-700' => request()->routeIs('user.dashboard'),
               'text-slate-500 hover:text-indigo-600' => ! request()->routeIs('user.dashboard'),
           ])
           @if (request()->routeIs('user.dashboard')) aria-current="page" @endif>
            <i class="fa-solid fa-book-open text-base"></i>
            <span>লাইব্রেরি</span>
        </a>

        <a href="{{ route('profile.edit') }}"
           @class([
               'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold transition',
               'bg-indigo-50/80 text-indigo-700' => request()->routeIs('profile.*'),
               'text-slate-500 hover:text-indigo-600' => ! request()->routeIs('profile.*'),
           ])
           @if (request()->routeIs('profile.*')) aria-current="page" @endif>
            <i class="fa-solid fa-user text-base"></i>
            <span>প্রোফাইল</span>
        </a>
        
        <a href="{{ route('profile.edit') }}"
           @class([
               'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold transition',
               'bg-indigo-50/80 text-indigo-700' => request()->routeIs('profile.*'),
               'text-slate-500 hover:text-indigo-600' => ! request()->routeIs('profile.*'),
           ])
           @if (request()->routeIs('profile.*')) aria-current="page" @endif>
            <i class="fa-solid fa-cog text-base"></i>
            <span>সেটিংস</span>
        </a>
        
    </div>
</nav>
@endauth