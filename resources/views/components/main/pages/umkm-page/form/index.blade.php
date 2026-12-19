@php
    $isEdit = isset($umkm);
    $error = 'mt-1 text-xs text-red-500';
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

<form action="{{ $isEdit ? route('dashboard.umkm.update', $umkm->id) : route('dashboard.umkm.store') }}" method="POST"
    enctype="multipart/form-data"
    class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-gray-800 dark:bg-white/3">
    @csrf
    @if ($isEdit)
        @method('PATCH')
    @endif

    <div class="space-y-4">
        <x-ui.field>
            <x-ui.field.label>Kategori</x-ui.field.label>
            <input type="hidden" name="umkm_category_id" id="umkm_category_id"
                value="{{ old('umkm_category_id', $umkm->umkm_category_id ?? '') }}">
            <x-ui.select :value="(string) old('umkm_category_id', $umkm->umkm_category_id ?? '')">
                <x-ui.select.trigger>
                    <x-ui.select.value placeholder="-- Pilih Kategori --" />
                </x-ui.select.trigger>
                <x-ui.select.content>
                    @foreach ($categories as $category)
                        <x-ui.select.item value="{{ $category->id }}">{{ $category->name }}</x-ui.select.item>
                    @endforeach
                </x-ui.select.content>
            </x-ui.select>
            @error('umkm_category_id')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <x-ui.field>
            <x-ui.field.label for="name">Nama UMKM</x-ui.field.label>
            <x-ui.input type="text" name="name" id="name" value="{{ old('name', $umkm->name ?? '') }}" />
            @error('name')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.field>
                <x-ui.field.label for="seller_name">Nama Penjual</x-ui.field.label>
                <x-ui.input type="text" name="seller_name" id="seller_name"
                    value="{{ old('seller_name', $umkm->seller_name ?? '') }}" />
                @error('seller_name')
                    <p class="{{ $error }}">{{ $message }}</p>
                @enderror
            </x-ui.field>

            <x-ui.field>
                <x-ui.field.label for="phone">No. Telepon</x-ui.field.label>
                <x-ui.input type="tel" name="phone" id="phone" inputmode="numeric"
                    value="{{ old('phone', $umkm->phone ?? '') }}" />
                @error('phone')
                    <p class="{{ $error }}">{{ $message }}</p>
                @enderror
            </x-ui.field>
        </div>

        <x-ui.field>
            <x-ui.field.label for="description">Deskripsi</x-ui.field.label>
            <x-ui.textarea name="description" id="description"
                rows="4">{{ old('description', $umkm->description ?? '') }}</x-ui.textarea>
            @error('description')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <x-ui.field>
            <x-ui.field.label for="address">Alamat</x-ui.field.label>
            <x-ui.textarea name="address" id="address"
                rows="2">{{ old('address', $umkm->address ?? '') }}</x-ui.textarea>
            @error('address')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </x-ui.field>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.field>
                <x-ui.field.label for="maps_url">URL Google Maps</x-ui.field.label>
                <x-ui.input type="url" name="maps_url" id="maps_url" placeholder="https://maps.google.com/..."
                    value="{{ old('maps_url', $umkm->maps_url ?? '') }}" />
                @error('maps_url')
                    <p class="{{ $error }}">{{ $message }}</p>
                @enderror
            </x-ui.field>

            <x-ui.field>
                <x-ui.field.label for="instagram_url">URL Instagram</x-ui.field.label>
                <x-ui.input type="url" name="instagram_url" id="instagram_url"
                    placeholder="https://instagram.com/..."
                    value="{{ old('instagram_url', $umkm->instagram_url ?? '') }}" />
                @error('instagram_url')
                    <p class="{{ $error }}">{{ $message }}</p>
                @enderror
            </x-ui.field>
        </div>

        <x-ui.field>
            <x-ui.field.label for="images">Gambar (maks. 20MB per file)</x-ui.field.label>
            <x-ui.file-input name="images[]" id="images" accept="image/jpeg,image/png,image/jpg" multiple />
            @error('images')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
            @error('images.*')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror

            @if ($isEdit && $umkm->images->count())
                @php $placeholder = asset('assets/images/logo/placeholder.jpeg'); @endphp
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($umkm->images as $img)
                        <div class="rounded border border-gray-200 p-2 text-center dark:border-gray-700">
                            <img src="{{ $img->image ? asset('storage/' . $img->image) : $placeholder }}"
                                onerror="this.onerror=null;this.src='{{ $placeholder }}';"
                                class="mb-2 h-24 w-full rounded object-cover" alt="">
                            <label
                                class="flex cursor-pointer items-center justify-center gap-1.5 text-xs font-bold text-red-500">
                                <input type="checkbox" name="deleted_images[]" value="{{ $img->id }}"
                                    class="h-4 w-4 rounded">
                                Hapus
                            </label>
                        </div>
                    @endforeach
                </div>
            @endif

            <div id="preview-images" class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
        </x-ui.field>
    </div>

    <div class="mt-6 flex justify-end gap-3">
        <x-ui.button variant="outline" as="a" href="{{ route('dashboard.umkm.index') }}">Batal</x-ui.button>
        <x-ui.button type="submit">Simpan</x-ui.button>
    </div>
</form>

<script>
    document.addEventListener('click', (e) => {
        const item = e.target.closest('[data-slot="select-item"]');
        if (item) document.getElementById('umkm_category_id').value = item.dataset.value;
    });

    document.addEventListener('alpine:initialized', () => {
        const initial = document.getElementById('umkm_category_id').value;
        if (!initial) return;

        setTimeout(() => {
            const item = document.querySelector(
                `[data-slot="select-item"][data-value="${CSS.escape(initial)}"]`
            );
            item?.click();
        }, 50);
    });
</script>
