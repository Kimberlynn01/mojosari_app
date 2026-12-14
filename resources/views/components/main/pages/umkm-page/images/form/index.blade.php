@props(['umkm'])

@php $error = 'mt-1 text-xs text-red-500'; @endphp

@if ($errors->any())
    <x-main.pages.umkm-page.alert type="error" title="Validasi gagal" message="Periksa kembali isian berikut:"
        class="mb-5">
        <ul class="list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </x-main.pages.umkm-page.alert>
@endif

<form action="{{ route('dashboard.umkm.images.update', $umkm->id) }}" method="POST" enctype="multipart/form-data"
    class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-gray-800 dark:bg-white/3">
    @csrf
    @method('PATCH')

    <div class="space-y-5">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">UMKM</p>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $umkm->name }}</h3>
        </div>

        <x-ui.field>
            <x-ui.field.label>Gambar saat ini ({{ $umkm->images->count() }})</x-ui.field.label>
            @if ($umkm->images->count())
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($umkm->images as $img)
                        <label
                            class="block cursor-pointer rounded-lg border border-gray-200 p-2 text-center dark:border-gray-700">
                            <img src="{{ asset('storage/' . $img->image) }}" alt=""
                                class="mb-2 h-28 w-full rounded object-cover">
                            <span class="flex items-center justify-center gap-1.5 text-xs font-bold text-red-500">
                                <input type="checkbox" name="deleted_images[]" value="{{ $img->id }}"
                                    class="h-4 w-4 rounded">
                                Hapus
                            </span>
                        </label>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400">Belum ada gambar.</p>
            @endif
        </x-ui.field>

        <x-ui.field>
            <x-ui.field.label for="images">Tambah gambar baru (maks. 20MB per file)</x-ui.field.label>
            <x-ui.file-input name="images[]" id="images" accept="image/*" multiple />
            @error('images')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
            @error('images.*')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>
    </div>

    <div class="mt-6 flex justify-end gap-3">
        <x-ui.button variant="outline" as="a"
            href="{{ route('dashboard.umkm.images.index') }}">Batal</x-ui.button>
        <x-ui.button type="submit">Simpan</x-ui.button>
    </div>
</form>
