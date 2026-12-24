<x-guest-layout>
    @section('title', 'DiplomaBooks BD - ডিপ্লোমা ইঞ্জিনিয়ারিং বই পোর্টাল')
    <!-- Navbar -->
    <header class="glass-nav sticky top-0 z-50 border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div
                    class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-lg shadow-indigo-600/20">
                    <i class="fa-solid fa-book-open-reader text-lg"></i>
                </div>
                <div>
                    <span class="text-xl font-bold text-slate-900 tracking-tight">Diploma<span
                            class="text-indigo-600">Books</span></span>
                    <span class="block text-[10px] font-medium text-slate-500 -mt-1">BTEB Online Library</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#publishers" class="hover:text-indigo-600 transition">প্রকাশনীসমূহ</a>
                <a href="#books" class="hover:text-indigo-600 transition">সকল বই</a>
                <a href="#ai-exam" class="hover:text-indigo-600 transition flex items-center gap-1.5">
                    AI এক্সাম পোর্টাল <span
                        class="px-2 py-0.5 text-[10px] bg-amber-100 text-amber-700 rounded-full font-semibold">Soon</span>
                </a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('user.dashboard') }}"
                        class="text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl transition shadow-sm">
                        ড্যাশবোর্ড
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="text-sm font-semibold text-slate-700 hover:text-indigo-600 px-3 py-2 transition">লগইন</a>
                    <a href="{{ route('register') }}"
                        class="text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl transition shadow-sm">
                        রেজিস্ট্রেশন
                    </a>
                @endauth
                @hasanyrole('admin|super-admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="text-sm font-semibold bg-slate-900 hover:bg-indigo-600 text-white px-4 py-2 rounded-xl transition shadow-sm">
                        অ্যাডমিন প্যানেল
                    </a>
                @endhasanyrole
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-b from-indigo-50/70 via-white to-slate-50 pt-16 pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-100/80 text-indigo-700 text-xs font-semibold mb-6">
                <i class="fa-solid fa-sparkles"></i> ডিপ্লোমা ইঞ্জিনিয়ারিং শিক্ষার্থীদের জন্য সম্পূর্ণ ফ্রি ডিজিটাল
                লাইব্রেরি
            </div>
            <h1
                class="text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-900 tracking-tight leading-tight max-w-4xl mx-auto">
                হক ও টেকনিক্যাল প্রকাশনীর সকল বই পড়ুন <span class="text-indigo-600">একই প্ল্যাটফর্মে</span>
            </h1>
            <p class="mt-6 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                আপনার ডিপার্টমেন্ট ও সেমিস্টার অনুযায়ী যেকোনো বইয়ের ছবি বা PDF ফরম্যাট সরাসরি অনলাইনে পড়ুন। সাথে আসছে
                বইভিত্তিক AI-পাওয়ার্ড স্মার্ট এক্সাম পোর্টাল!
            </p>

            <!-- Search Box -->
            <div class="mt-10 max-w-2xl mx-auto">
                <form action="#" method="GET"
                    class="flex flex-col sm:flex-row gap-2 bg-white p-2 rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200">
                    <div class="flex-1 flex items-center px-3">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 mr-3"></i>
                        <input type="text" placeholder="বইয়ের নাম বা বিষয় কোড লিখুন (যেমন: 28562)..."
                            class="w-full py-2.5 text-sm outline-none bg-transparent">
                    </div>
                    <select
                        class="px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl outline-none text-slate-700 font-medium">
                        <option value="">সকল প্রকাশনী</option>
                        <option value="haq">হক পাবলিকেশন্স</option>
                        <option value="technical">টেকনিক্যাল প্রকাশনী</option>
                    </select>
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition shadow-md shadow-indigo-600/20">
                        খুঁজুন
                    </button>
                </form>
            </div>

            <!-- Quick Stats -->
            <div class="mt-12 flex flex-wrap justify-center gap-8 sm:gap-14 text-slate-700">
                <div>
                    <div class="text-2xl sm:text-3xl font-bold text-slate-900">৫০০+</div>
                    <div class="text-xs sm:text-sm text-slate-500 mt-1">ডিপ্লোমা বই</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold text-slate-900">২টি</div>
                    <div class="text-xs sm:text-sm text-slate-500 mt-1">প্রধান প্রকাশনী (হক ও টেকনিক্যাল)</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold text-slate-900">PDF & Pic</div>
                    <div class="text-xs sm:text-sm text-slate-500 mt-1">ভিউ অনলি রিডার</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Publishers Section -->
    <section id="publishers" class="py-16 bg-white border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">প্রকাশনী বেছে নিন</h2>
                <p class="text-slate-500 mt-2 text-sm sm:text-base">আপনার পছন্দের পাবলিশারের সকল সেমিস্টারের বই
                    আলাদাভাবে ব্রাউজ করুন</p>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Haq Publication Card -->
                <a href="{{ url('/user/dashboard?publisher=haq') }}"
                    class="group p-8 rounded-3xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-200/70 hover:border-emerald-400 transition flex items-start justify-between">
                    <div>
                        <span class="px-3 py-1 bg-emerald-600 text-white text-xs font-semibold rounded-full">Haq
                            Publication</span>
                        <h3 class="text-2xl font-bold text-slate-900 mt-4 group-hover:text-emerald-700 transition">হক
                            পাবলিকেশন্স</h3>
                        <p class="text-slate-600 text-sm mt-2 leading-relaxed">কম্পিউটার, ইলেকট্রিক্যাল, সিভিলসহ সকল
                            টেকনোলজির ১ম থেকে ৮ম পর্বের হক প্রকাশনীর বইসমূহ।</p>
                        <div class="mt-5 inline-flex items-center text-sm font-semibold text-emerald-700">
                            বইগুলো দেখুন <i
                                class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition"></i>
                        </div>
                    </div>
                    <div
                        class="w-16 h-16 rounded-2xl bg-white shadow-sm flex items-center justify-center text-emerald-600 text-2xl shrink-0">
                        <i class="fa-solid fa-book"></i>
                    </div>
                </a>

                <!-- Technical Publication Card -->
                <a href="{{ url('/user/dashboard?publisher=technical') }}"
                    class="group p-8 rounded-3xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200/70 hover:border-blue-400 transition flex items-start justify-between">
                    <div>
                        <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full">Technical
                            Publication</span>
                        <h3 class="text-2xl font-bold text-slate-900 mt-4 group-hover:text-blue-700 transition">
                            টেকনিক্যাল প্রকাশনী</h3>
                        <p class="text-slate-600 text-sm mt-2 leading-relaxed">BTEB সিলেবাস অনুযায়ী সাজানো টেকনিক্যাল
                            প্রকাশনীর সকল টেকনোলজির বইয়ের পিডিএফ ও ইমেজ কালেকশন।</p>
                        <div class="mt-5 inline-flex items-center text-sm font-semibold text-blue-700">
                            বইগুলো দেখুন <i
                                class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition"></i>
                        </div>
                    </div>
                    <div
                        class="w-16 h-16 rounded-2xl bg-white shadow-sm flex items-center justify-center text-blue-600 text-2xl shrink-0">
                        <i class="fa-solid fa-books"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Future AI Exam Portal Banner -->
    <section id="ai-exam" class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-slate-900 text-white p-8 sm:p-12 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl -mr-20 -mt-20">
                </div>
                <div class="relative z-10 grid md:grid-cols-2 gap-8 items-center">
                    <div>
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-xs font-semibold border border-indigo-400/30">
                            <i class="fa-solid fa-robot"></i> আগামী ফিচার (Coming Soon)
                        </span>
                        <h2 class="text-3xl font-bold mt-4 leading-snug">AI-বেসড এক্সাম পোর্টাল</h2>
                        <p class="text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                            আপনি যে বইটি পড়বেন, আমাদের AI সরাসরি সেই বইয়ের অধ্যায় থেকে আপনার জন্য MCQ, সংক্ষিপ্ত ও
                            রচনামূলক প্রশ্ন তৈরি করে পরীক্ষা নেবে এবং তাৎক্ষণিক রেজাল্ট ও ফিডব্যাক দেবে।
                        </p>
                    </div>
                    <div class="flex md:justify-end">
                        <div class="bg-slate-800/80 border border-slate-700 p-5 rounded-2xl w-full max-w-sm">
                            <div class="flex items-center gap-3 text-sm text-indigo-400 font-medium mb-3">
                                <i class="fa-solid fa-microchip"></i> AI Question Generator
                            </div>
                            <div class="space-y-2.5">
                                <div class="h-3 bg-slate-700 rounded w-3/4"></div>
                                <div class="h-3 bg-slate-700 rounded w-full"></div>
                                <div class="h-3 bg-slate-700 rounded w-5/6"></div>
                            </div>
                            <div
                                class="mt-4 pt-4 border-t border-slate-700 flex justify-between items-center text-xs text-slate-400">
                                <span>বইভিত্তিক মক টেস্ট</span>
                                <span class="text-emerald-400 font-semibold">শীঘ্রই আসছে...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
