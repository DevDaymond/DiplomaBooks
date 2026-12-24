<section>
    <header>
        <h3 class="text-base font-bold text-slate-900">লগইন পাসওয়ার্ড পরিবর্তন</h3>
        <p class="mt-1 text-sm text-slate-500">নতুন পাসওয়ার্ডটি অন্তত ৮ অক্ষরের এবং অন্য কোথাও ব্যবহার করা হয়নি—এমন হওয়া ভালো।</p>
    </header>

    <form method="POST" action="{{ route('password.update') }}" class="mt-5 grid gap-5 sm:grid-cols-2">
        @csrf
        @method('PUT')

        <div class="sm:col-span-2">
            <label for="update_password_current_password" class="mb-1.5 block text-sm font-semibold text-slate-700">বর্তমান পাসওয়ার্ড</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="mb-1.5 block text-sm font-semibold text-slate-700">নতুন পাসওয়ার্ড</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">নতুন পাসওয়ার্ড নিশ্চিত করুন</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center gap-4 sm:col-span-2">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <i class="fa-solid fa-key"></i> পাসওয়ার্ড আপডেট
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-emerald-700"
                >সংরক্ষিত হয়েছে</p>
            @endif
        </div>
    </form>
</section>
