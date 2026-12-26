<x-guest-layout>
    @section('title', 'রেজিস্ট্রেশন - DiplomaBooks BD')

    <div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-indigo-50 via-white to-slate-100">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-200 overflow-hidden">
            <!-- Header -->
            <div class="p-8 pb-6 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20 mb-4">
                    <i class="fa-solid fa-book-open-reader text-xl"></i>
                </a>
                <h1 class="text-2xl font-bold text-slate-900">Diploma<span class="text-indigo-600">Books</span></h1>
                <p class="text-xs text-slate-500 mt-1">হক ও টেকনিক্যাল প্রকাশনীর ডিজিটাল লাইব্রেরি</p>
            </div>

            <!-- Register Form -->
            <form action="{{ route('register') }}" method="POST" class="px-8 pb-8 space-y-3.5">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">আপনার নাম <span class="text-red-500">*</span></label>
                    <input id="name" type="text" name="name" required placeholder="পূর্ণ নাম লিখুন" class="w-full px-4 py-2 text-sm border border-slate-200 rounded-xl outline-none focus:border-indigo-500">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">ইমেইল <span class="text-red-500">*</span></label>
                    <input id="email" type="email" name="email" required placeholder="example@gmail.com" class="w-full px-4 py-2 text-sm border border-slate-200 rounded-xl outline-none focus:border-indigo-500">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="department" class="block text-xs font-semibold text-slate-700 mb-1">টেকনোলজি <span class="text-red-500">*</span></label>
                        <select id="department" name="department" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl outline-none">
                            @forelse ($departments as $department)
                                <option value="{{ $department->code }}" @selected(old('department') === $department->code)>
                                    {{ $department->name }} ({{ $department->code }})
                                </option>
                            @empty
                                <option value="">কোনো টেকনোলজি পাওয়া যায়নি</option>
                            @endforelse
                        </select>
                        <x-input-error :messages="$errors->get('department')" class="mt-2" />
                    </div>
                    <div>
                        <label for="semester" class="block text-xs font-semibold text-slate-700 mb-1">পর্ব</label>
                        <select id="semester" name="semester" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl outline-none">
                            <option value="1" @selected(old('semester') === '1')>১ম পর্ব</option>
                            <option value="2" @selected(old('semester') === '2')>২য় পর্ব</option>
                            <option value="3" @selected(old('semester') === '3')>৩য় পর্ব</option>
                            <option value="4" @selected(old('semester') === '4')>৪র্থ পর্ব</option>
                            <option value="5" @selected(old('semester') === '5')>৫ম পর্ব</option>
                            <option value="6" @selected(old('semester') === '6')>৬ষ্ঠ পর্ব</option>
                            <option value="7" @selected(old('semester') === '7')>৭ম পর্ব</option>
                            <option value="8" @selected(old('semester') === '8')>৮ম পর্ব</option>
                        </select>
                        <x-input-error :messages="$errors->get('semester')" class="mt-2" />
                    </div>
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">পাসওয়ার্ড <span class="text-red-500">*</span></label>
                    <input id="password" type="password" name="password" required placeholder="কমপক্ষে ৮ অক্ষর" class="w-full px-4 py-2 text-sm border border-slate-200 rounded-xl outline-none focus:border-indigo-500">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">পাসওয়ার্ড নিশ্চিতকরণ <span class="text-red-500">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="কমপক্ষে ৮ অক্ষর" class="w-full px-4 py-2 text-sm border border-slate-200 rounded-xl outline-none focus:border-indigo-500">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
                <button type="submit" class="w-full bg-slate-900 hover:bg-indigo-600 text-white py-2.5 rounded-xl text-sm font-semibold transition mt-2">
                    রেজিস্ট্রেশন সম্পন্ন করুন
                </button>
            </form>
            <p class="text-center text-xs text-slate-500 px-8 mb-4">
                ইতিমধ্যেই রেজিস্ট্রেশন করেছেন? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">লগইন করুন</a>
        </div>
    </div>
</x-guest-layout>