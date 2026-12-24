<section>
    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700 focus:ring-rose-500"
    >অ্যাকাউন্ট স্থায়ীভাবে মুছুন</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-5 p-6 sm:p-8">
            @csrf
            @method('DELETE')

            <div>
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-100 text-rose-600"><i class="fa-solid fa-triangle-exclamation"></i></span>
                <h2 class="mt-4 text-xl font-bold text-slate-900">আপনি কি নিশ্চিত?</h2>
                <p class="mt-1 text-sm leading-relaxed text-slate-600">অ্যাকাউন্ট মুছে দিলে এটি আর পুনরুদ্ধার করা যাবে না। নিশ্চিত করতে আপনার বর্তমান পাসওয়ার্ড দিন।</p>
            </div>

            <div>
                <label for="delete_account_password" class="mb-1.5 block text-sm font-semibold text-slate-700">বর্তমান পাসওয়ার্ড</label>
                <input id="delete_account_password" name="password" type="password" autocomplete="current-password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-rose-500 focus:bg-white focus:ring-2 focus:ring-rose-100">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                <x-secondary-button x-on:click="$dispatch('close')" class="justify-center rounded-xl px-4 py-2.5 text-sm font-semibold">
                    বাতিল
                </x-secondary-button>
                <x-danger-button class="justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700 focus:ring-rose-500">
                    হ্যাঁ, অ্যাকাউন্ট মুছুন
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
