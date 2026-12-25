<x-app-layout>
    @section('title', 'অ্যাকাউন্ট সেটিংস - DiplomaBooks BD')

    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        <section class="relative isolate overflow-hidden rounded-[2rem] bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-600 px-6 py-8 text-white shadow-xl shadow-indigo-200/60 sm:px-10 sm:py-10">
            <div class="absolute -right-16 -top-24 -z-10 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
            <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-indigo-50">
                        <i class="fa-solid fa-sliders"></i> অ্যাকাউন্ট কন্ট্রোল সেন্টার
                    </span>
                    <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">প্রোফাইল ও সেটিংস</h1>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-indigo-100 sm:text-base">আপনার পরিচিতি, প্রোফাইল ছবি, পড়াশোনার তথ্য ও নিরাপত্তা এক জায়গা থেকে পরিচালনা করুন।</p>
                </div>
                <a href="{{ route('user.dashboard') }}" class="inline-flex w-fit items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                    <i class="fa-solid fa-arrow-left"></i> লাইব্রেরিতে ফিরুন
                </a>
            </div>
        </section>

        @if (session('status'))
            <div role="status" class="mt-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                @switch(session('status'))
                    @case('profile-updated') প্রোফাইলের তথ্য আপডেট হয়েছে। @break
                    @case('profile-photo-updated') প্রোফাইল ছবি আপডেট হয়েছে। @break
                    @case('profile-photo-removed') প্রোফাইল ছবি সরানো হয়েছে। @break
                    @case('password-updated') পাসওয়ার্ড আপডেট হয়েছে। @break
                    @default পরিবর্তন সংরক্ষণ করা হয়েছে।
                @endswitch
            </div>
        @endif

        <div class="mt-7 grid gap-6 lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-start">
            <div class="space-y-6">
                <section id="profile-photo" class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-5 py-5 sm:px-7">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-indigo-600">আপনার পরিচিতি</p>
                        <h2 class="mt-1 text-xl font-bold text-slate-900">প্রোফাইল ছবি</h2>
                        <p class="mt-1 text-sm text-slate-500">JPG, PNG অথবা WebP · সর্বোচ্চ ২ MB</p>
                    </div>
                    <div x-data="{ previewUrl: null, fileName: null }" class="flex flex-col gap-6 p-5 sm:flex-row sm:items-center sm:px-7 sm:py-6">
                        <div class="flex items-center gap-4">
                            <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-100 to-violet-100 text-3xl font-bold text-indigo-700 ring-4 ring-indigo-50">
                                <template x-if="previewUrl">
                                    <img :src="previewUrl" alt="নির্বাচিত প্রোফাইল ছবির প্রিভিউ" class="h-full w-full object-cover">
                                </template>
                                @if ($user->profile_photo_path)
                                    <img x-show="!previewUrl" src="{{ Storage::disk('public')->url($user->profile_photo_path) }}" alt="{{ $user->name }}-এর প্রোফাইল ছবি" class="h-full w-full object-cover">
                                @else
                                    <span x-show="!previewUrl">{{ mb_substr($user->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-lg font-bold text-slate-900">{{ $user->name }}</p>
                                <p class="truncate text-sm text-slate-500">{{ $user->email }}</p>
                                <p class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                                    <i class="fa-solid fa-graduation-cap"></i> {{ $user->department?->name ?? 'শিক্ষার্থী' }}
                                </p>
                            </div>
                        </div>

                        <div class="sm:ml-auto sm:w-full sm:max-w-sm">
                            <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <label for="profile_photo" class="flex min-h-14 cursor-pointer items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-indigo-200 bg-indigo-50/60 px-4 py-3 text-sm font-semibold text-indigo-700 transition hover:border-indigo-400 hover:bg-indigo-50">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    <span x-text="fileName || 'নতুন ছবি বেছে নিন'">নতুন ছবি বেছে নিন</span>
                                    <input id="profile_photo" name="profile_photo" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" required @change="fileName = $event.target.files[0]?.name ?? null; previewUrl = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                                </label>
                                <x-input-error :messages="$errors->get('profile_photo')" />
                                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                    <i class="fa-solid fa-check"></i> ছবি সংরক্ষণ
                                </button>
                            </form>
                            @if ($user->profile_photo_path)
                                <form method="POST" action="{{ route('profile.photo.destroy') }}" class="mt-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600">
                                        <i class="fa-solid fa-trash-can mr-1.5"></i>ছবি সরান
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </section>

                <section id="personal-settings" class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                    <div class="mb-6 flex items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600"><i class="fa-solid fa-user-pen"></i></span>
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">ব্যক্তিগত ও পড়াশোনার তথ্য</h2>
                            <p class="mt-1 text-sm text-slate-500">লাইব্রেরিতে আপনার বিভাগ এবং পর্ব অনুযায়ী অভিজ্ঞতা সাজান।</p>
                        </div>
                    </div>

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <form id="send-verification" method="POST" action="{{ route('verification.send') }}" class="hidden">
                            @csrf
                        </form>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                        @csrf
                        @method('PATCH')
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">পুরো নাম</label>
                                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>
                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">ইমেইল ঠিকানা</label>
                                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                    <p class="mt-2 text-xs text-amber-700">ইমেইলটি এখনো যাচাই করা হয়নি।</p>
                                @endif
                            </div>
                            <div>
                                <label for="department_id" class="mb-1.5 block text-sm font-semibold text-slate-700">টেকনোলজি / বিভাগ</label>
                                <select id="department_id" name="department_id" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                                    <option value="">বিভাগ নির্বাচন করুন</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}" @selected((string) old('department_id', $user->department_id) === (string) $department->id)>{{ $department->name }} ({{ $department->code }})</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
                            </div>
                            <div>
                                <label for="semester" class="mb-1.5 block text-sm font-semibold text-slate-700">বর্তমান পর্ব</label>
                                <select id="semester" name="semester" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                                    <option value="">পর্ব নির্বাচন করুন</option>
                                    @foreach (range(1, 8) as $semester)
                                        <option value="{{ $semester }}" @selected((string) old('semester', $user->semester) === (string) $semester)>{{ $semester }}ম পর্ব</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('semester')" class="mt-2" />
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <button form="send-verification" type="submit" class="text-left text-sm font-semibold text-indigo-600 hover:text-indigo-700">যাচাইকরণ ইমেইল আবার পাঠান</button>
                            @else
                                <p class="text-xs text-slate-500"><i class="fa-solid fa-shield-halved mr-1 text-emerald-600"></i>আপনার তথ্য নিরাপদে সংরক্ষিত</p>
                            @endif
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <i class="fa-solid fa-floppy-disk"></i> পরিবর্তন সংরক্ষণ
                            </button>
                        </div>
                    </form>
                </section>

                <section id="password-settings" class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                    <div class="mb-6 flex items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><i class="fa-solid fa-lock"></i></span>
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">পাসওয়ার্ড ও নিরাপত্তা</h2>
                            <p class="mt-1 text-sm text-slate-500">নিয়মিত শক্তিশালী পাসওয়ার্ড ব্যবহার করে অ্যাকাউন্ট সুরক্ষিত রাখুন।</p>
                        </div>
                    </div>
                    @include('profile.partials.update-password-form')
                </section>

                <section id="delete-account" class="rounded-3xl border border-rose-200 bg-gradient-to-br from-white to-rose-50/70 p-5 shadow-sm sm:p-7">
                    <div class="mb-5 flex items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-rose-600"><i class="fa-solid fa-triangle-exclamation"></i></span>
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">ঝুঁকিপূর্ণ কার্যক্রম</h2>
                            <p class="mt-1 text-sm text-slate-600">অ্যাকাউন্ট মুছে দিলে আপনার প্রোফাইল ও সংশ্লিষ্ট তথ্য স্থায়ীভাবে মুছে যাবে।</p>
                        </div>
                    </div>
                    @include('profile.partials.delete-user-form')
                </section>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24">
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">সেটিংস মেনু</p>
                    <nav class="mt-4 grid grid-cols-2 gap-2 lg:grid-cols-1" aria-label="প্রোফাইল সেটিংস">
                        <a href="#profile-photo" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-indigo-50 hover:text-indigo-700"><i class="fa-regular fa-image w-5 text-center"></i>প্রোফাইল ছবি</a>
                        <a href="#personal-settings" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-indigo-50 hover:text-indigo-700"><i class="fa-regular fa-id-card w-5 text-center"></i>ব্যক্তিগত তথ্য</a>
                        <a href="#password-settings" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-indigo-50 hover:text-indigo-700"><i class="fa-solid fa-lock w-5 text-center"></i>নিরাপত্তা</a>
                        <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 transition hover:bg-rose-500/10 hover:text-rose-300" aria-label="লগআউট"><i class="fa-solid fa-arrow-right-from-bracket"></i> লগআউট</button>
                    </form>
                        <a href="#delete-account" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50"><i class="fa-solid fa-trash-can w-5 text-center"></i>অ্যাকাউন্ট মুছুন</a>
                    </nav>
                </div>
                <div class="rounded-3xl bg-gradient-to-br from-indigo-600 to-violet-600 p-5 text-white shadow-lg shadow-indigo-200/50">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15"><i class="fa-solid fa-book-open-reader"></i></span>
                    <h3 class="mt-4 font-bold">পড়াশোনা চালিয়ে যান</h3>
                    <p class="mt-1 text-sm leading-relaxed text-indigo-100">আপনার বিভাগের বইগুলো লাইব্রেরি থেকে খুঁজে নিন।</p>
                    <a href="{{ route('user.dashboard') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-white hover:text-indigo-100">লাইব্রেরি খুলুন <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
