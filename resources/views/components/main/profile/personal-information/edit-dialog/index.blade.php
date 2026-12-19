@props(['user' => null])
@use('Illuminate\Support\Js')

@php
    $user = $user ?? auth()->user();
    $error = 'mt-1 text-xs text-red-500';
    $initialForm = [
        'name' => old('name', $user->name ?? ''),
        'email' => old('email', $user->email ?? ''),
        'phone' => old('phone', $user->phone ?? ''),
        'avatarUrl' => $user?->profile ? asset('storage/' . $user->profile) : '',
    ];
@endphp

<x-ui.dialog.content class="max-h-[90vh] w-full overflow-hidden p-0 sm:max-w-2xl">
    <x-ui.scroll-area class="max-h-[90vh]" viewport-class="max-h-[90vh]">
        <div class="p-6 sm:p-8">
            <x-ui.dialog.header class="gap-1 sm:gap-2">
                <x-ui.dialog.title class="text-xl font-semibold text-gray-800 sm:text-2xl dark:text-white/90">
                    Edit Personal Information
                </x-ui.dialog.title>
                <x-ui.dialog.description class="text-sm text-gray-500 dark:text-gray-400">
                    Perbarui informasi profil Anda agar tetap akurat.
                </x-ui.dialog.description>
            </x-ui.dialog.header>

            <form action="{{ route('dashboard.profile.update') }}" method="POST" enctype="multipart/form-data"
                class="mt-4 space-y-6" novalidate x-data="{
                    initial: {{ Js::from($initialForm) }},
                    form: {{ Js::from($initialForm) }},
                    errors: {},
                    touched: {},
                    avatarFileUrl: null,
                    get previewAvatarUrl() {
                        return this.avatarFileUrl || this.form.avatarUrl || '';
                    },
                    get initialLetter() {
                        const n = (this.form.name || '').trim();
                        return n ? n[0].toUpperCase() : 'U';
                    },
                    resetForm() {
                        this.form = { ...this.initial };
                        this.errors = {};
                        this.touched = {};
                        if (this.avatarFileUrl) {
                            URL.revokeObjectURL(this.avatarFileUrl);
                            this.avatarFileUrl = null;
                        }
                        const fileInput = this.$el.querySelector('#profile_avatar');
                        if (fileInput) fileInput.value = '';
                    },
                    onAvatarChange(e) {
                        if (this.avatarFileUrl) {
                            URL.revokeObjectURL(this.avatarFileUrl);
                            this.avatarFileUrl = null;
                        }
                        const file = e.target.files?.[0];
                        if (file) {
                            this.avatarFileUrl = URL.createObjectURL(file);
                        }
                    },
                    validate() {
                        const errors = {};
                        const f = this.form;
                        if (!(f.name || '').trim()) errors.name = 'Nama wajib diisi';
                        if (!(f.email || '').trim()) errors.email = 'Email wajib diisi';
                        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f.email.trim())) errors.email = 'Format email tidak valid';
                        return errors;
                    },
                    touch(key) {
                        this.touched[key] = true;
                        this.errors = this.validate();
                    },
                    errorOf(key) {
                        return this.touched[key] ? this.errors[key] : undefined;
                    },
                    handleSubmit(e) {
                        this.errors = this.validate();
                        if (Object.keys(this.errors).length) {
                            e.preventDefault();
                            Object.keys(this.errors).forEach((k) => (this.touched[k] = true));
                        }
                    },
                }" x-init="$watch('open', (isOpen) => { if (isOpen) resetForm(); })"
                @submit="handleSubmit($event)">
                @csrf
                @method('PATCH')

                {{-- Upload Foto Profil --}}
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div
                        class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-full border border-gray-200 bg-brand-400 text-xl font-medium text-white sm:size-20 dark:border-gray-700">
                        <template x-if="previewAvatarUrl">
                            <img :src="previewAvatarUrl" alt="Preview foto profil"
                                x-on:error="if (!avatarFileUrl) form.avatarUrl = ''" class="size-full object-cover" />
                        </template>
                        <template x-if="!previewAvatarUrl">
                            <span x-text="initialLetter"></span>
                        </template>
                    </div>

                    <div class="flex-1">
                        <x-ui.field>
                            <x-ui.field.label for="profile_avatar">Foto Profil (opsional, maks. 2MB)</x-ui.field.label>
                            <x-ui.file-input name="profile" id="profile_avatar" accept="image/jpeg,image/png,image/webp"
                                @change="onAvatarChange($event)" />
                            @error('profile')
                                <p class="{{ $error }}">{{ $message }}</p>
                            @enderror
                        </x-ui.field>
                    </div>
                </div>

                {{-- Personal Details --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.field class="sm:col-span-2">
                        <x-ui.field.label for="profile_name">Nama</x-ui.field.label>
                        <x-ui.input type="text" name="name" id="profile_name" placeholder="Nama lengkap"
                            x-model="form.name" @blur="touch('name')" @input="touch('name')" />
                        <p x-show="errorOf('name')" x-text="errorOf('name')" class="{{ $error }}"></p>
                        @error('name')
                            <p class="{{ $error }}">{{ $message }}</p>
                        @enderror
                    </x-ui.field>

                    <x-ui.field>
                        <x-ui.field.label for="profile_phone">Phone</x-ui.field.label>
                        <x-ui.input type="text" name="phone" id="profile_phone" placeholder="08xxxxxxxxxx"
                            x-model="form.phone" />
                        @error('phone')
                            <p class="{{ $error }}">{{ $message }}</p>
                        @enderror
                    </x-ui.field>

                    <x-ui.field>
                        <x-ui.field.label for="profile_email">Email address</x-ui.field.label>
                        <x-ui.input type="email" name="email" id="profile_email" placeholder="email@contoh.com"
                            x-model="form.email" @blur="touch('email')" @input="touch('email')" />
                        <p x-show="errorOf('email')" x-text="errorOf('email')" class="{{ $error }}"></p>
                        @error('email')
                            <p class="{{ $error }}">{{ $message }}</p>
                        @enderror
                    </x-ui.field>
                </div>

                {{-- Footer Actions --}}
                <div class="flex flex-col-reverse justify-end gap-3 pt-3 sm:flex-row">
                    <x-ui.button type="button" variant="outline" @click="close()">
                        Close
                    </x-ui.button>
                    <x-ui.button type="submit">Save Changes</x-ui.button>
                </div>
            </form>
        </div>
    </x-ui.scroll-area>
</x-ui.dialog.content>
