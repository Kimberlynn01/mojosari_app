@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Kelola Gambar" :items="[
            ['label' => 'UMKM', 'url' => route('dashboard.umkm.index')],
            ['label' => 'Gambar', 'url' => route('dashboard.umkm.images.index')],
        ]" />
        <x-main.pages.umkm-page.images.form :umkm="$umkm" />
    </div>
@endsection
