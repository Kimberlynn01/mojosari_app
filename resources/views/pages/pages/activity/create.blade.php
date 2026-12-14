@extends('layouts.app')

@section('content')
    <div>

        <x-common.page-breadcrumb pageTitle="Tambah Aktifitas" :items="[['label' => 'Aktifitas', 'url' => route('dashboard.activity.index')]]" />
        <x-main.pages.activity-page.form :action="route('dashboard.activity.store')" :categories="$categories" />
    </div>
@endsection
