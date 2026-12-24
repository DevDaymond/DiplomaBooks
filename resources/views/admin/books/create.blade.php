@extends('layouts.admin')

@section('title', 'নতুন বই যোগ · DiplomaBooks BD')
@section('page-heading', 'নতুন বই')

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-indigo-700"><i class="fa-solid fa-arrow-left"></i> বইয়ের তালিকায় ফিরুন</a>
        <section class="mt-5 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="bg-gradient-to-r from-indigo-700 to-violet-600 px-5 py-6 text-white sm:px-8 sm:py-8">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-white/15"><i class="fa-solid fa-cloud-arrow-up text-lg"></i></span>
                <h2 class="mt-4 text-2xl font-extrabold">লাইব্রেরিতে বই যোগ করুন</h2>
                <p class="mt-1 text-sm text-indigo-100">বই ও প্রথম অধ্যায় যোগ করুন। একই নাম, বিষয় কোড, বিভাগ ও পর্ব দিয়ে অন্য প্রকাশনী যোগ করলে সেটি একই বইয়ের সংস্করণ হবে।</p>
            </div>

            <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" x-data="{ format: '{{ old('format', 'pdf') }}' }" class="space-y-6 p-5 sm:p-8">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">বইয়ের নাম</label>
                        <input id="title" name="title" type="text" value="{{ old('title', request('title')) }}" required maxlength="255" placeholder="যেমন: কম্পিউটার নেটওয়ার্কিং" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>
                    <div>
                        <label for="subject_code" class="mb-1.5 block text-sm font-semibold text-slate-700">বিষয় কোড</label>
                        <input id="subject_code" name="subject_code" type="text" value="{{ old('subject_code', request('subject_code')) }}" required maxlength="30" placeholder="28562" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                        <x-input-error :messages="$errors->get('subject_code')" class="mt-2" />
                    </div>
                    <div>
                        <label for="department_id" class="mb-1.5 block text-sm font-semibold text-slate-700">টেকনোলজি / বিভাগ</label>
                        <select id="department_id" name="department_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                            <option value="">বিভাগ বাছাই করুন</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected((string) old('department_id', request('department_id')) === (string) $department->id)>{{ $department->name }} ({{ $department->code }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
                    </div>
                    <div>
                        <label for="semester" class="mb-1.5 block text-sm font-semibold text-slate-700">পর্ব</label>
                        <select id="semester" name="semester" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                            @foreach (range(1, 8) as $semester)
                                <option value="{{ $semester }}" @selected((int) old('semester', request('semester', 1)) === $semester)>{{ $semester }}ম পর্ব</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('semester')" class="mt-2" />
                    </div>
                    <div>
                        <label for="publisher" class="mb-1.5 block text-sm font-semibold text-slate-700">এই সংস্করণের প্রকাশনী</label>
                        <select id="publisher" name="publisher" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                            <option value="haq" @selected(old('publisher', request('publisher', 'haq')) === 'haq')>হক পাবলিকেশন্স</option>
                            <option value="technical" @selected(old('publisher') === 'technical')>টেকনিক্যাল</option>
                            <option value="others" @selected(old('publisher') === 'others')>অন্যান্য</option>
                        </select>
                        <x-input-error :messages="$errors->get('publisher')" class="mt-2" />
                    </div>
                    <div>
                        <label for="format" class="mb-1.5 block text-sm font-semibold text-slate-700">বইয়ের ধরন</label>
                        <select id="format" name="format" x-model="format" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                            <option value="pdf">PDF বই</option>
                            <option value="image">পৃষ্ঠা-ছবি</option>
                        </select>
                        <x-input-error :messages="$errors->get('format')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="chapter_title" class="mb-1.5 block text-sm font-semibold text-slate-700">প্রথম অধ্যায়ের নাম</label>
                        <input id="chapter_title" name="chapter_title" type="text" value="{{ old('chapter_title', 'সম্পূর্ণ বই') }}" required maxlength="255" placeholder="যেমন: নেটওয়ার্ক পরিচিতি" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                        <x-input-error :messages="$errors->get('chapter_title')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="cover" class="mb-1.5 block text-sm font-semibold text-slate-700">কভার ছবি <span class="font-normal text-slate-400">(ঐচ্ছিক, সর্বোচ্চ ৪ MB)</span></label>
                        <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-indigo-700">
                        <x-input-error :messages="$errors->get('cover')" class="mt-2" />
                    </div>
                    <div x-show="format === 'pdf'" x-cloak class="sm:col-span-2">
                        <label for="pdf_file" class="mb-1.5 block text-sm font-semibold text-slate-700">PDF ফাইল <span class="text-rose-500">*</span></label>
                        <input id="pdf_file" name="pdf_file" type="file" accept="application/pdf,.pdf" :required="format === 'pdf'" class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-rose-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-rose-700">
                        <p class="mt-1 text-xs text-slate-500">সর্বোচ্চ ফাইল সাইজ ৫০ MB।</p>
                        <x-input-error :messages="$errors->get('pdf_file')" class="mt-2" />
                    </div>
                    <div x-show="format === 'image'" x-cloak class="sm:col-span-2">
                        <label for="page_images" class="mb-1.5 block text-sm font-semibold text-slate-700">স্ক্যান করা পৃষ্ঠা <span class="text-rose-500">*</span></label>
                        <input id="page_images" name="page_images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple :required="format === 'image'" class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-indigo-700">
                        <p class="mt-1 text-xs text-slate-500">একসঙ্গে একাধিক পৃষ্ঠা নির্বাচন করুন; সর্বোচ্চ ১০ MB প্রতি ছবি।</p>
                        <x-input-error :messages="$errors->get('page_images')" class="mt-2" />
                        <x-input-error :messages="$errors->get('page_images.*')" class="mt-2" />
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.books.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">বাতিল</a>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700"><i class="fa-solid fa-cloud-arrow-up"></i> বই সংরক্ষণ করুন</button>
                </div>
            </form>
        </section>
    </div>
@endsection
