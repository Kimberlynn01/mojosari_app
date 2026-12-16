@extends('layouts.app')

@section('content')
    <div>

        <x-common.page-breadcrumb pageTitle="Tambah Galeri" :items="[['label' => 'Galeri', 'url' => route('dashboard.gallery.index')]]" />
        <x-main.pages.gallery-page.form :action="route('dashboard.gallery.store')" />
    </div>
@endsection
