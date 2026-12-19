@props(['title' => 'Struktural', 'description' => 'Halaman untuk mengelola data struktural'])
@use('App\Support\Ui\ButtonVariants')

@php
    $headClass = 'h-11 px-4 py-3 text-start text-sm font-normal text-gray-500 dark:text-gray-400';
@endphp

<x-ui.card
    {{ $attributes->merge(['class' => 'w-full max-w-full min-w-0 gap-0 overflow-hidden rounded-2xl border border-gray-200 bg-white p-0 sm:p-0 dark:border-gray-800 dark:bg-white/3']) }}>
    <div class="flex flex-col gap-4 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div>
            <x-ui.card.title class="text-lg font-semibold text-gray-800 dark:text-white/90">Data
                Struktural</x-ui.card.title>
        </div>

        <div class="flex w-full items-center gap-3 sm:w-auto">
            <x-ui.input-group class="h-10 flex-1 sm:w-75 sm:flex-initial">
                <x-ui.input-group.addon align="inline-start">
                    <x-svg.search class="size-5 text-gray-400" />
                </x-ui.input-group.addon>
                <x-ui.input-group.input id="search-input" type="text" placeholder="Cari nama atau jabatan..."
                    autocomplete="off" />
            </x-ui.input-group>

            <a href="{{ route('dashboard.structural.create') }}"
                class="inline-flex h-10 shrink-0 items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">
                + Tambah Struktural
            </a>
        </div>
    </div>

    <div id="alert-area" class="space-y-3 px-5 sm:px-6">
        @if (session('success'))
            <x-main.pages.alert type="success" title="Berhasil" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-main.pages.alert type="error" title="Gagal" :message="session('error')" />
        @endif
    </div>

    <x-ui.card.content class="p-0">
        <x-ui.scroll-area class="w-full" viewport-class="overflow-x-auto">
            <table id="table-data" class="min-w-full">
                <thead class="border-y border-gray-100 dark:border-gray-800">
                    <tr>
                        <th
                            class="h-11 min-w-16 py-3 ps-5 text-start text-sm font-normal text-gray-500 sm:ps-6 dark:text-gray-400">
                            No</th>
                        <th class="{{ $headClass }} min-w-44">Nama</th>
                        <th class="{{ $headClass }} min-w-36">Foto</th>
                        <th class="{{ $headClass }} min-w-40">Jabatan</th>
                        <th class="{{ $headClass }} min-w-32">Maps</th>
                        <th
                            class="h-11 min-w-36 py-3 pe-5 text-end text-sm font-normal text-gray-500 sm:pe-6 dark:text-gray-400">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                </tbody>
            </table>
        </x-ui.scroll-area>
    </x-ui.card.content>

    <div id="pagination" data-link="{{ ButtonVariants::classes('outline', 'icon') }}"
        data-active="{{ ButtonVariants::classes('default', 'icon') }}"
        data-disabled="{{ ButtonVariants::classes('outline', 'icon', 'pointer-events-none cursor-not-allowed opacity-50') }}"
        class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <span id="page-info" class="text-sm text-gray-500 dark:text-gray-400"></span>
        <nav id="page-nav" class="flex items-center gap-1.5" aria-label="Pagination"></nav>
    </div>
</x-ui.card>

<template id="tpl-actions">
    <div class="inline-flex items-center justify-end gap-2">
        <a href="__URL__"
            class="inline-flex items-center rounded-lg px-3 py-1.5 text-xs font-medium text-white transition">
            <x-svg.gear class="size-6 text-gray-800 dark:text-white/90" />
        </a>
        <button type="button" data-id="__ID__"
            class="btn-delete inline-flex items-center rounded-lg px-3 py-1.5 text-xs font-medium text-white transition hover:bg-red-700">
            <x-svg.trash-bin class="size-6 text-gray-800 dark:text-white/90" />
        </button>
    </div>
</template>

<template id="tpl-empty">
    <div class="flex flex-col items-center justify-center px-6 py-12">
        <div class="mb-3 flex size-12 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
            <x-svg.box class="size-6 text-gray-800 dark:text-white/90" />
        </div>
        <h4 class="empty-title text-base font-semibold text-gray-800 dark:text-white/90"></h4>
        <p class="empty-desc mt-1 text-sm text-gray-500 dark:text-gray-400"></p>
    </div>
</template>

<template id="tpl-alert-success">
    <x-main.pages.alert type="success" title="" message="" />
</template>
<template id="tpl-alert-error">
    <x-main.pages.alert type="error" title="" message="" />
</template>
<template id="tpl-alert-confirm">
    <x-main.pages.alert type="warning" title="" message="">
        <div class="flex flex-wrap items-center gap-2">
            <button type="button"
                class="alert-cancel rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Batal</button>
            <button type="button"
                class="alert-confirm rounded-lg bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700 disabled:opacity-60">Ya,
                Hapus</button>
        </div>
    </x-main.pages.alert>
</template>
