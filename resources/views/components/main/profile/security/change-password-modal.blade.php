<x-ui.dialog.content class="max-w-[calc(100%-2rem)] rounded-3xl p-6 sm:max-w-146 sm:p-10">
    <x-ui.dialog.header class="gap-2 pe-14 text-start">
        <x-ui.dialog.title class="text-xl font-semibold text-gray-800 sm:text-2xl dark:text-white/90">
            Change Password
        </x-ui.dialog.title>
        <x-ui.dialog.description class="text-sm text-gray-500 dark:text-gray-400">
            Gunakan kata sandi yang kuat untuk melindungi akun Anda.
        </x-ui.dialog.description>
    </x-ui.dialog.header>

    <form action="{{ route('dashboard.profile.password') }}" method="POST" class="space-y-5" novalidate
        x-data="{
            form: { currentPassword: '', newPassword: '', confirmPassword: '' },
            errors: {},
            touched: {},
            validate() {
                const errors = {};
                const currentPassword = this.form.currentPassword;
                const newPassword = this.form.newPassword;
                const confirmPassword = this.form.confirmPassword;
        
                if (!currentPassword) errors.currentPassword = 'Kata sandi saat ini wajib diisi';
                if (newPassword.length < 8) errors.newPassword = 'Kata sandi minimal 8 karakter';
                else if (currentPassword && currentPassword === newPassword) errors.newPassword = 'Kata sandi baru harus berbeda dari kata sandi saat ini';
                if (!confirmPassword) errors.confirmPassword = 'Konfirmasi kata sandi wajib diisi';
                else if (newPassword !== confirmPassword) errors.confirmPassword = 'Konfirmasi kata sandi tidak cocok';
        
                return errors;
            },
            touch(key) {
                this.touched[key] = true;
                this.errors = this.validate();
            },
            revalidate(key) {
                if (this.touched[key]) {
                    this.errors = this.validate();
                }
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
        }"
        x-effect="if (open) { form = { currentPassword: '', newPassword: '', confirmPassword: '' }; errors = {}; touched = {}; }"
        @submit="handleSubmit($event)">
        @csrf
        @method('PATCH')

        <x-ui.field class="gap-1.5" x-bind:data-invalid="Boolean(errorOf('currentPassword'))">
            <x-ui.field.label for="current_password">Current Password</x-ui.field.label>
            <x-ui.input type="password" name="current_password" id="current_password" autocomplete="current-password"
                x-model="form.currentPassword" placeholder="Masukkan kata sandi saat ini"
                x-bind:aria-invalid="errorOf('currentPassword') ? 'true' : null" @blur="touch('currentPassword')"
                @input="revalidate('currentPassword')" />
            <p class="text-sm font-normal text-red-500 dark:text-red-400" x-show="errorOf('currentPassword')"
                style="display: none;" x-text="errorOf('currentPassword')"></p>
            @error('current_password')
                <p class="text-sm font-normal text-red-500 dark:text-red-400">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <x-ui.field class="gap-1.5" x-bind:data-invalid="Boolean(errorOf('newPassword'))">
            <x-ui.field.label for="new_password">New Password</x-ui.field.label>
            <x-ui.input type="password" name="password" id="new_password" autocomplete="new-password"
                x-model="form.newPassword" placeholder="Masukkan kata sandi baru"
                x-bind:aria-invalid="errorOf('newPassword') ? 'true' : null" @blur="touch('newPassword')"
                @input="revalidate('newPassword')" />
            <p class="text-sm font-normal text-red-500 dark:text-red-400" x-show="errorOf('newPassword')"
                style="display: none;" x-text="errorOf('newPassword')"></p>
            @error('password')
                <p class="text-sm font-normal text-red-500 dark:text-red-400">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <x-ui.field class="gap-1.5" x-bind:data-invalid="Boolean(errorOf('confirmPassword'))">
            <x-ui.field.label for="password_confirmation">Confirm Password</x-ui.field.label>
            <x-ui.input type="password" name="password_confirmation" id="password_confirmation"
                autocomplete="new-password" x-model="form.confirmPassword" placeholder="Konfirmasi kata sandi baru"
                x-bind:aria-invalid="errorOf('confirmPassword') ? 'true' : null" @blur="touch('confirmPassword')"
                @input="revalidate('confirmPassword')" />
            <p class="text-sm font-normal text-red-500 dark:text-red-400" x-show="errorOf('confirmPassword')"
                style="display: none;" x-text="errorOf('confirmPassword')"></p>
        </x-ui.field>

        <x-ui.dialog.footer class="mx-0 mb-0 gap-3 p-0 pt-2 sm:justify-end">
            <x-ui.dialog.close as-child>
                <x-ui.button variant="outline" type="button">Close</x-ui.button>
            </x-ui.dialog.close>
            <x-ui.button type="submit">Save Changes</x-ui.button>
        </x-ui.dialog.footer>
    </form>
</x-ui.dialog.content>
