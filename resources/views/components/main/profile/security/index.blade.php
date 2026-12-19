<x-ui.card
    {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-700 dark:bg-white/3']) }}>
    <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">Security</h4>

    <div class="mt-1">
        <x-main.profile.security.security-item title="Change Password"
            description="Perbarui kata sandi akun Anda secara berkala agar tetap aman." has-divider>
            <x-slot:action>
                <x-ui.dialog>
                    <x-ui.button type="button" variant="outline" class="gap-2" @click="show()">
                        <x-svg.pencil class="size-5" />
                        <span>Change Password</span>
                    </x-ui.button>

                    <x-main.profile.security.change-password-modal />
                </x-ui.dialog>
            </x-slot:action>
        </x-main.profile.security.security-item>

        <x-main.profile.security.security-item title="Two-factor authentication (2FA)"
            description="Tambahan lapisan keamanan untuk akun Anda.">
            <x-slot:action>
                <span
                    class="rounded-full border border-gray-200 px-3 py-1 text-xs font-medium text-gray-500 dark:border-gray-700 dark:text-gray-400">
                    Segera hadir
                </span>
            </x-slot:action>
        </x-main.profile.security.security-item>
    </div>
</x-ui.card>
