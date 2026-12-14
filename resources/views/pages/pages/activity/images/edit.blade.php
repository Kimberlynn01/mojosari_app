@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Kelola Gambar" :items="[
            ['label' => 'Aktifitas', 'url' => route('dashboard.activity.index')],
            ['label' => 'Gambar', 'url' => route('dashboard.activity.images.index')],
        ]" />
        <x-main.pages.activity-page.images.form :activity="$activity" />
    </div>
@endsection
