@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Edit Fasilitas" :items="[['label' => 'Fasilitas', 'url' => route('dashboard.facility.index')]]" />
        <x-main.pages.facility-page.form :categories="$categories" :facility="$facility" />
    </div>
@endsection
