@extends('landing.section-layout')

@section('title', 'Profil')
@section('eyebrow', 'Tata kelola')
@section('heading', 'Struktur kepemimpinan Mojosari')
@section('description', 'Kenali susunan peran kepemimpinan di lingkungan Padukuhan Mojosari. Informasi nama pengurus akan diperbarui setelah data resmi tersedia.')

@section('content')
    @php
        $rtLeaders = [
            ['number' => 1, 'image' => 'user-01.jpg'],
            ['number' => 2, 'image' => 'user-02.jpg'],
            ['number' => 3, 'image' => 'user-03.jpg'],
            ['number' => 4, 'image' => 'user-04.jpg'],
            ['number' => 5, 'image' => 'user-05.jpg'],
            ['number' => 6, 'image' => 'user-06.jpg'],
            ['number' => 7, 'image' => 'user-17.jpg'],
            ['number' => 8, 'image' => 'user-18.jpg'],
            ['number' => 9, 'image' => 'user-20.jpg'],
        ];
    @endphp

    <style>
        .leadership-tree {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0;
        }

        .leadership-card {
            display: flex;
            width: 100%;
            min-height: 0;
            flex-direction: column;
            align-items: center;
            padding: 22px;
            text-align: center;
        }

        .leadership-card--primary {
            width: min(360px, 100%);
        }

        .leadership-card--rw {
            width: min(360px, 100%);
        }

        .leadership-photo {
            width: 88px;
            height: 88px;
            margin-bottom: 15px;
            border: 3px solid rgb(40 199 132 / 32%);
            border-radius: 50%;
            object-fit: cover;
        }

        .leadership-card .info-card-label {
            margin-bottom: 8px;
        }

        .leadership-card h3 {
            margin: 0;
            font-size: 19px;
            font-weight: 620;
            letter-spacing: -.02em;
        }

        .leadership-card p {
            margin: 8px 0 0;
        }

        .leadership-connector {
            width: 1px;
            height: 24px;
            background: rgb(40 199 132 / 38%);
        }

        .leadership-group {
            width: 100%;
            margin-top: 30px;
        }

        .leadership-group-heading {
            margin: 0 0 16px;
            text-align: center;
        }

        .leadership-group-heading h2 {
            margin: 0;
            font-size: 22px;
            letter-spacing: -.03em;
        }

        .leadership-group-heading p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .leadership-rt-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        @media (max-width: 760px) {
            .leadership-rt-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .leadership-rt-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-section-heading">
        <h2>Susunan kepemimpinan</h2>
        <p>Bagan kepemimpinan Padukuhan Mojosari, RW 3, dan RT 1 sampai RT 9.</p>
    </div>

    <div class="leadership-tree" aria-label="Bagan struktur kepemimpinan Padukuhan Mojosari">
        <article class="info-card leadership-card leadership-card--primary">
            <img class="leadership-photo" src="{{ asset('assets/images/user/user-01.jpg') }}" alt="Foto ilustrasi Dukuh, bukan foto pengurus resmi" loading="lazy">
            <span class="info-card-label">Tingkat padukuhan</span>
            <h3>Dukuh</h3>
            <p>Nama pengurus belum tersedia.</p>
        </article>

        <span class="leadership-connector" aria-hidden="true"></span>

        <article class="info-card leadership-card leadership-card--rw">
            <img class="leadership-photo" src="{{ asset('assets/images/user/user-21.jpg') }}" alt="Foto ilustrasi Ketua RW 3, bukan foto pengurus resmi" loading="lazy">
            <span class="info-card-label">Tingkat wilayah</span>
            <h3>Ketua RW 3</h3>
            <p>Nama pengurus belum tersedia.</p>
        </article>

        <span class="leadership-connector" aria-hidden="true"></span>

        <section class="leadership-group" aria-labelledby="rt-leadership-heading">
            <div class="leadership-group-heading">
                <h2 id="rt-leadership-heading">Pengurus tingkat RT</h2>
                <p>Sembilan lingkungan di bawah RW 3</p>
            </div>
            <div class="leadership-rt-grid">
                @foreach ($rtLeaders as $rt)
                    <article class="info-card leadership-card">
                        <img class="leadership-photo" src="{{ asset('assets/images/user/' . $rt['image']) }}" alt="Foto ilustrasi Ketua RT {{ $rt['number'] }}, bukan foto pengurus resmi" loading="lazy">
                        <span class="info-card-label">Lingkungan RW 3</span>
                        <h3>Ketua RT {{ $rt['number'] }}</h3>
                        <p>Nama pengurus belum tersedia.</p>
                    </article>
                @endforeach
            </div>
        </section>
    </div>

    <p class="page-note">Gambar pada semua kartu merupakan ilustrasi, bukan foto pengurus Mojosari. Nama pengurus dapat diperbarui setelah data resmi tersedia.</p>
@endsection
