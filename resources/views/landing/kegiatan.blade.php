@extends('landing.section-layout')

@section('title', 'Kegiatan')
@section('eyebrow', 'Kebersamaan warga')
@section('heading', 'Kegiatan masyarakat Mojosari')
@section('description', 'Lihat ragam kegiatan, kebersamaan, dan cerita dari lingkungan Mojosari. Pilih kategori untuk menjelajahi kegiatan yang diminati.')

@section('content')
    <style>
        .activity-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin: 0 0 27px;
        }

        .activity-filter {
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

        .activity-filter:hover,
        .activity-filter[aria-pressed="true"] {
            border-color: rgb(40 199 132 / 45%);
            background: rgb(40 199 132 / 12%);
            color: var(--green);
        }

        .activity-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .activity-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--surface);
            transition: transform .24s ease, border-color .24s ease, box-shadow .24s ease;
        }

        .activity-card:hover {
            transform: translateY(-4px);
            border-color: rgb(40 199 132 / 38%);
            box-shadow: 0 18px 35px rgb(0 0 0 / 15%);
        }

        .activity-card[hidden] {
            display: none;
        }

        .activity-card-media {
            position: relative;
            display: grid;
            width: 100%;
            height: 205px;
            flex: 0 0 205px;
            place-items: center;
            overflow: hidden;
            background: linear-gradient(135deg, rgb(40 199 132 / 18%), rgb(215 237 100 / 8%)), var(--surface-raised);
        }

        .activity-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .activity-card:hover .activity-card-media img {
            transform: scale(1.04);
        }

        .activity-card-placeholder {
            color: var(--green);
            font-size: 12px;
        }

        .activity-card-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: flex-start;
            padding: 21px;
        }

        .activity-card-category {
            margin-bottom: 9px;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .activity-card h3 {
            margin: 0;
            font-size: 19px;
            letter-spacing: -.025em;
        }

        .activity-card-description {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .activity-count {
            margin: 0 0 13px;
            color: var(--muted);
            font-size: 12px;
        }

        .activity-empty-state {
            padding: 34px 24px;
            border: 1px dashed var(--line);
            border-radius: 16px;
            background: var(--surface);
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 900px) {
            .activity-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .activity-grid {
                grid-template-columns: 1fr;
            }

            .activity-card-media {
                height: 190px;
                flex-basis: 190px;
            }
        }
    </style>

    <div class="page-section-heading">
        <h2>Jelajahi kegiatan</h2>
        <p>Pilih kategori untuk melihat ragam kegiatan warga. Kegiatan contoh ditandai agar tidak tertukar dengan agenda resmi.</p>
    </div>

    <div class="activity-filters" role="group" aria-label="Filter kategori kegiatan">
        <button class="activity-filter" type="button" data-activity-filter="all" aria-pressed="true">Semua</button>
        @foreach ($categories as $category)
            <button class="activity-filter" type="button" data-activity-filter="{{ $category['key'] }}" aria-pressed="false">{{ $category['name'] }}</button>
        @endforeach
    </div>

    @if ($activities->isEmpty())
        <div class="activity-empty-state">Belum ada kegiatan untuk ditampilkan.</div>
    @else
        <p class="activity-count" aria-live="polite" data-activity-count>
            {{ $activities->count() }} {{ $activities->first()['is_demo'] ? 'contoh kegiatan' : 'kegiatan' }}
        </p>
        <div class="activity-grid">
            @foreach ($activities as $activity)
                <article class="activity-card" data-activity-card data-category="{{ $activity['category_key'] }}">
                    <div class="activity-card-media">
                        @if ($activity['image_url'])
                            <img src="{{ $activity['image_url'] }}" alt="{{ $activity['is_demo'] ? 'Ilustrasi' : 'Foto kegiatan' }} {{ $activity['name'] }}" loading="lazy">
                        @else
                            <span class="activity-card-placeholder">Foto kegiatan belum tersedia</span>
                        @endif
                    </div>
                    <div class="activity-card-body">
                        <span class="activity-card-category">
                            @if ($activity['is_demo']) Contoh · @endif{{ $activity['category'] }}
                        </span>
                        <h3>{{ $activity['name'] }}</h3>
                        <p class="activity-card-description">{{ $activity['description'] ?: 'Deskripsi kegiatan belum tersedia.' }}</p>
                    </div>
                </article>
            @endforeach
        </div>
        <p class="activity-empty-state" data-activity-no-results hidden>Tidak ada kegiatan pada kategori ini.</p>

        <script>
            const activityFilters = document.querySelectorAll("[data-activity-filter]");
            const activityCards = Array.from(document.querySelectorAll("[data-activity-card]"));
            const activityCount = document.querySelector("[data-activity-count]");
            const activityNoResults = document.querySelector("[data-activity-no-results]");

            activityFilters.forEach((filter) => {
                filter.addEventListener("click", () => {
                    const category = filter.dataset.activityFilter;
                    let visibleCount = 0;

                    activityFilters.forEach((button) => {
                        button.setAttribute("aria-pressed", String(button === filter));
                    });

                    activityCards.forEach((card) => {
                        const matches = category === "all" || card.dataset.category === category;
                        card.hidden = !matches;
                        if (matches) {
                            visibleCount += 1;
                        }
                    });

                    activityCount.textContent = `${visibleCount} kegiatan`;
                    activityNoResults.hidden = visibleCount > 0;
                });
            });
        </script>
    @endif
@endsection
