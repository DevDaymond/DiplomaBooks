<x-app-llayout>
    @section('title', 'AI এক্সাম পোর্টাল - DiplomaBooks BD')

    <div x-data="{ step: 'setup', selectedAnswer: null }" class="min-h-screen bg-slate-50 flex flex-col">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200 h-16 px-4 sm:px-8 flex items-center justify-between">
            <a href="{{ url('/user/dashboard') }}" class="flex items-center gap-2 text-slate-700 hover:text-indigo-600 font-semibold text-sm">
                <i class="fa-solid fa-arrow-left"></i> ড্যাশবোর্ডে ফিরুন
            </a>
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-robot text-indigo-600"></i>
                <span class="font-bold text-slate-900">AI Exam Portal</span>
                <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-700 rounded-full">Beta UI</span>
            </div>
        </header>

        <main class="max-w-3xl w-full mx-auto px-4 py-10 flex-1">
            <!-- Step 1: Exam Setup -->
            <div x-show="step === 'setup'" class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-10">
                <div class="text-center mb-8">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl mx-auto mb-4">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900">বই থেকে AI প্রশ্ন তৈরি করুন</h1>
                    <p class="text-sm text-slate-500 mt-2">আপনার পছন্দের বই ও অধ্যায় নির্বাচন করুন, AI তাৎক্ষণিক পরীক্ষা তৈরি করে দেবে।</p>
                </div>

                <div class="space-y-4">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">প্রকাশনী</label>
                            <select class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 outline-none">
                                <option>হক পাবলিকেশন্স</option>
                                <option>টেকনিক্যাল প্রকাশনী</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">বই নির্বাচন করুন</label>
                            <select class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 outline-none">
                                <option>কম্পিউটার নেটওয়ার্কিং (28562)</option>
                                <option>সাইবার সিকিউরিটি অ্যান্ড ইথিক্স (28573)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">প্রশ্নের ধরন</label>
                            <select class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 outline-none">
                                <option>MCQ (বহুনির্বাচনি)</option>
                                <option>অতি সংক্ষিপ্ত প্রশ্ন</option>
                                <option>সংক্ষিপ্ত প্রশ্ন</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">প্রশ্নের সংখ্যা</label>
                            <select class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 outline-none">
                                <option>১০ টি প্রশ্ন</option>
                                <option>২০ টি প্রশ্ন</option>
                                <option>৩০ টি প্রশ্ন</option>
                            </select>
                        </div>
                    </div>

                    <button @click="step = 'quiz'" class="w-full mt-4 bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl text-sm font-bold transition shadow-lg shadow-indigo-600/20">
                        <i class="fa-solid fa-play mr-1.5"></i> ডেমো কুইজ শুরু করুন
                    </button>
                </div>
            </div>

            <!-- Step 2: Demo Quiz View -->
            <div x-show="step === 'quiz'" x-cloak class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                    <span class="text-xs font-bold px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full">প্রশ্ন ১ / ১০</span>
                    <span class="text-xs font-mono text-slate-500"><i class="fa-regular fa-clock mr-1"></i> ০৯:৪৫</span>
                </div>

                <h2 class="text-lg font-bold text-slate-900 mb-6">OSI মডেলের মোট কতটি লেয়ার (Layer) রয়েছে?</h2>

                <div class="space-y-3">
                    <template x-for="(opt, idx) in ['৫ টি', '৬ টি', '৭ টি', '৮ টি']" :key="idx">
                        <button @click="selectedAnswer = idx" :class="selectedAnswer === idx ? 'border-indigo-600 bg-indigo-50 text-indigo-900' : 'border-slate-200 hover:bg-slate-50 text-slate-700'" class="w-full text-left px-4 py-3.5 rounded-xl border-2 text-sm font-medium transition flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full border flex items-center justify-center text-xs font-bold" :class="selectedAnswer === idx ? 'bg-indigo-600 text-white border-indigo-600' : 'border-slate-300'" x-text="['ক', 'খ', 'গ', 'ঘ'][idx]"></span>
                            <span x-text="opt"></span>
                        </button>
                    </template>
                </div>

                <div class="mt-8 flex items-center justify-between">
                    <button @click="step = 'setup'; selectedAnswer = null" class="text-sm font-semibold text-slate-500 hover:text-slate-800">← ফিরে যান</button>
                    <button @click="alert('ডেমো সম্পন্ন! সঠিক উত্তর: গ) ৭ টি')" class="bg-slate-900 hover:bg-indigo-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition">
                        সাবমিট করুন
                    </button>
                </div>
            </div>
        </main>
    </div>
    </x-app-layout>