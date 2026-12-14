@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Tambah Kategori" :items="[
            ['label' => 'UMKM', 'url' => route('dashboard.umkm.index')],
            ['label' => 'Kategori', 'url' => route('dashboard.umkm.categories.index')],
        ]" />
        <x-main.pages.umkm-page.categories.form />
    </div>
@endsection
