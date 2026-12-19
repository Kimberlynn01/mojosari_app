@props(['activity'])

@php
    $error = 'mt-1 text-xs text-red-500';
    $placeholder = asset('assets/images/logo/placeholder.jpeg');
@endphp

@if ($errors->any())
    <x-main.pages.alert type="error" title="Validasi gagal" message="Periksa kembali isian berikut:" class="mb-5">
        <ul class="list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </x-main.pages.alert>
@endif

<form action="{{ route('dashboard.activity.images.update', $activity->id) }}" method="POST" enctype="multipart/form-data"
    class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-gray-800 dark:bg-white/3">
    @csrf
    @method('PATCH')

    <div class="space-y-5">
        <div>

            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $activity->name }}</h3>
        </div>

        <x-ui.field>
            <x-ui.field.label>Gambar saat ini ({{ $activity->images->count() }})</x-ui.field.label>
            @if ($activity->images->count())
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($activity->images as $img)
                        <label
                            class="block cursor-pointer rounded-lg border border-gray-200 p-2 text-center dark:border-gray-700">
                            <img src="{{ $img->image ? asset('storage/' . $img->image) : $placeholder }}"
                                onerror="this.onerror=null;this.src='{{ $placeholder }}';" alt="{{ $activity->name }}"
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
            href="{{ route('dashboard.activity.images.index') }}">Batal</x-ui.button>
        <x-ui.button type="submit">Simpan</x-ui.button>
    </div>
</form>
