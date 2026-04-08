<section x-data="{ confirmingUserDeletion: false }">
    <header>
        <h2 class="text-lg font-bold text-red-400 sm:text-xl">
            {{ __('Delete Account') }}
        </h2>
        <p class="mt-1 text-xs text-gray-400 sm:text-sm">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button @click="confirmingUserDeletion = true" class="w-full px-6 py-3.5 mt-6 font-bold text-white transition-all border shadow-lg sm:w-auto rounded-xl bg-red-600/80 border-red-500/50 hover:bg-red-500 shadow-red-900/20">
        {{ __('Delete Account') }}
    </button>

    <template x-teleport="body">

        <div x-show="confirmingUserDeletion" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0">

            <div x-show="confirmingUserDeletion"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 @click="confirmingUserDeletion = false"
                 class="absolute inset-0 bg-black/60 backdrop-blur-md"></div>

            <div x-show="confirmingUserDeletion"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
                 class="relative w-full max-w-lg p-6 mx-4 border shadow-2xl sm:p-8 bg-black/80 backdrop-blur-2xl border-red-500/30 rounded-2xl sm:rounded-3xl z-[101]">

                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <h2 class="text-lg font-bold text-white sm:text-xl">
                        {{ __('Are you sure you want to delete your account?') }}
                    </h2>

                    <p class="mt-2 text-xs text-gray-400 sm:text-sm">
                        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                    </p>

                    <div class="mt-6">
                        <label for="password" class="sr-only">{{ __('Password') }}</label>
                        <input id="password" name="password" type="password" class="block w-full p-3.5 text-white placeholder-gray-500 border bg-black/50 border-white/20 rounded-xl focus:ring-red-500 focus:border-red-500" placeholder="{{ __('Password') }}" />
                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-xs font-bold text-red-400" />
                    </div>

                    <div class="flex flex-col gap-3 mt-8 sm:flex-row sm:justify-end">
                        <button type="button" @click="confirmingUserDeletion = false" class="w-full px-6 py-3.5 font-bold text-gray-300 transition-colors border sm:w-auto rounded-xl bg-white/5 border-white/10 hover:bg-white/10">
                            {{ __('Cancel') }}
                        </button>

                        <button type="submit" class="w-full px-6 py-3.5 font-bold text-white transition-all bg-red-600 shadow-lg sm:w-auto rounded-xl hover:bg-red-500 shadow-red-900/20">
                            {{ __('Confirm Delete') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </template>
</section>
