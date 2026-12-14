@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Edit UMKM" :items="[['label' => 'UMKM', 'url' => route('dashboard.umkm.index')]]" />
        <x-main.pages.umkm-page.form :categories="$categories" :umkm="$umkm" />
    </div>
@endsection
