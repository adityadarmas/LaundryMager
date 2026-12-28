<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-xs text-knoll-ink">Akun</p>
            <h1 class="mt-0.5 text-xl font-black text-knoll-charcoal">Profil &amp; Keamanan</h1>
        </div>
    </x-slot>

    <div class="mx-auto max-w-[1280px] px-6 py-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="knoll-card p-6 sm:p-8 lg:col-span-7">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="space-y-6 lg:col-span-5">
                <div class="knoll-card p-6 sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="knoll-card border-red-200 bg-red-50/40 p-6 sm:p-8">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
