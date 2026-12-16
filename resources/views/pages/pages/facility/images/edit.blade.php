@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Kelola Gambar" :items="[
            ['label' => 'Fasilitas', 'url' => route('dashboard.facility.index')],
            ['label' => 'Gambar', 'url' => route('dashboard.facility.images.index')],
        ]" />
        <x-main.pages.facility-page.images.form :facility="$facility" />
    </div>
@endsection
