@props(['gallery' => null])

@php
    $error = 'mt-1 text-xs text-red-500';
    $isEdit = !is_null($gallery);
    $action = $isEdit ? route('dashboard.gallery.update', $gallery->id) : route('dashboard.gallery.store');
    $placeholder = asset('assets/images/logo/placeholder.jpeg');
    $eventDate = old('event_date', optional($gallery?->event_date)->format('Y-m-d') ?? '');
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

    <div class="space-y-5">
        <x-ui.field>
            <x-ui.field.label for="title">Nama Galeri</x-ui.field.label>
            <x-ui.input type="text" name="title" id="title" placeholder="Gotong Royong"
                value="{{ old('title', $gallery->title ?? '') }}" />
            @error('title')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <x-ui.field>
            <x-ui.field.label for="description">Deskripsi</x-ui.field.label>
            <x-ui.textarea name="description" id="description"
                rows="4">{{ old('description', $gallery->description ?? '') }}</x-ui.textarea>
            @error('description')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <x-ui.field>
            <x-ui.field.label for="event_date">Tanggal Acara / Gambar</x-ui.field.label>
            <div class="relative" x-init="window.flatpickr($el.querySelector('input'), {
                mode: 'single',
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd F Y',
                defaultDate: '{{ $eventDate }}'
            })">
                <x-ui.input type="text" name="event_date" id="event_date" placeholder="Pilih tanggal"
                    value="{{ $eventDate }}" class="pe-10" />
                <span
                    class="pointer-events-none absolute end-3.5 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                    <x-svg.calendar class="size-5" />
                </span>
            </div>
            @error('event_date')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        @if ($isEdit && $gallery->image)
            <x-ui.field>
                <x-ui.field.label>Gambar saat ini</x-ui.field.label>
                <div class="w-48 rounded-lg border border-gray-200 p-2 dark:border-gray-700">
                    <img src="{{ asset('storage/' . $gallery->image) }}"
                        onerror="this.onerror=null;this.src='{{ $placeholder }}';" alt="{{ $gallery->title }}"
                        class="h-28 w-full rounded object-cover">
                </div>
            </x-ui.field>
        @endif

        <x-ui.field>
            <x-ui.field.label
                for="image">{{ $isEdit ? 'Ganti gambar (opsional, maks. 20MB)' : 'Upload gambar (maks. 20MB)' }}</x-ui.field.label>
            <x-ui.file-input name="image" id="image" accept="image/*" />
            @error('image')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>
    </div>

    <div class="mt-6 flex justify-end gap-3">
        <x-ui.button variant="outline" as="a" href="{{ route('dashboard.gallery.index') }}">Batal</x-ui.button>
        <x-ui.button type="submit">Simpan</x-ui.button>
    </div>
</form>
