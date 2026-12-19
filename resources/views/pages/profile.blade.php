@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Profile" />
        <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/3">
            <h3 class="mb-5 text-lg font-semibold text-gray-800 lg:mb-7 dark:text-white/90">Profile</h3>

            <div class="mb-5 space-y-3">
                @if (session('success'))
                    <x-main.pages.alert type="success" title="Berhasil" :message="session('success')" />
                @endif
                @if (session('error'))
                    <x-main.pages.alert type="error" title="Gagal" :message="session('error')" />
                @endif
                @if ($errors->any())
                    <x-main.pages.alert type="error" title="Validasi gagal" message="Periksa kembali isian berikut:">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </x-main.pages.alert>
                @endif
            </div>

            <div class="space-y-6">
                <x-main.profile.personal-information :user="$user" />
                <x-main.profile.security />
                <x-main.profile.danger />
            </div>
        </div>
    </div>
@endsection
