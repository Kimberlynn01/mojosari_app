@extends('landing.section-layout')

@section('title', 'Galeri')
@section('eyebrow', 'Potret dan suasana')
@section('heading', 'Galeri Padukuhan Mojosari')
@section('description', 'Jelajahi foto suasana alam, kehidupan masyarakat, dan kegiatan lokal Mojosari.')

@section('content')
    <style>
        .gallery-cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .gallery-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--surface);
            transition: transform .24s ease, border-color .24s ease, box-shadow .24s ease;
        }

        .gallery-card:hover {
            transform: translateY(-4px);
            border-color: rgb(40 199 132 / 38%);
            box-shadow: 0 18px 35px rgb(0 0 0 / 15%);
        }

        .gallery-card-image {
            display: block;
            height: 205px;
            overflow: hidden;
            background: linear-gradient(135deg, rgb(40 199 132 / 18%), rgb(215 237 100 / 8%)), var(--surface-raised);
        }

        .gallery-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .gallery-card-placeholder {
            display: grid;
            height: 205px;
            place-items: center;
            background: linear-gradient(135deg, rgb(40 199 132 / 18%), rgb(215 237 100 / 8%)), var(--surface-raised);
            color: var(--muted);
            font-size: 12px;
        }

        .gallery-card:hover .gallery-card-image img {
            transform: scale(1.04);
        }

        .gallery-card-body {
            padding: 19px 21px 21px;
        }

        .gallery-card-label {
            display: block;
            margin-bottom: 8px;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .gallery-card h3 {
            margin: 0;
            font-size: 18px;
            letter-spacing: -.025em;
        }

        .gallery-card p {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .gallery-card time {
            display: block;
            margin-top: 11px;
            color: var(--muted);
            font-size: 11px;
        }

        .gallery-count,
        .gallery-demo-note {
            color: var(--muted);
            font-size: 12px;
        }

        .gallery-count {
            margin: 0 0 13px;
        }

        .gallery-demo-note {
            margin: 0 0 18px;
            line-height: 1.7;
        }

        .gallery-empty-state {
            padding: 34px 24px;
            border: 1px dashed var(--line);
            border-radius: 16px;
            background: var(--surface);
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 900px) {
            .gallery-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .gallery-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-section-heading">
        <h2>Album foto</h2>
        <p>Semua foto ditampilkan dalam satu galeri tanpa kategori. Pilih gambar untuk membukanya dalam ukuran penuh.</p>
    </div>

    @if ($galleries->isEmpty())
        <div class="gallery-empty-state">Belum ada foto untuk ditampilkan.</div>
    @else
        <p class="gallery-count">{{ $galleries->count() }} {{ $galleries->first()['is_demo'] ? 'contoh foto' : 'foto' }}</p>
        @if ($galleries->first()['is_demo'])
            <p class="gallery-demo-note">Gambar contoh bersifat ilustratif dan bukan dokumentasi resmi Mojosari.</p>
        @endif
        <div class="gallery-cards">
            @foreach ($galleries as $gallery)
                <article class="gallery-card">
                    @if ($gallery['image_url'])
                        <a class="gallery-card-image" href="{{ $gallery['image_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Buka foto {{ $gallery['title'] }} ukuran penuh">
                            <img src="{{ $gallery['image_url'] }}" alt="{{ $gallery['title'] }}" loading="lazy">
                        </a>
                    @else
                        <div class="gallery-card-placeholder" aria-hidden="true">Foto belum tersedia</div>
                    @endif
                    <div class="gallery-card-body">
                        @if ($gallery['is_demo'])
                            <span class="gallery-card-label">Contoh foto</span>
                        @endif
                        <h3>{{ $gallery['title'] }}</h3>
                        <p>{{ $gallery['description'] ?: 'Keterangan foto belum tersedia.' }}</p>
                        @if ($gallery['event_date'])
                            <time datetime="{{ $gallery['event_date'] }}">{{ \Illuminate\Support\Carbon::parse($gallery['event_date'])->format('d M Y') }}</time>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
