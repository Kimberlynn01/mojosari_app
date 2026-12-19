@props(['title' => 'Danger Zone'])

<x-ui.card
    {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-700 dark:bg-white/3']) }}>
    <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">
        {{ $title }}
    </h4>

    <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h5 class="text-sm font-medium text-gray-800 dark:text-white/90">Hapus Akun</h5>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Setelah akun dihapus, seluruh akses akun Anda akan hilang permanen.
            </p>
        </div>

        <x-ui.dialog>
            <x-ui.button type="button" variant="outline"
                class="border-red-300 text-red-600 hover:bg-red-50 dark:border-red-800 dark:text-red-400 dark:hover:bg-red-950/30"
                @click="show()">
                Hapus Akun
            </x-ui.button>

            <x-ui.dialog.content class="max-w-md">
                <form action="{{ route('dashboard.profile.destroy') }}" method="POST" class="space-y-5">
                    @csrf
                    @method('DELETE')

                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">Konfirmasi Hapus Akun</h4>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun secara permanen.
                        </p>
                    </div>

                    <x-ui.field>
                        <x-ui.field.label for="delete_current_password">Kata Sandi</x-ui.field.label>
                        <x-ui.input type="password" name="current_password" id="delete_current_password" required />
                    </x-ui.field>

                    <div class="flex justify-end gap-3 pt-2">
                        <x-ui.button type="button" variant="outline" @click="hide()">Batal</x-ui.button>
                        <button type="submit"
                            class="inline-flex h-10 items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                            Ya, Hapus Akun
                        </button>
                    </div>
                </form>
            </x-ui.dialog.content>
        </x-ui.dialog>
    </div>
</x-ui.card>
