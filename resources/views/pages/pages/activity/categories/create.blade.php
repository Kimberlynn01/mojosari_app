@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Tambah Kategori" :items="[
            ['label' => 'Aktifitas', 'url' => route('dashboard.activity.index')],
            ['label' => 'Kategori', 'url' => route('dashboard.activity.categories.index')],
        ]" />
        <x-main.pages.activity-page.categories.form />
    </div>
@endsection
