<x-app-layout>
    <div class="max-w-4xl px-4 py-8 mx-auto space-y-6 sm:py-12 sm:px-6 lg:px-8 sm:space-y-8">

        <div class="mb-6 sm:px-0 sm:mb-8">
            <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl drop-shadow-md">Account Profile</h1>
            <p class="mt-1 text-sm font-medium text-gray-400 sm:text-base">Manage your settings and preferences.</p>
        </div>

        <div class="p-5 border shadow-2xl sm:p-10 bg-black/40 backdrop-blur-xl border-white/10 rounded-2xl sm:rounded-3xl">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-5 border shadow-2xl sm:p-10 bg-black/40 backdrop-blur-xl border-white/10 rounded-2xl sm:rounded-3xl">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-5 border shadow-2xl sm:p-10 bg-red-950/20 backdrop-blur-xl border-red-500/20 rounded-2xl sm:rounded-3xl">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</x-app-layout>
