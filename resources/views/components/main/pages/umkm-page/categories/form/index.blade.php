@php
    $isEdit = isset($category);
    $error = 'mt-1 text-xs text-red-500';
@endphp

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

<form
    action="{{ $isEdit ? route('dashboard.umkm.categories.update', $category->id) : route('dashboard.umkm.categories.store') }}"
    method="POST" class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-gray-800 dark:bg-white/3">
    @csrf
    @if ($isEdit)
        @method('PATCH')
    @endif

    <div class="space-y-4">
        <x-ui.field>
            <x-ui.field.label for="name">Nama Kategori</x-ui.field.label>
            <x-ui.input type="text" name="name" id="name" autocomplete="off"
                value="{{ old('name', $category->name ?? '') }}" />
            @error('name')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <x-ui.field>
            <x-ui.field.label for="description">Deskripsi</x-ui.field.label>
            <x-ui.textarea name="description" id="description"
                rows="4">{{ old('description', $category->description ?? '') }}</x-ui.textarea>
            @error('description')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>
    </div>

    <div class="mt-6 flex justify-end gap-3">
        <x-ui.button variant="outline" as="a"
            href="{{ route('dashboard.umkm.categories.index') }}">Batal</x-ui.button>
        <x-ui.button type="submit">Simpan</x-ui.button>
    </div>
</form>
