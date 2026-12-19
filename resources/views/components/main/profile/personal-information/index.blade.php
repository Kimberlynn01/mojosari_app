@props(['user' => null])
@use('Illuminate\Support\Js')

@php
    $user = $user ?? auth()->user();
    $profile = [
        'firstName' => $user->name,
        'fullName' => $user->name,
        'email' => $user->email,
        'phone' => $user->phone ?: '-',
        'role' => $user->role ?? 'Administrator',
        'avatarUrl' => $user->profile ? asset('storage/' . $user->profile) : '',
    ];
@endphp

<x-ui.card x-data="{
    profileData: {{ Js::from($profile) }},
    get initialLetter() {
        return this.profileData.firstName && this.profileData.firstName.trim() ?
            this.profileData.firstName.trim()[0].toUpperCase() :
            'U';
    },
}"
    {{ $attributes->merge(['class' => 'relative overflow-hidden border border-gray-200 p-5 sm:p-6 lg:p-7 dark:border-gray-700']) }}>
    <x-ui.dialog>
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-base font-semibold text-gray-800 sm:text-lg dark:text-white/90">
                Personal Information
            </h2>

            <x-ui.button type="button" variant="outline" size="sm" class="h-9 gap-2 px-3.5" @click="show()">
                <x-svg.pencil class="size-4.5" />
                <span>Edit</span>
            </x-ui.button>
        </div>

        <div class="mt-2 flex items-center gap-4 sm:gap-6">
            <x-ui.avatar class="size-16 shrink-0 sm:size-20">
                @if ($user->profile)
                    <x-ui.avatar.image src="{{ asset('storage/' . $user->profile) }}" alt="{{ $user->name }}" />
                @endif
                <x-ui.avatar.fallback
                    class="bg-brand-400 text-xl font-medium text-white sm:text-2xl dark:bg-brand-400 dark:text-white">
                    <span x-text="initialLetter"></span>
                </x-ui.avatar.fallback>
            </x-ui.avatar>

            <div class="flex flex-col gap-1">
                <h3 class="text-base font-semibold text-gray-800 sm:text-lg dark:text-white/90"
                    x-text="profileData.fullName"></h3>

                <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500 sm:text-sm dark:text-gray-400">
                    <span x-text="profileData.role"></span>
                </div>
            </div>
        </div>

        <div class="mt-2 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <x-main.profile.personal-information.info-field label="Nama" value="profileData.firstName" />
            <x-main.profile.personal-information.info-field label="Phone" value="profileData.phone" />
            <x-main.profile.personal-information.info-field label="Email address" value="profileData.email" />
        </div>

        <x-main.profile.personal-information.edit-dialog :user="$user" />
    </x-ui.dialog>
</x-ui.card>
