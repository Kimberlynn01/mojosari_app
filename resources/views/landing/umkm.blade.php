@extends('landing.section-layout')

@section('title', 'UMKM')
@section('eyebrow', 'Ekonomi masyarakat')
@section('heading', 'Karya dan usaha warga Mojosari')
@section('description', 'Temukan usaha lokal, cari berdasarkan nama atau kategori, lihat lokasinya di peta, dan hubungi penjual secara langsung.')

@section('content')
    <style>
        .umkm-search-panel {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .umkm-search-field {
            display: grid;
            width: min(460px, 100%);
            gap: 8px;
        }

        .umkm-search-field label {
            font-size: 13px;
            font-weight: 650;
        }

        .umkm-search-field input {
            width: 100%;
            min-height: 48px;
            padding: 0 15px;
            border: 1px solid var(--line);
            border-radius: 12px;
            outline: none;
            background: var(--surface);
            color: var(--text);
            font: inherit;
        }

        .umkm-search-field input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgb(40 199 132 / 14%);
        }

        .umkm-search-status {
            margin: 0 0 12px;
            color: var(--muted);
            font-size: 12px;
        }

        .umkm-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .umkm-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--surface);
            transition: transform .24s ease, border-color .24s ease, box-shadow .24s ease;
        }

        .umkm-card:hover {
            transform: translateY(-4px);
            border-color: rgb(40 199 132 / 38%);
            box-shadow: 0 18px 35px rgb(0 0 0 / 15%);
        }

        .umkm-card[hidden] {
            display: none;
        }

        .umkm-card-image,
        .umkm-card-image-placeholder {
            display: grid;
            width: 100%;
            height: 190px;
            flex: 0 0 190px;
            place-items: center;
            background: linear-gradient(135deg, rgb(40 199 132 / 18%), rgb(215 237 100 / 8%)), var(--surface-raised);
        }

        .umkm-card-image {
            object-fit: cover;
        }

        .umkm-card-image-placeholder {
            color: var(--muted);
            font-size: 12px;
        }

        .umkm-card-body {
            display: flex;
            height: 100%;
            flex-direction: column;
            align-items: flex-start;
            padding: 21px;
        }

        .umkm-card-label {
            margin-bottom: 8px;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .umkm-card h3 {
            margin: 0;
            font-size: 19px;
            letter-spacing: -.025em;
        }

        .umkm-card-seller,
        .umkm-card-description,
        .umkm-card-address {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .umkm-card-address {
            margin-top: 12px;
        }

        .umkm-card-actions {
            display: flex;
            width: 100%;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: auto;
            padding-top: 19px;
        }

        .umkm-action {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 12px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--surface-raised);
            color: var(--text);
            font-size: 12px;
            font-weight: 650;
            transition: border-color .2s ease, color .2s ease, transform .2s ease;
        }

        .umkm-action:hover {
            transform: translateY(-1px);
            border-color: var(--green);
            color: var(--green);
        }

        .umkm-action--chat {
            border-color: rgb(40 199 132 / 30%);
            color: var(--green);
        }

        .umkm-action--unavailable {
            color: var(--muted);
            cursor: not-allowed;
        }

        .umkm-empty-state {
            padding: 34px 24px;
            border: 1px dashed var(--line);
            border-radius: 16px;
            background: var(--surface);
            text-align: center;
        }

        .umkm-empty-state h3 {
            margin: 0;
            font-size: 18px;
        }

        .umkm-empty-state p {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        @media (max-width: 900px) {
            .umkm-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .umkm-search-panel {
                align-items: stretch;
                flex-direction: column;
                gap: 8px;
            }

            .umkm-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-section-heading">
        <h2>Direktori usaha lokal</h2>
        <p>Cari nama usaha, penjual, produk, atau kategori. Setiap kartu menyediakan tautan lokasi dan kontak jika datanya tersedia.</p>
    </div>
    
    <div class="umkm-search-panel">
        <div class="umkm-search-field">
            <label for="umkm-search">Cari usaha</label>
            <input id="umkm-search" type="search" placeholder="Nama usaha, penjual, produk, atau kategori..." autocomplete="off" data-umkm-search>
        </div>
        <p class="umkm-search-status" aria-live="polite" data-umkm-search-status>{{ $umkms->count() }} usaha ditemukan</p>
    </div>

    @if ($umkms->isEmpty())
        <div class="umkm-empty-state">
            <h3>Belum ada usaha di direktori</h3>
            <p>Informasi usaha akan muncul setelah pengelola menambahkan data UMKM.</p>
        </div>
    @else
        <div class="umkm-grid" data-umkm-grid>
            @foreach ($umkms as $umkm)
                <article class="umkm-card" data-umkm-card>
                    @if ($umkm['image_url'])
                        <img class="umkm-card-image" src="{{ $umkm['image_url'] }}" alt="Foto usaha {{ $umkm['name'] }}" loading="lazy">
                    @else
                        <div class="umkm-card-image-placeholder" aria-hidden="true">Foto usaha belum tersedia</div>
                    @endif
                    <div class="umkm-card-body">
                        <span class="umkm-card-label">{{ $umkm['category'] ?: 'UMKM lokal' }}</span>
                        <h3>{{ $umkm['name'] }}</h3>
                        <p class="umkm-card-seller">Penjual: {{ $umkm['seller_name'] ?: 'Belum dicantumkan' }}</p>
                        <p class="umkm-card-description">{{ $umkm['description'] ?: 'Deskripsi usaha belum tersedia.' }}</p>
                        <p class="umkm-card-address">{{ $umkm['address'] ?: 'Alamat belum tersedia.' }}</p>
                        <div class="umkm-card-actions">
                            <a class="umkm-action" href="{{ $umkm['maps_url'] }}" target="_blank" rel="noopener noreferrer">
                                {{ $isDemo ? 'Cari area di Maps' : 'Lihat Maps' }} <span aria-hidden="true">↗</span>
                            </a>
                            @if ($umkm['whatsapp_url'])
                                <a class="umkm-action umkm-action--chat" href="{{ $umkm['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">
                                    Chat penjual <span aria-hidden="true">↗</span>
                                </a>
                            @else
                                <span class="umkm-action umkm-action--unavailable" aria-disabled="true" title="Nomor WhatsApp belum tersedia">
                                    {{ $isDemo ? 'Chat demo nonaktif' : 'Chat belum tersedia' }}
                                </span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <p class="umkm-empty-state" data-umkm-no-results hidden>
            Tidak ada usaha yang cocok dengan pencarian. Coba kata kunci lain.
        </p>
    @endif

    <script>
        const umkmSearch = document.querySelector("[data-umkm-search]");
        if (umkmSearch) {
            const umkmCards = Array.from(document.querySelectorAll("[data-umkm-card]"));
            const umkmStatus = document.querySelector("[data-umkm-search-status]");
            const umkmNoResults = document.querySelector("[data-umkm-no-results]");

            umkmSearch.addEventListener("input", () => {
                const query = umkmSearch.value.trim().toLocaleLowerCase("id-ID");
                let visibleCount = 0;

                umkmCards.forEach((card) => {
                    const matches = card.textContent.toLocaleLowerCase("id-ID").includes(query);
                    card.hidden = !matches;
                    if (matches) {
                        visibleCount += 1;
                    }
                });

                umkmStatus.textContent = `${visibleCount} usaha ditemukan`;
                if (umkmNoResults) {
                    umkmNoResults.hidden = visibleCount > 0 || query === "";
                }
            });
        }
    </script>
@endsection