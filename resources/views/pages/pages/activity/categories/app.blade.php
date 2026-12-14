@extends('layouts.app')

@section('content')
    <div>
        <x-common.page-breadcrumb pageTitle="Kategori Aktifitas" :items="[['label' => 'Aktifitas', 'url' => route('dashboard.activity.index')]]" />
        <x-main.pages.activity-page.categories />
    </div>
@endsection

@push('styles')
    <style>
        #table-data_wrapper {
            position: relative;
        }

        #table-data_wrapper .dataTables_processing {
            position: absolute;
            top: 4rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            padding: .4rem 1rem;
            border-radius: .5rem;
            background: rgba(70, 95, 255, .15);
            font-size: .875rem;
        }

        #table-data td.dataTables_empty {
            padding: 3rem 1rem;
            text-align: center;
            color: #6b7280;
            font-size: .875rem;
        }

        #table-data td.dataTables_empty {
            padding: 0;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
        const BASE_URL = "{{ url('/') }}/";
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
    <script src="{{ asset('pages/activities/categories.js') }}"></script>
@endpush
