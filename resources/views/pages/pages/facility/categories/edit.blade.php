@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Tambah Kategori" :items="[
            ['label' => 'Fasilitas', 'url' => route('dashboard.facility.index')],
            ['label' => 'Kategori', 'url' => route('dashboard.facility.categories.index')],
        ]" />
        <x-main.pages.facility-page.categories.form :category="$category" />
    </div>
@endsection
