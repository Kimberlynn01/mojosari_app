@extends('layouts.app')

@section('content')
    <div>

        <x-common.page-breadcrumb pageTitle="Tambah Fasilitas" :items="[['label' => 'Fasilitas', 'url' => route('dashboard.facility.index')]]" />
        <x-main.pages.facility-page.form :action="route('dashboard.facility.store')" :categories="$categories" />
    </div>
@endsection
