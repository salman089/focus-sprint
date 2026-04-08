<section>
    <header>
        <h2 class="text-lg font-bold text-white sm:text-xl">
            {{ __('Update Password') }}
        </h2>
        <p class="mt-1 text-xs text-gray-400 sm:text-sm">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5 sm:space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block mb-2 text-sm font-bold text-gray-300">Current Password</label>
            <input id="update_password_current_password" name="current_password" type="password" class="block w-full p-3.5 text-white border bg-black/50 border-white/20 rounded-xl focus:ring-indigo-500 focus:border-indigo-500" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-xs font-bold text-red-400" />
        </div>

        <div>
            <label for="update_password_password" class="block mb-2 text-sm font-bold text-gray-300">New Password</label>
            <input id="update_password_password" name="password" type="password" class="block w-full p-3.5 text-white border bg-black/50 border-white/20 rounded-xl focus:ring-indigo-500 focus:border-indigo-500" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-xs font-bold text-red-400" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block mb-2 text-sm font-bold text-gray-300">Confirm Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="block w-full p-3.5 text-white border bg-black/50 border-white/20 rounded-xl focus:ring-indigo-500 focus:border-indigo-500" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-xs font-bold text-red-400" />
        </div>

        <div class="flex flex-col items-center gap-4 pt-4 sm:flex-row">
            <button type="submit" class="w-full px-8 py-3.5 font-bold text-white transition-all border shadow-lg sm:w-auto rounded-xl bg-white/10 border-white/20 hover:bg-white/20 hover:scale-105">
                {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-bold text-emerald-400">
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
