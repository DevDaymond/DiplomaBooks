@extends('layouts.admin')

@section('title', 'ইউজার ম্যানেজমেন্ট · DiplomaBooks BD')
@section('page-heading', 'ইউজার ম্যানেজমেন্ট')

@section('content')
    <section class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.16em] text-indigo-600">অ্যাক্সেস ও অ্যাকাউন্ট</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">ইউজার পরিচালনা</h2>
            <p class="mt-2 text-sm text-slate-500">শিক্ষার্থীর প্রোফাইল, বিভাগ, পর্ব এবং অনুমোদিত ভূমিকা আপডেট করুন।</p>
        </div>
        <span class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600"><i class="fa-solid fa-users text-indigo-600"></i>{{ number_format($users->total()) }} জন</span>
    </section>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mt-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row">
        <label class="relative flex-1">
            <span class="sr-only">নাম বা ইমেইল খুঁজুন</span>
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="নাম বা ইমেইল দিয়ে খুঁজুন..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
        </label>
        <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">খুঁজুন</button>
    </form>

    <section class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h3 class="font-bold text-slate-900">অ্যাকাউন্ট তালিকা</h3>
                <p class="mt-1 text-xs text-slate-500">নিজের অ্যাকাউন্ট বা আপনার চেয়ে উচ্চতর ভূমিকা পরিবর্তন করা যাবে না।</p>
            </div>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600"><i class="fa-solid fa-user-shield"></i></span>
        </div>

        @if ($users->isEmpty())
            <div class="px-6 py-14 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-xl text-slate-400"><i class="fa-solid fa-user-slash"></i></span>
                <h3 class="mt-4 font-bold text-slate-900">কোনো ইউজার পাওয়া যায়নি</h3>
                <p class="mt-1 text-sm text-slate-500">সার্চ শব্দ পরিবর্তন করে আবার চেষ্টা করুন।</p>
            </div>
        @else
            <div class="hidden overflow-x-auto xl:block">
                <table class="w-full min-w-[1050px] text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">ইউজার</th>
                            <th class="px-5 py-3.5">পড়াশোনা</th>
                            <th class="px-5 py-3.5">অ্যাক্সেস</th>
                            <th class="px-5 py-3.5">অ্যাকাউন্ট তৈরি</th>
                            <th class="px-5 py-3.5 text-right">পরিবর্তন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            @php
                                $isSelf = $user->is(auth()->user());
                                $isProtected = ! $isSuperAdmin && $user->hasAnyRole(['admin', 'super-admin']);
                                $canEdit = ! $isSelf && ! $isProtected;
                            @endphp
                            <tr class="align-top hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($user->profile_photo_path)
                                            <img src="{{ Storage::disk('public')->url($user->profile_photo_path) }}" alt="" class="h-10 w-10 rounded-xl object-cover">
                                        @else
                                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 font-bold text-indigo-700">{{ mb_substr($user->name, 0, 1) }}</span>
                                        @endif
                                        <span class="min-w-0"><span class="block max-w-48 truncate font-bold text-slate-900">{{ $user->name }}</span><span class="block max-w-48 truncate text-xs text-slate-500">{{ $user->email }}</span></span>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($canEdit)
                                        <select form="update-user-{{ $user->id }}" name="department_id" aria-label="{{ $user->name }} বিভাগ" class="rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs text-slate-700">
                                            <option value="">বিভাগ নেই</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}" @selected((string) $user->department_id === (string) $department->id)>{{ $department->code }}</option>
                                            @endforeach
                                        </select>
                                        <select form="update-user-{{ $user->id }}" name="semester" aria-label="{{ $user->name }} পর্ব" class="mt-2 rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs text-slate-700">
                                            <option value="">পর্ব নেই</option>
                                            @foreach (range(1, 8) as $semester)
                                                <option value="{{ $semester }}" @selected((string) $user->semester === (string) $semester)>{{ $semester }}ম</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <span class="text-xs text-slate-600">{{ $user->department?->code ?? '—' }} · {{ $user->semester ? $user->semester.'ম পর্ব' : '—' }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @if ($canEdit)
                                        <select form="update-user-{{ $user->id }}" name="role" aria-label="{{ $user->name }} role" class="rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs font-semibold text-slate-700">
                                            @if ($isSuperAdmin)<option value="user" @selected($user->hasRole('user'))>শিক্ষার্থী</option><option value="admin" @selected($user->hasRole('admin'))>অ্যাডমিন</option><option value="super-admin" @selected($user->hasRole('super-admin'))>সুপার অ্যাডমিন</option>@else<option value="user" selected>শিক্ষার্থী</option>@endif
                                        </select>
                                    @else
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $user->hasRole('super-admin') ? 'bg-violet-50 text-violet-700' : ($user->hasRole('admin') ? 'bg-indigo-50 text-indigo-700' : 'bg-slate-100 text-slate-600') }}">{{ $user->hasRole('super-admin') ? 'সুপার অ্যাডমিন' : ($user->hasRole('admin') ? 'অ্যাডমিন' : 'শিক্ষার্থী') }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500">{{ $user->created_at?->format('d M Y') }}</td>
                                <td class="px-5 py-4">
                                    @if ($canEdit)
                                        <div class="flex justify-end gap-2">
                                            <form id="update-user-{{ $user->id }}" method="POST" action="{{ route('admin.users.update', $user) }}" class="contents">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="name" value="{{ $user->name }}">
                                                <input type="hidden" name="email" value="{{ $user->email }}">
                                                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700"><i class="fa-solid fa-floppy-disk"></i> সংরক্ষণ</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('{{ $user->name }}-এর অ্যাকাউন্ট মুছে ফেলবেন?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-lg text-rose-600 hover:bg-rose-50" aria-label="{{ $user->name }} মুছুন"><i class="fa-solid fa-trash-can"></i></button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="flex justify-end items-center gap-1.5 text-xs font-semibold text-slate-400"><i class="fa-solid fa-lock"></i>{{ $isSelf ? 'নিজের অ্যাকাউন্ট' : 'সুরক্ষিত ভূমিকা' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 xl:hidden">
                @foreach ($users as $user)
                    @php
                        $isSelf = $user->is(auth()->user());
                        $isProtected = ! $isSuperAdmin && $user->hasAnyRole(['admin', 'super-admin']);
                        $canEdit = ! $isSelf && ! $isProtected;
                    @endphp
                    <article class="space-y-4 p-4 sm:p-5">
                        <div class="flex items-center gap-3">
                            @if ($user->profile_photo_path)
                                <img src="{{ Storage::disk('public')->url($user->profile_photo_path) }}" alt="" class="h-11 w-11 rounded-xl object-cover">
                            @else
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 font-bold text-indigo-700">{{ mb_substr($user->name, 0, 1) }}</span>
                            @endif
                            <div class="min-w-0 flex-1"><h3 class="truncate font-bold text-slate-900">{{ $user->name }}</h3><p class="truncate text-xs text-slate-500">{{ $user->email }}</p></div>
                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $user->hasRole('super-admin') ? 'bg-violet-50 text-violet-700' : ($user->hasRole('admin') ? 'bg-indigo-50 text-indigo-700' : 'bg-slate-100 text-slate-600') }}">{{ $user->hasRole('super-admin') ? 'সুপার অ্যাডমিন' : ($user->hasRole('admin') ? 'অ্যাডমিন' : 'শিক্ষার্থী') }}</span>
                        </div>
                        <p class="text-xs text-slate-500">{{ $user->department?->name ?? 'বিভাগ নির্ধারিত নয়' }} · {{ $user->semester ? $user->semester.'ম পর্ব' : 'পর্ব নির্ধারিত নয়' }} · {{ $user->created_at?->format('d M Y') }}</p>
                        @if ($canEdit)
                            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="grid grid-cols-2 gap-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="name" value="{{ $user->name }}">
                                <input type="hidden" name="email" value="{{ $user->email }}">
                                <select name="department_id" aria-label="বিভাগ" class="col-span-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-700"><option value="">বিভাগ নেই</option>@foreach ($departments as $department)<option value="{{ $department->id }}" @selected((string) $user->department_id === (string) $department->id)>{{ $department->name }} ({{ $department->code }})</option>@endforeach</select>
                                <select name="semester" aria-label="পর্ব" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-700"><option value="">পর্ব নেই</option>@foreach (range(1, 8) as $semester)<option value="{{ $semester }}" @selected((string) $user->semester === (string) $semester)>{{ $semester }}ম পর্ব</option>@endforeach</select>
                                <select name="role" aria-label="ভূমিকা" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-700">@if ($isSuperAdmin)<option value="user" @selected($user->hasRole('user'))>শিক্ষার্থী</option><option value="admin" @selected($user->hasRole('admin'))>অ্যাডমিন</option><option value="super-admin" @selected($user->hasRole('super-admin'))>সুপার অ্যাডমিন</option>@else<option value="user" selected>শিক্ষার্থী</option>@endif</select>
                                <button type="submit" class="col-span-2 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-bold text-white"><i class="fa-solid fa-floppy-disk"></i> পরিবর্তন সংরক্ষণ</button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('{{ $user->name }}-এর অ্যাকাউন্ট মুছে ফেলবেন?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full rounded-xl border border-rose-200 px-4 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50"><i class="fa-solid fa-trash-can mr-2"></i>অ্যাকাউন্ট মুছুন</button>
                            </form>
                        @else
                            <p class="rounded-xl bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-500"><i class="fa-solid fa-lock mr-1.5"></i>{{ $isSelf ? 'আপনি নিজের অ্যাকাউন্ট এখান থেকে পরিবর্তন করতে পারবেন না।' : 'এই অ্যাকাউন্টের ভূমিকা পরিবর্তনের অনুমতি নেই।' }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif

        @if ($users->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $users->links() }}</div>
        @endif
    </section>
@endsection
