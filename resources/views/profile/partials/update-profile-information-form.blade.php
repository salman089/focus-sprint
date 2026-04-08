<section>
    <header>
        <h2 class="text-lg font-bold text-white sm:text-xl">
            {{ __('Profile Information') }}
        </h2>
        <p class="mt-1 text-xs text-gray-400 sm:text-sm">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5 sm:space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block mb-2 text-sm font-bold text-gray-300">Name</label>
            <input id="name" name="name" type="text" class="block w-full p-3.5 text-white border bg-black/50 border-white/20 rounded-xl focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            <x-input-error class="mt-2 text-xs font-bold text-red-400" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block mb-2 text-sm font-bold text-gray-300">Email</label>
            <input id="email" name="email" type="email" class="block w-full p-3.5 text-white border bg-black/50 border-white/20 rounded-xl focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            <x-input-error class="mt-2 text-xs font-bold text-red-400" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-2 text-sm text-gray-400">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="text-sm text-indigo-400 underline rounded-md hover:text-indigo-300 focus:outline-none">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-emerald-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-col items-center gap-4 pt-4 sm:flex-row">
            <button type="submit" class="w-full px-8 py-3.5 font-bold text-white transition-all border shadow-lg sm:w-auto rounded-xl bg-white/10 border-white/20 hover:bg-white/20 hover:scale-105">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-bold text-emerald-400">
                    {{ __('Saved successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>
