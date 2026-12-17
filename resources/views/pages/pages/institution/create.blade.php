@extends('layouts.app')

@section('content')
    <div>

        <x-common.page-breadcrumb pageTitle="Tambah Struktural" :items="[['label' => 'Struktural', 'url' => route('dashboard.structural.index')]]" />
        <x-main.pages.institution-page.form :action="route('dashboard.structural.store')" />
    </div>
@endsection
