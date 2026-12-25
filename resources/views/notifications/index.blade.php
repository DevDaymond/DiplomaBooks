<x-app-layout>
@section('title', 'নোটিফিকেশন | DiplomaBooks BD')

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Header --}}
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('user.dashboard') }}" class="hover:text-indigo-600">
                    লাইব্রেরি
                </a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span>নোটিফিকেশন</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">
                নোটিফিকেশন
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                আপনার সকল আপডেট ও গুরুত্বপূর্ণ বার্তা এখানে দেখুন।
            </p>
        </div>

        @if(auth()->user()->unreadNotifications()->exists())
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2.5 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">
                    <i class="fa-solid fa-check-double"></i>
                    সবগুলো পড়া হয়েছে চিহ্নিত করুন
                </button>
            </form>
        @endif
    </div>

    {{-- Notification Stats --}}
    <div class="mb-6 grid grid-cols-2 gap-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <i class="fa-solid fa-bell"></i>
                </span>
                <div>
                    <p class="text-xs text-slate-500">মোট নোটিফিকেশন</p>
                    <p class="text-xl font-bold text-slate-900">
                        {{ auth()->user()->notifications()->count() }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <i class="fa-solid fa-envelope"></i>
                </span>
                <div>
                    <p class="text-xs text-slate-500">অপঠিত</p>
                    <p class="text-xl font-bold text-slate-900">
                        {{ auth()->user()->unreadNotifications()->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Notifications List --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 class="font-bold text-slate-800">
                সকল নোটিফিকেশন
            </h2>
            <span class="text-xs font-medium text-slate-400">
                {{ auth()->user()->notifications()->count() }} টি বার্তা
            </span>
        </div>

        @forelse($notifications as $notification)

            @php
                $data = $notification->data;
                $isUnread = is_null($notification->read_at);
            @endphp

            <div class="group flex gap-3 border-b border-slate-100 px-4 py-5 transition hover:bg-slate-50 sm:gap-4 sm:px-6
                {{ $isUnread ? 'bg-indigo-50/40' : 'bg-white' }}">

                {{-- Icon --}}
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl
                    {{ $isUnread ? 'bg-indigo-100 text-indigo-600' : 'bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid {{ $data['icon'] ?? 'fa-bell' }} text-lg"></i>
                </div>

                {{-- Content --}}
                <div class="min-w-0 flex-1">

                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-bold text-slate-800">
                            {{ $data['title'] ?? 'নতুন নোটিফিকেশন' }}
                        </h3>

                        @if($isUnread)
                            <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-bold text-indigo-700">
                                নতুন
                            </span>
                        @endif
                    </div>

                    <p class="mt-1 text-sm leading-6 text-slate-600">
                        {{ $data['message'] ?? $data['body'] ?? 'আপনার জন্য একটি নতুন নোটিফিকেশন রয়েছে।' }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        <i class="fa-regular fa-clock mr-1"></i>
                        {{ $notification->created_at->diffForHumans() }}
                    </p>

                    {{-- Actions --}}
<div class="mt-3 flex flex-wrap items-center gap-3">

    @if(!empty($data['url']))
        <a href="{{ $data['url'] }}"
            @if($isUnread)
                onclick="markNotificationReadAndGo(event, this, '{{ route('notifications.read', $notification->id) }}')"
            @endif
            class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
            বিস্তারিত দেখুন
            <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    @endif

    @if($isUnread)
        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <button type="submit"
                class="text-xs font-semibold text-slate-500 hover:text-indigo-600">
                <i class="fa-solid fa-check mr-1"></i>
                পড়া হয়েছে
            </button>
        </form>
    @endif

    <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST"
        onsubmit="return confirm('আপনি কি এই নোটিফিকেশনটি মুছে ফেলতে চান?')">
        @csrf
        @method('DELETE')

        <button type="submit"
            class="text-xs font-semibold text-slate-400 hover:text-rose-600">
            <i class="fa-regular fa-trash-can mr-1"></i>
            মুছে ফেলুন
        </button>
    </form>
</div>

                </div>

                {{-- Unread Indicator --}}
                @if($isUnread)
                    <span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-indigo-500"></span>
                @endif

            </div>

        @empty

            {{-- Empty State --}}
            <div class="px-6 py-20 text-center">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-indigo-50 text-indigo-400">
                    <i class="fa-regular fa-bell-slash text-3xl"></i>
                </div>

                <h3 class="mt-5 text-lg font-bold text-slate-800">
                    কোনো নোটিফিকেশন নেই!
                </h3>

                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
                    নতুন বই, আপডেট এবং গুরুত্বপূর্ণ ঘোষণা এলে
                    এখানে দেখতে পাবেন।
                </p>

                <a href="{{ route('user.dashboard') }}"
                    class="mt-6 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700">
                    <i class="fa-solid fa-book-open"></i>
                    লাইব্রেরিতে ফিরে যান
                </a>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    @if($notifications->hasPages())
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif

</div>


@push('scripts')
<script>
    function markNotificationReadAndGo(event, link, readUrl) {
        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        if (!token) return;

        event.preventDefault();
        const targetUrl = link.href;

        fetch(readUrl, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            keepalive: true,
        }).finally(() => {
            window.location.assign(targetUrl);
        });
    }
</script>
@endpush

</x-app-layout>