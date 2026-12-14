@extends('layouts.app')

@section('content')
    <div>

        <x-common.page-breadcrumb pageTitle="Tambah UMKM" :items="[['label' => 'UMKM', 'url' => route('dashboard.umkm.index')]]" />
        <x-main.pages.umkm-page.form :action="route('dashboard.umkm.store')" :categories="$categories" />
    </div>
@endsection

