@props(['institution' => null])

@php
    $isEdit = !is_null($institution);
    $error = 'mt-1 text-xs text-red-500';
    $action = $isEdit ? route('dashboard.structural.update', $institution->id) : route('dashboard.structural.store');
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

<form action="{{ $action }}" method="POST" enctype="multipart/form-data"
    class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-gray-800 dark:bg-white/3">
    @csrf
    @if ($isEdit)
        @method('PATCH')
    @endif

    <div class="space-y-4">
        <x-ui.field>
            <x-ui.field.label for="name">Nama</x-ui.field.label>
            <x-ui.input type="text" name="name" id="name" placeholder="Nama pejabat / pengurus"
                value="{{ old('name', $institution->name ?? '') }}" />
            @error('name')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <x-ui.field>
            <x-ui.field.label for="position">Jabatan</x-ui.field.label>
            <x-ui.input type="text" name="position" id="position" placeholder="Dukuh / RT / RW"
                value="{{ old('position', $institution->position ?? '') }}" />
            @error('position')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <x-ui.field>
            <x-ui.field.label for="maps_url">URL Google Maps (opsional)</x-ui.field.label>
            <x-ui.input type="url" name="maps_url" id="maps_url" placeholder="https://maps.google.com/..."
                value="{{ old('maps_url', $institution->maps_url ?? '') }}" />
            @error('maps_url')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        @if ($isEdit && $institution->photo)
            <x-ui.field>
                <x-ui.field.label>Foto saat ini</x-ui.field.label>
                <div class="w-40 rounded-lg border border-gray-200 p-2 dark:border-gray-700">
                    <img src="{{ asset('storage/' . $institution->photo) }}"
                        onerror="this.onerror=null;this.src='{{ $placeholder }}';" alt="{{ $institution->name }}"
                        class="h-28 w-full rounded object-cover">
                </div>
            </x-ui.field>
        @endif

        <x-ui.field>
            <x-ui.field.label
                for="photo">{{ $isEdit ? 'Ganti foto (opsional, maks. 20MB)' : 'Upload foto (maks. 20MB)' }}</x-ui.field.label>
            <x-ui.file-input name="photo" id="photo" accept="image/jpeg,image/png,image/jpg" />
            @error('photo')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>
    </div>

    <div class="mt-6 flex justify-end gap-3">
        <x-ui.button variant="outline" as="a"
            href="{{ route('dashboard.structural.index') }}">Batal</x-ui.button>
        <x-ui.button type="submit">Simpan</x-ui.button>
    </div>
</form>
