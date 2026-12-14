@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Edit Aktifitas" :items="[['label' => 'Aktifitas', 'url' => route('dashboard.activity.index')]]" />
        <x-main.pages.activity-page.form :categories="$categories" :activity="$activity" />
    </div>
@endsection
