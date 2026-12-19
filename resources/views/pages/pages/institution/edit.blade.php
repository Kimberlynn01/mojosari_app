@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Edit Strutural" :items="[['label' => 'Strutural', 'url' => route('dashboard.structural.index')]]" />
        <x-main.pages.institution-page.form :institution="$institution" />
    </div>
@endsection
