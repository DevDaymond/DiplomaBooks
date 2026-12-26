<x-guest-layout>
    @section('title', 'লগইন / রেজিস্ট্রেশন - DiplomaBooks BD')

    <div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-indigo-50 via-white to-slate-100">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-200 overflow-hidden">
            <!-- Header -->
            <div class="p-8 pb-6 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20 mb-4">
                    <i class="fa-solid fa-book-open-reader text-xl"></i>
                </a>
                <h1 class="text-2xl font-bold text-slate-900">Diploma<span class="text-indigo-600">Books</span></h1>
                <p class="text-xs text-slate-500 mt-1">হক ও টেকনিক্যাল প্রকাশনীর ডিজিটাল লাইব্রেরি</p>
                <x-auth-session-status class="mt-4" :status="session('status')" />
            </div>

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST" class="px-8 pb-8 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">ইমেইল অথবা মোবাইল নম্বর</label>
                    <input id="email" type="text" name="email" required value="{{ old('email') }}" placeholder="student@example.com" class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl outline-none focus:border-indigo-500">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">পাসওয়ারড</label>
                    <input id="password" type="password" name="password" required placeholder="••••••••" autocomplete="current-password" class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl outline-none focus:border-indigo-500">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <div class="flex items-center justify-between text-xs">
                    <label for="remember_me" class="flex items-center gap-2 text-slate-600">
                        <input type="checkbox" name="remember" id="remember_me" class="rounded accent-indigo-600"> মনে রাখুন
                    </label>
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-indigo-600 font-semibold hover:underline">পাসওয়ার্ড ভুলে গেছেন?</a>
                    @endif
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl text-sm font-semibold transition shadow-md shadow-indigo-600/20">
                    লগইন করুন
                </button>
            </form>
            <p class="text-center text-xs text-slate-500 px-8 mb-4">
                নতুন ব্যবহারকারী? <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">রেজিস্ট্রেশন করুন</a>
            </p>
        </div>
    </div>
</x-guest-layout>