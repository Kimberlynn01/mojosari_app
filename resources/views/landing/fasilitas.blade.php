@extends('landing.section-layout')

@section('title', 'Fasilitas')
@section('eyebrow', 'Sarana lingkungan')
@section('heading', 'Fasilitas untuk warga Mojosari')
@section('description', 'Temukan fasilitas umum, ruang kegiatan, dan layanan masyarakat di Padukuhan Mojosari. Pilih kategori untuk melihat informasi dan petunjuk lokasinya.')

@section('content')
    <style>
        .facility-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin: 0 0 27px;
        }

        .facility-filter {
            min-height: 39px;
            padding: 0 16px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: var(--surface);
            color: var(--muted);
            font: inherit;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
            transition: border-color .2s ease, background .2s ease, color .2s ease;
        }

        .facility-filter:hover,
        .facility-filter[aria-pressed="true"] {
            border-color: rgb(40 199 132 / 45%);
            background: rgb(40 199 132 / 12%);
            color: var(--green);
        }

        .facility-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .facility-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--surface);
            transition: transform .24s ease, border-color .24s ease, box-shadow .24s ease;
        }

        .facility-card:hover {
            transform: translateY(-4px);
            border-color: rgb(40 199 132 / 38%);
            box-shadow: 0 18px 35px rgb(0 0 0 / 15%);
        }

        .facility-card[hidden] {
            display: none;
        }

        .facility-card-media {
            position: relative;
            display: block;
            width: 100%;
            height: 205px;
            flex: 0 0 205px;
            overflow: hidden;
            background: linear-gradient(135deg, rgb(40 199 132 / 18%), rgb(215 237 100 / 8%)), var(--surface-raised);
        }

        .facility-card-image,
        .facility-card-placeholder {
            display: grid;
            width: 100%;
            height: 100%;
            place-items: center;
        }

        .facility-card-image {
            object-fit: cover;
            transition: transform .35s ease;
        }

        .facility-card-media:hover .facility-card-image,
        .facility-card-media:focus-visible .facility-card-image {
            transform: scale(1.04);
        }

        .facility-card-placeholder {
            align-content: center;
            gap: 9px;
            color: var(--green);
        }

        .facility-card-placeholder svg {
            width: 44px;
            height: 44px;
            opacity: .75;
        }

        .facility-card-placeholder span {
            color: var(--muted);
            font-size: 11px;
        }

        .facility-card-map {
            position: absolute;
            right: 14px;
            bottom: 14px;
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            gap: 7px;
            padding: 0 12px;
            border: 1px solid rgb(255 255 255 / 60%);
            border-radius: 999px;
            background: rgb(255 255 255 / 92%);
            box-shadow: 0 5px 16px rgb(0 0 0 / 18%);
            color: #15583d;
            font-size: 11px;
            font-weight: 700;
            backdrop-filter: blur(8px);
            transition: background .2s ease, transform .2s ease;
        }

        .facility-card-map svg {
            width: 15px;
            height: 15px;
        }

        .facility-card-media:hover .facility-card-map,
        .facility-card-media:focus-visible .facility-card-map {
            transform: translateY(-2px);
            background: #fff;
        }

        .facility-card-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: flex-start;
            padding: 21px;
        }

        .facility-card-category {
            margin-bottom: 9px;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .facility-card h3 {
            margin: 0;
            font-size: 19px;
            letter-spacing: -.025em;
        }

        .facility-card-description,
        .facility-card-address {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .facility-card-address {
            margin-top: 12px;
        }

        .facility-count {
            margin: 0 0 13px;
            color: var(--muted);
            font-size: 12px;
        }

        .facility-empty-state {
            padding: 36px 24px;
            border: 1px dashed var(--line);
            border-radius: 16px;
            background: var(--surface);
            text-align: center;
        }

        .facility-empty-state h3 {
            margin: 0;
            font-size: 18px;
        }

        .facility-empty-state p {
            margin: 8px auto 0;
            max-width: 510px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .facility-empty-state a {
            display: inline-flex;
            margin-top: 17px;
            color: var(--green);
            font-size: 13px;
            font-weight: 700;
        }

        @media (max-width: 900px) {
            .facility-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .facility-grid {
                grid-template-columns: 1fr;
            }

            .facility-card-media {
                height: 190px;
                flex-basis: 190px;
            }
        }
    </style>

    <div class="page-section-heading">
        <h2>Jelajahi fasilitas</h2>
        <p>Pilih kategori untuk menemukan tempat yang kamu butuhkan di sekitar Mojosari.</p>
    </div>

    <div class="facility-filters" role="group" aria-label="Filter kategori fasilitas" data-facility-filters>
        <button class="facility-filter" type="button" data-facility-filter="all" aria-pressed="true">Semua</button>
        @foreach ($categories as $category)
            <button class="facility-filter" type="button" data-facility-filter="{{ $category['key'] }}" aria-pressed="false">{{ $category['name'] }}</button>
        @endforeach
    </div>

    @if ($facilities->isEmpty())
        <div class="facility-empty-state">
            <h3>Informasi fasilitas belum tersedia</h3>
            <p>Daftar fasilitas Mojosari akan ditampilkan setelah datanya ditambahkan oleh pengelola. Sementara itu, kamu dapat menelusuri lokasi sekitar melalui peta.</p>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=fasilitas%20Mojosari%2C%20Hargosari%2C%20Tanjungsari%2C%20Gunungkidul" target="_blank" rel="noopener noreferrer">Cari fasilitas di Google Maps <span aria-hidden="true">↗</span></a>
        </div>
    @else
        <p class="facility-count" aria-live="polite" data-facility-count>
            {{ $facilities->count() }} {{ $facilities->first()['is_demo'] ? 'contoh fasilitas' : 'fasilitas' }}
        </p>
        <div class="facility-grid" data-facility-grid>
            @foreach ($facilities as $facility)
                <article class="facility-card" data-facility-card data-category="{{ $facility['category_key'] }}">
                    <a class="facility-card-media" href="{{ $facility['maps_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $facility['is_demo'] ? 'Cari lokasi contoh di peta: ' : 'Buka peta ' }}{{ $facility['name'] }}">
                        @if ($facility['image_url'])
                            <img class="facility-card-image" src="{{ $facility['image_url'] }}" alt="Foto {{ $facility['name'] }}" loading="lazy">
                        @else
                            <div class="facility-card-placeholder" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 20h18M5 20V9l7-5 7 5v11M9 20v-6h6v6" />
                                </svg>
                                <span>Foto belum tersedia</span>
                            </div>
                        @endif
                        <span class="facility-card-map">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                            {{ $facility['is_demo'] ? 'Cari di Maps' : 'Lihat peta' }} <span aria-hidden="true">↗</span>
                        </span>
                    </a>
                    <div class="facility-card-body">
                        <span class="facility-card-category">
                            @if ($facility['is_demo']) Contoh · @endif{{ $facility['category'] ?: 'Fasilitas umum' }}
                        </span>
                        <h3>{{ $facility['name'] }}</h3>
                        <p class="facility-card-description">{{ $facility['description'] ?: 'Deskripsi fasilitas belum tersedia.' }}</p>
                        @if ($facility['address'])
                            <p class="facility-card-address">{{ $facility['address'] }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <p class="facility-empty-state" data-facility-no-results hidden>Tidak ada fasilitas pada kategori ini.</p>

        <script>
            const facilityFilters = document.querySelectorAll("[data-facility-filter]");
            const facilityCards = Array.from(document.querySelectorAll("[data-facility-card]"));
            const facilityCount = document.querySelector("[data-facility-count]");
            const facilityNoResults = document.querySelector("[data-facility-no-results]");

            facilityFilters.forEach((filter) => {
                filter.addEventListener("click", () => {
                    const category = filter.dataset.facilityFilter;
                    let visibleCount = 0;

                    facilityFilters.forEach((button) => {
                        button.setAttribute("aria-pressed", String(button === filter));
                    });

                    facilityCards.forEach((card) => {
                        const matches = category === "all" || card.dataset.category === category;
                        card.hidden = !matches;
                        if (matches) {
                            visibleCount += 1;
                        }
                    });

                    facilityCount.textContent = `${visibleCount} fasilitas`;
                    facilityNoResults.hidden = visibleCount > 0;
                });
            });
        </script>
    @endif
@endsection