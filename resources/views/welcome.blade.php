<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padukuhan Karangrejo — Harmoni Alam, Budaya & Kemandirian Warga</title>

    <!-- Google Fonts: Plus Jakarta Sans & Lora untuk sentuhan editorial yang berwibawa dan hangat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons via CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Konfigurasi Kustom Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Lora"', 'serif'],
                    },
                    colors: {
                        emerald: {
                            850: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        },
                        stone: {
                            50: '#fafaf9',
                            100: '#f5f5f4',
                            200: '#e7e5e4',
                            800: '#292524',
                            900: '#1c1917',
                        },
                        amber: {
                            600: '#d97706',
                            700: '#b45309',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Haluskan transisi dan gaya khusus minimal */
        .nav-link-active {
            color: #d97706;
            font-weight: 600;
        }
        .card-hover {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(6, 78, 59, 0.12);
        }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 font-sans antialiased selection:bg-emerald-900 selection:text-stone-50">

    <!-- ==================== NAVBAR (STICKY TOP) ==================== -->
    <header id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-stone-50/95 backdrop-blur-md border-b border-stone-200/80 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo & Identitas Padukuhan -->
                <a href="#beranda" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-emerald-900 text-amber-500 flex items-center justify-center shadow-sm group-hover:bg-emerald-950 transition-colors">
                        <i data-lucide="sprout" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="block font-serif font-bold text-lg text-emerald-950 leading-tight tracking-tight">Padukuhan Karangrejo</span>
                        <span class="block text-xs text-stone-500 font-medium tracking-wide uppercase">Kalurahan Girimulyo • DIY</span>
                    </div>
                </a>

                <!-- Menu Desktop -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#beranda" class="nav-item text-sm font-medium text-stone-700 hover:text-emerald-900 transition-colors py-2">Beranda</a>
                    <a href="#profil" class="nav-item text-sm font-medium text-stone-700 hover:text-emerald-900 transition-colors py-2">Profil Padukuhan</a>
                    <a href="#umkm" class="nav-item text-sm font-medium text-stone-700 hover:text-emerald-900 transition-colors py-2">UMKM</a>
                    <a href="#kegiatan" class="nav-item text-sm font-medium text-stone-700 hover:text-emerald-900 transition-colors py-2">Kegiatan</a>
                    <a href="#fasilitas" class="nav-item text-sm font-medium text-stone-700 hover:text-emerald-900 transition-colors py-2">Fasilitas</a>
                    <a href="#galeri" class="nav-item text-sm font-medium text-stone-700 hover:text-emerald-900 transition-colors py-2">Galeri</a>
                </nav>

                <!-- Tombol Aksi Desktop & Toggle Mobile -->
                <div class="flex items-center gap-3">
                    <a href="#footer-kontak" class="hidden lg:inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-900 text-stone-50 text-sm font-medium hover:bg-emerald-950 transition-colors shadow-sm">
                        <i data-lucide="phone-call" class="w-4 h-4 text-amber-400"></i>
                        <span>Layanan Warga</span>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" aria-label="Buka Menu Navigasi" class="md:hidden p-2.5 rounded-xl text-stone-700 hover:bg-stone-200/70 focus:outline-none transition-colors">
                        <i data-lucide="menu" id="menu-icon-open" class="w-6 h-6"></i>
                        <i data-lucide="x" id="menu-icon-close" class="w-6 h-6 hidden"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-stone-50 border-b border-stone-200 px-4 pt-2 pb-6 shadow-lg">
            <nav class="flex flex-col space-y-1">
                <a href="#beranda" class="mobile-nav-link px-4 py-3 rounded-xl text-base font-medium text-stone-800 hover:bg-emerald-900/5 hover:text-emerald-900">Beranda</a>
                <a href="#profil" class="mobile-nav-link px-4 py-3 rounded-xl text-base font-medium text-stone-800 hover:bg-emerald-900/5 hover:text-emerald-900">Profil Padukuhan</a>
                <a href="#umkm" class="mobile-nav-link px-4 py-3 rounded-xl text-base font-medium text-stone-800 hover:bg-emerald-900/5 hover:text-emerald-900">UMKM</a>
                <a href="#kegiatan" class="mobile-nav-link px-4 py-3 rounded-xl text-base font-medium text-stone-800 hover:bg-emerald-900/5 hover:text-emerald-900">Kegiatan</a>
                <a href="#fasilitas" class="mobile-nav-link px-4 py-3 rounded-xl text-base font-medium text-stone-800 hover:bg-emerald-900/5 hover:text-emerald-900">Fasilitas</a>
                <a href="#galeri" class="mobile-nav-link px-4 py-3 rounded-xl text-base font-medium text-stone-800 hover:bg-emerald-900/5 hover:text-emerald-900">Galeri</a>
                <div class="pt-3 mt-2 border-t border-stone-200">
                    <a href="#footer-kontak" class="mobile-nav-link flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl bg-emerald-900 text-stone-50 font-medium">
                        <i data-lucide="phone-call" class="w-4 h-4 text-amber-400"></i>
                        <span>Hubungi Sekretariat</span>
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <!-- ==================== 1. HERO SECTION (BERANDA) ==================== -->
        <section id="beranda" class="pt-28 pb-16 md:pt-36 md:pb-24 bg-stone-50 relative overflow-hidden">
            <!-- Dekorasi Latar Belakang Halus -->
            <div class="absolute top-0 right-0 w-1/3 h-full bg-emerald-900/[0.03] -skew-x-12 transform origin-top-right pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <!-- Kolom Teks Sambutan -->
                    <div class="lg:col-span-7 space-y-6">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-900/10 border border-emerald-900/15 text-emerald-900 text-xs sm:text-sm font-semibold">
                            <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                            <span>Portal Resmi Informasi & Potensi Padukuhan</span>
                        </div>

                        <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.25rem] font-bold text-emerald-950 leading-[1.15] tracking-tight">
                            Sugeng Rawuh di <span class="text-emerald-900 underline decoration-amber-600/60 decoration-4 underline-offset-8">Padukuhan Karangrejo</span>
                        </h1>

                        <p class="text-base sm:text-lg text-stone-600 leading-relaxed max-w-2xl">
                            Wilayah pedesaan yang asri di kaki perbukitan menoreh, menjunjung tinggi nilai guyub rukun, pelestarian tradisi leluhur, serta kemandirian ekonomi warga melalui pertanian berkelanjutan dan UMKM kreatif.
                        </p>

                        <!-- Tombol CTA -->
                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            <a href="#profil" class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-emerald-900 text-stone-50 font-semibold text-sm sm:text-base hover:bg-emerald-950 transition-all shadow-sm">
                                <span>Kenali Profil Kami</span>
                                <i data-lucide="arrow-right" class="w-4 h-4 text-amber-400"></i>
                            </a>
                            <a href="#umkm" class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-white border border-stone-300 text-stone-800 font-semibold text-sm sm:text-base hover:border-amber-600 hover:text-amber-700 transition-all">
                                <i data-lucide="store" class="w-4 h-4 text-amber-600"></i>
                                <span>Jelajahi Produk UMKM</span>
                            </a>
                        </div>
                    </div>

                    <!-- Kolom Visual Utama -->
                    <div class="lg:col-span-5">
                        <div class="relative rounded-3xl overflow-hidden shadow-xl border-4 border-white aspect-[4/3] bg-stone-200">
                            <img
                                src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1000&q=80"
                                alt="Panorama Persawahan dan Perbukitan Padukuhan Karangrejo"
                                class="w-full h-full object-cover"
                                onerror="this.src='https://placehold.co/800x600/064e3b/fafaf9?text=Panorama+Padukuhan+Karangrejo'"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                            <div class="absolute bottom-5 left-5 right-5 text-stone-50">
                                <p class="text-xs uppercase tracking-wider text-amber-300 font-semibold mb-1">Harmoni Alam & Budaya</p>
                                <p class="font-serif text-base sm:text-lg font-medium leading-snug">Hamparan terasering hijau dan udara sejuk menjadi sumber kehidupan masyarakat Karangrejo.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kartu Statistik Ringkas -->
                <div class="mt-14 grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-sm flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-900/10 text-emerald-900 flex items-center justify-center shrink-0">
                            <i data-lucide="users" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-2xl sm:text-3xl font-bold text-emerald-950 font-serif">1.248</p>
                            <p class="text-xs sm:text-sm font-medium text-stone-500 mt-0.5">Jiwa Penduduk (385 KK)</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-sm flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-600/10 text-amber-700 flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-2xl sm:text-3xl font-bold text-emerald-950 font-serif">03 / 09</p>
                            <p class="text-xs sm:text-sm font-medium text-stone-500 mt-0.5">Wilayah RW & RT Aktif</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-sm flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-900/10 text-emerald-900 flex items-center justify-center shrink-0">
                            <i data-lucide="shopping-bag" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-2xl sm:text-3xl font-bold text-emerald-950 font-serif">42+</p>
                            <p class="text-xs sm:text-sm font-medium text-stone-500 mt-0.5">Pelaku UMKM Lokal</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-sm flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-600/10 text-amber-700 flex items-center justify-center shrink-0">
                            <i data-lucide="compass" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-2xl sm:text-3xl font-bold text-emerald-950 font-serif">145 Ha</p>
                            <p class="text-xs sm:text-sm font-medium text-stone-500 mt-0.5">Luas Wilayah Padukuhan</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== 2. PROFIL PADUKUHAN ==================== -->
        <section id="profil" class="py-20 bg-white border-y border-stone-200/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header Section -->
                <div class="max-w-3xl mb-14">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Tentang Wilayah</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 mt-2">Profil & Tata Kelola Padukuhan</h2>
                    <p class="text-stone-600 mt-3 text-base leading-relaxed">
                        Mengenal lebih dekat sejarah berdirinya Padukuhan Karangrejo, arah pembangunan bersama, serta jajaran pamong dan ketua lingkungan yang melayani warga.
                    </p>
                </div>

                <!-- Grid Sejarah & Visi Misi -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-16">
                    <!-- Sejarah Singkat -->
                    <div class="lg:col-span-6 bg-stone-50 p-8 rounded-3xl border border-stone-200/80">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-emerald-900 text-stone-50 flex items-center justify-center">
                                <i data-lucide="book-open" class="w-5 h-5 text-amber-400"></i>
                            </div>
                            <h3 class="font-serif text-2xl font-bold text-emerald-950">Sejarah Singkat</h3>
                        </div>
                        <div class="space-y-4 text-stone-600 text-sm sm:text-base leading-relaxed">
                            <p>
                                Nama <strong>Karangrejo</strong> berasal dari dua kata dalam bahasa Jawa, yaitu <em>"Karang"</em> yang bermakna pekarangan atau wilayah pemukiman yang kokoh, dan <em>"Rejo"</em> yang berarti ramai, subur, serta makmur.
                            </p>
                            <p>
                                Berawal dari permukiman agraris pada awal abad ke-19 di sekitar mata air Sendang Tirta, para sesepuh membuka lahan pertanian terasering dan perkebunan rakyat. Hingga kini, semangat <em>"Holopis Kuntul Baris"</em> (gotong royong) tetap menjadi fondasi utama dalam setiap pembangunan infrastruktur maupun kegiatan sosial kemasyarakatan.
                            </p>
                        </div>
                    </div>

                    <!-- Visi & Misi -->
                    <div class="lg:col-span-6 bg-emerald-900 text-stone-50 p-8 rounded-3xl shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-10 h-10 rounded-xl bg-emerald-800 text-amber-400 flex items-center justify-center border border-emerald-700">
                                    <i data-lucide="target" class="w-5 h-5"></i>
                                </div>
                                <h3 class="font-serif text-2xl font-bold text-white">Visi & Misi Padukuhan</h3>
                            </div>

                            <div class="bg-emerald-950/60 p-5 rounded-2xl border border-emerald-800 mb-6">
                                <span class="text-xs uppercase tracking-wider text-amber-400 font-semibold">Visi Padukuhan</span>
                                <p class="font-serif text-lg text-stone-100 mt-1 italic">
                                    "Terwujudnya Padukuhan Karangrejo yang Mandiri, Guyub Rukun, Berbudaya, dan Berwawasan Lingkungan."
                                </p>
                            </div>

                            <ul class="space-y-3 text-sm text-stone-200">
                                <li class="flex items-start gap-3">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-amber-400 shrink-0 mt-0.5"></i>
                                    <span>Meningkatkan kualitas pelayanan administrasi warga yang cepat, transparan, dan ramah.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-amber-400 shrink-0 mt-0.5"></i>
                                    <span>Memberdayakan UMKM lokal dan kelompok tani guna memperkuat ketahanan ekonomi keluarga.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-amber-400 shrink-0 mt-0.5"></i>
                                    <span>Melestarikan kesenian tradisional, kerukunan antarwarga, serta kebersihan lingkungan berbasis swadaya.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Struktur Pemerintahan / Perangkat Padukuhan -->
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
                        <div>
                            <h3 class="font-serif text-2xl font-bold text-emerald-950">Struktur Pemerintahan & Lembaga Wilayah</h3>
                            <p class="text-sm text-stone-600 mt-1">Sinergi Dukuh bersama pengurus RW dan RT dalam mengayomi masyarakat.</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-900 bg-emerald-900/10 px-3 py-1.5 rounded-lg">
                            <i data-lucide="shield-check" class="w-4 h-4"></i> Masa Bakti Aktif
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Kepala Dukuh (Highlight) -->
                        <div class="bg-stone-50 rounded-2xl p-6 border-2 border-amber-600/40 relative">
                            <span class="absolute top-4 right-4 px-2.5 py-1 rounded-md bg-amber-600 text-white text-[11px] font-bold uppercase tracking-wider">Pimpinan Wilayah</span>
                            <div class="w-16 h-16 rounded-2xl bg-emerald-900 text-stone-50 flex items-center justify-center font-serif text-xl font-bold mb-4">
                                HS
                            </div>
                            <h4 class="font-serif text-lg font-bold text-emerald-950">H. Sutrisno, S.Sos.</h4>
                            <p class="text-sm font-semibold text-amber-700 mb-3">Kepala Dukuh Karangrejo</p>
                            <p class="text-xs text-stone-500 leading-relaxed border-t border-stone-200 pt-3">
                                Koordinator penyelenggaraan pemerintahan, pembangunan, dan kemasyarakatan tingkat padukuhan.
                            </p>
                        </div>

                        <!-- Ketua RW 01 -->
                        <div class="bg-stone-50 rounded-2xl p-6 border border-stone-200/80">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-900/10 text-emerald-900 flex items-center justify-center font-serif text-lg font-bold mb-4">
                                BW
                            </div>
                            <h4 class="font-serif text-lg font-bold text-emerald-950">Bambang Wijanarko</h4>
                            <p class="text-sm font-medium text-emerald-800 mb-3">Ketua RW 01</p>
                            <p class="text-xs text-stone-500 leading-relaxed border-t border-stone-200 pt-3">
                                Membawahi wilayah RT 01, RT 02, dan RT 03 (Dusun Karangrejo Kulon).
                            </p>
                        </div>

                        <!-- Ketua RW 02 -->
                        <div class="bg-stone-50 rounded-2xl p-6 border border-stone-200/80">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-900/10 text-emerald-900 flex items-center justify-center font-serif text-lg font-bold mb-4">
                                SP
                            </div>
                            <h4 class="font-serif text-lg font-bold text-emerald-950">Slamet Prayitno</h4>
                            <p class="text-sm font-medium text-emerald-800 mb-3">Ketua RW 02</p>
                            <p class="text-xs text-stone-500 leading-relaxed border-t border-stone-200 pt-3">
                                Membawahi wilayah RT 04, RT 05, dan RT 06 (Dusun Karangrejo Tengah).
                            </p>
                        </div>

                        <!-- Ketua RW 03 -->
                        <div class="bg-stone-50 rounded-2xl p-6 border border-stone-200/80">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-900/10 text-emerald-900 flex items-center justify-center font-serif text-lg font-bold mb-4">
                                AR
                            </div>
                            <h4 class="font-serif text-lg font-bold text-emerald-950">Agus Rahmanto</h4>
                            <p class="text-sm font-medium text-emerald-800 mb-3">Ketua RW 03</p>
                            <p class="text-xs text-stone-500 leading-relaxed border-t border-stone-200 pt-3">
                                Membawahi wilayah RT 07, RT 08, dan RT 09 (Dusun Karangrejo Wetan).
                            </p>
                        </div>
                    </div>

                    <!-- Ringkasan Koordinator RT -->
                    <div class="mt-6 bg-stone-50 rounded-2xl p-5 border border-stone-200/80 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <i data-lucide="network" class="w-5 h-5 text-amber-700 shrink-0"></i>
                            <span class="text-sm font-semibold text-emerald-950">Jajaran Ketua RT (01 s.d. 09):</span>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs text-stone-600">
                            <span class="px-3 py-1.5 bg-white rounded-lg border border-stone-200">RT 01: Bp. Tukijo</span>
                            <span class="px-3 py-1.5 bg-white rounded-lg border border-stone-200">RT 02: Bp. Wahyudi</span>
                            <span class="px-3 py-1.5 bg-white rounded-lg border border-stone-200">RT 03: Bp. Supardi</span>
                            <span class="px-3 py-1.5 bg-white rounded-lg border border-stone-200">RT 04: Bp. Hendra</span>
                            <span class="px-3 py-1.5 bg-white rounded-lg border border-stone-200">RT 05: Ibu Sri Lestari</span>
                            <span class="px-3 py-1.5 bg-white rounded-lg border border-stone-200">RT 06: Bp. Darmanto</span>
                            <span class="px-3 py-1.5 bg-white rounded-lg border border-stone-200">RT 07: Bp. Eko S.</span>
                            <span class="px-3 py-1.5 bg-white rounded-lg border border-stone-200">RT 08: Bp. Nurhadi</span>
                            <span class="px-3 py-1.5 bg-white rounded-lg border border-stone-200">RT 09: Bp. Subagyo</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== 3. UMKM UNGGULAN ==================== -->
        <section id="umkm" class="py-20 bg-stone-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header & Filter Kategori -->
                <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-12 gap-6">
                    <div class="max-w-2xl">
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Ekonomi Kreatif Warga</span>
                        <h2 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 mt-2">UMKM Unggulan Padukuhan</h2>
                        <p class="text-stone-600 mt-3 text-base">
                            Dukung kemandirian ekonomi warga dengan membeli produk olahan pertanian, kuliner tradisional, dan kerajinan tangan asli Padukuhan Karangrejo.
                        </p>
                    </div>

                    <!-- Tombol Filter UMKM -->
                    <div class="flex flex-wrap gap-2" id="umkm-filters">
                        <button data-filter="semua" class="umkm-filter-btn active px-4 py-2 rounded-xl text-sm font-semibold bg-emerald-900 text-stone-50 transition-colors">
                            Semua Produk
                        </button>
                        <button data-filter="kuliner" class="umkm-filter-btn px-4 py-2 rounded-xl text-sm font-medium bg-white text-stone-700 border border-stone-200 hover:border-emerald-900 transition-colors">
                            Kuliner Tradisional
                        </button>
                        <button data-filter="pertanian" class="umkm-filter-btn px-4 py-2 rounded-xl text-sm font-medium bg-white text-stone-700 border border-stone-200 hover:border-emerald-900 transition-colors">
                            Hasil Pertanian
                        </button>
                        <button data-filter="kerajinan" class="umkm-filter-btn px-4 py-2 rounded-xl text-sm font-medium bg-white text-stone-700 border border-stone-200 hover:border-emerald-900 transition-colors">
                            Kerajinan Tangan
                        </button>
                    </div>
                </div>

                <!-- Grid Kartu UMKM -->
                <div id="umkm-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Kartu UMKM dirender via JS agar interaktif dengan modal detail & filter -->
                </div>
            </div>
        </section>

        <!-- ==================== 4. AGENDA & KEGIATAN WARGA ==================== -->
        <section id="kegiatan" class="py-20 bg-white border-y border-stone-200/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl mb-12">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Guyub Rukun</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 mt-2">Agenda & Kegiatan Warga</h2>
                    <p class="text-stone-600 mt-3 text-base">
                        Jadwal kegiatan sosial, kesehatan masyarakat, kepemudaan, dan pelestarian adat yang rutin dilaksanakan di lingkungan padukuhan.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Item Kegiatan 1 -->
                    <div class="bg-stone-50 rounded-2xl p-6 border border-stone-200/80 flex flex-col sm:flex-row gap-5 items-start card-hover">
                        <div class="bg-emerald-900 text-stone-50 rounded-2xl px-4 py-3 text-center shrink-0 min-w-[84px]">
                            <span class="block text-xs uppercase tracking-wider text-amber-400 font-semibold">Des</span>
                            <span class="block font-serif text-2xl font-bold leading-tight">20</span>
                            <span class="block text-[11px] text-stone-300">2026</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-amber-600/15 text-amber-800">Kerja Bakti</span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-800 bg-emerald-900/10 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-700"></span> Akan Datang
                                </span>
                            </div>
                            <h3 class="font-serif text-xl font-bold text-emerald-950">Gotong Royong Bersih Saluran Irigasi & Jalan Dusun</h3>
                            <p class="text-sm text-stone-600 mt-2 leading-relaxed">
                                Kerja bakti serentak seluruh warga RT 01–09 membersihkan saluran air persawahan dan pemangkasan ranting jalan utama.
                            </p>
                            <div class="mt-4 pt-3 border-t border-stone-200/80 flex flex-wrap items-center gap-4 text-xs text-stone-500">
                                <span class="inline-flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5 text-amber-700"></i> 06.30 WIB - Selesai</span>
                                <span class="inline-flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-700"></i> Titik Kumpul Balai Padukuhan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Item Kegiatan 2 -->
                    <div class="bg-stone-50 rounded-2xl p-6 border border-stone-200/80 flex flex-col sm:flex-row gap-5 items-start card-hover">
                        <div class="bg-emerald-900 text-stone-50 rounded-2xl px-4 py-3 text-center shrink-0 min-w-[84px]">
                            <span class="block text-xs uppercase tracking-wider text-amber-400 font-semibold">Des</span>
                            <span class="block font-serif text-2xl font-bold leading-tight">24</span>
                            <span class="block text-[11px] text-stone-300">2026</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-emerald-900/10 text-emerald-900">Kesehatan</span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-800 bg-emerald-900/10 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-700"></span> Rutin Bulanan
                                </span>
                            </div>
                            <h3 class="font-serif text-xl font-bold text-emerald-950">Posyandu Balita & Pemeriksaan Kesehatan Lansia</h3>
                            <p class="text-sm text-stone-600 mt-2 leading-relaxed">
                                Penimbangan tumbuh kembang balita, pemberian makanan tambahan (PMT), serta cek tekanan darah dan gula darah lansia.
                            </p>
                            <div class="mt-4 pt-3 border-t border-stone-200/80 flex flex-wrap items-center gap-4 text-xs text-stone-500">
                                <span class="inline-flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5 text-amber-700"></i> 08.30 - 11.30 WIB</span>
                                <span class="inline-flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-700"></i> Pendopo Posyandu Melati</span>
                            </div>
                        </div>
                    </div>

                    <!-- Item Kegiatan 3 -->
                    <div class="bg-stone-50 rounded-2xl p-6 border border-stone-200/80 flex flex-col sm:flex-row gap-5 items-start card-hover">
                        <div class="bg-stone-700 text-stone-50 rounded-2xl px-4 py-3 text-center shrink-0 min-w-[84px]">
                            <span class="block text-xs uppercase tracking-wider text-amber-300 font-semibold">Jan</span>
                            <span class="block font-serif text-2xl font-bold leading-tight">04</span>
                            <span class="block text-[11px] text-stone-300">2027</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-amber-600/15 text-amber-800">Kepemudaan</span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-stone-700 bg-stone-200 px-2.5 py-1 rounded-full">
                                    Terjadwal
                                </span>
                            </div>
                            <h3 class="font-serif text-xl font-bold text-emerald-950">Rapat Koordinasi Karang Taruna "Tunas Bhakti"</h3>
                            <p class="text-sm text-stone-600 mt-2 leading-relaxed">
                                Pembahasan program digitalisasi pemasaran produk UMKM pemuda dan persiapan turnamen bola voli antar-RW.
                            </p>
                            <div class="mt-4 pt-3 border-t border-stone-200/80 flex flex-wrap items-center gap-4 text-xs text-stone-500">
                                <span class="inline-flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5 text-amber-700"></i> 19.30 WIB - Selesai</span>
                                <span class="inline-flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-700"></i> Balai Padukuhan Karangrejo</span>
                            </div>
                        </div>
                    </div>

                    <!-- Item Kegiatan 4 -->
                    <div class="bg-stone-50 rounded-2xl p-6 border border-stone-200/80 flex flex-col sm:flex-row gap-5 items-start card-hover">
                        <div class="bg-stone-700 text-stone-50 rounded-2xl px-4 py-3 text-center shrink-0 min-w-[84px]">
                            <span class="block text-xs uppercase tracking-wider text-amber-300 font-semibold">Jan</span>
                            <span class="block font-serif text-2xl font-bold leading-tight">15</span>
                            <span class="block text-[11px] text-stone-300">2027</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-emerald-900/10 text-emerald-900">Adat & Budaya</span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-stone-700 bg-stone-200 px-2.5 py-1 rounded-full">
                                    Tradisi Tahunan
                                </span>
                            </div>
                            <h3 class="font-serif text-xl font-bold text-emerald-950">Kenduri Syukuran Panen & Pentas Karawitan</h3>
                            <p class="text-sm text-stone-600 mt-2 leading-relaxed">
                                Ungkapan rasa syukur masyarakat atas hasil panen raya yang diiringi doa bersama dan pagelaran karawitan warga.
                            </p>
                            <div class="mt-4 pt-3 border-t border-stone-200/80 flex flex-wrap items-center gap-4 text-xs text-stone-500">
                                <span class="inline-flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5 text-amber-700"></i> 15.30 WIB - Malam</span>
                                <span class="inline-flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-700"></i> Pelataran Sendang Tirta</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== 5. FASILITAS UMUM ==================== -->
        <section id="fasilitas" class="py-20 bg-stone-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-14">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Sarana & Prasarana</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 mt-2">Fasilitas Umum Padukuhan</h2>
                    <p class="text-stone-600 mt-3 text-base">
                        Berbagai sarana publik yang dikelola secara swadaya dan bersama untuk menunjang ibadah, pendidikan, kesehatan, dan aktivitas warga.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Fasilitas 1 -->
                    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 card-hover">
                        <div class="w-12 h-12 rounded-xl bg-emerald-900 text-amber-400 flex items-center justify-center mb-5">
                            <i data-lucide="landmark" class="w-6 h-6"></i>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-emerald-950 mb-2">Balai Padukuhan Karangrejo</h3>
                        <p class="text-sm text-stone-600 leading-relaxed mb-4">
                            Pusat pelayanan administrasi warga, ruang musyawarah desa, pendopo pertemuan, serta dilengkapi akses Wi-Fi publik gratis.
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-900">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-600"></i> RW 02 / RT 04 (Pusat Padukuhan)
                        </span>
                    </div>

                    <!-- Fasilitas 2 -->
                    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 card-hover">
                        <div class="w-12 h-12 rounded-xl bg-emerald-900 text-amber-400 flex items-center justify-center mb-5">
                            <i data-lucide="moon" class="w-6 h-6"></i>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-emerald-950 mb-2">Masjid Al-Ikhlas & 3 Mushola</h3>
                        <p class="text-sm text-stone-600 leading-relaxed mb-4">
                            Sarana peribadatan yang nyaman dan bersih, aktif digunakan untuk shalat berjamaah, pengajian rutin, serta Taman Pendidikan Al-Qur'an (TPA).
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-900">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-600"></i> Tersebar di RW 01, RW 02, dan RW 03
                        </span>
                    </div>

                    <!-- Fasilitas 3 -->
                    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 card-hover">
                        <div class="w-12 h-12 rounded-xl bg-emerald-900 text-amber-400 flex items-center justify-center mb-5">
                            <i data-lucide="trophy" class="w-6 h-6"></i>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-emerald-950 mb-2">Lapangan Olahraga & Voli</h3>
                        <p class="text-sm text-stone-600 leading-relaxed mb-4">
                            Lapangan serbaguna dengan penerangan malam hari untuk kegiatan sepak bola mini, bola voli pemuda, dan senam sehat ibu-ibu.
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-900">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-600"></i> RW 01 / RT 02
                        </span>
                    </div>

                    <!-- Fasilitas 4 -->
                    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 card-hover">
                        <div class="w-12 h-12 rounded-xl bg-emerald-900 text-amber-400 flex items-center justify-center mb-5">
                            <i data-lucide="heart-pulse" class="w-6 h-6"></i>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-emerald-950 mb-2">Posyandu Melati & Posbindu</h3>
                        <p class="text-sm text-stone-600 leading-relaxed mb-4">
                            Unit layanan kesehatan dasar masyarakat yang dikelola kader kesehatan terlatih bekerja sama dengan Puskesmas setempat.
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-900">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-600"></i> Kompleks Balai Padukuhan
                        </span>
                    </div>

                    <!-- Fasilitas 5 -->
                    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 card-hover">
                        <div class="w-12 h-12 rounded-xl bg-emerald-900 text-amber-400 flex items-center justify-center mb-5">
                            <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-emerald-950 mb-2">PAUD & TK Tunas Harapan</h3>
                        <p class="text-sm text-stone-600 leading-relaxed mb-4">
                            Lembaga pendidikan anak usia dini dengan ruang belajar ramah anak, area bermain edukatif, dan tenaga pendidik berdedikasi.
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-900">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-600"></i> RW 02 / RT 05
                        </span>
                    </div>

                    <!-- Fasilitas 6 -->
                    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 card-hover">
                        <div class="w-12 h-12 rounded-xl bg-emerald-900 text-amber-400 flex items-center justify-center mb-5">
                            <i data-lucide="droplets" class="w-6 h-6"></i>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-emerald-950 mb-2">Pamsimas & Mata Air Sendang</h3>
                        <p class="text-sm text-stone-600 leading-relaxed mb-4">
                            Sistem penyediaan air minum bersih berbasis masyarakat (Pamsimas) yang menyalurkan air pegunungan jernih ke rumah warga.
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-900">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-600"></i> RW 03 / RT 08
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== 6. GALERI DOKUMENTASI ==================== -->
        <section id="galeri" class="py-20 bg-white border-t border-stone-200/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Dokumentasi Visual</span>
                        <h2 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 mt-2">Galeri Padukuhan</h2>
                        <p class="text-stone-600 mt-3 text-base">
                            Potret keindahan alam, kebersamaan warga dalam gotong royong, serta ragam aktivitas budaya lokal.
                        </p>
                    </div>

                    <!-- Filter Galeri -->
                    <div class="flex flex-wrap gap-2" id="galeri-filters">
                        <button data-gallery-filter="semua" class="galeri-filter-btn active px-4 py-2 rounded-xl text-sm font-semibold bg-emerald-900 text-stone-50 transition-colors">
                            Semua Foto
                        </button>
                        <button data-gallery-filter="alam" class="galeri-filter-btn px-4 py-2 rounded-xl text-sm font-medium bg-stone-100 text-stone-700 hover:bg-stone-200 transition-colors">
                            Panorama Alam
                        </button>
                        <button data-gallery-filter="warga" class="galeri-filter-btn px-4 py-2 rounded-xl text-sm font-medium bg-stone-100 text-stone-700 hover:bg-stone-200 transition-colors">
                            Kegiatan Warga
                        </button>
                        <button data-gallery-filter="budaya" class="galeri-filter-btn px-4 py-2 rounded-xl text-sm font-medium bg-stone-100 text-stone-700 hover:bg-stone-200 transition-colors">
                            Budaya & UMKM
                        </button>
                    </div>
                </div>

                <!-- Grid Foto Galeri -->
                <div id="galeri-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Item Galeri dirender via JavaScript untuk mendukung filter dan lightbox modal -->
                </div>
            </div>
        </section>
    </main>

    <!-- ==================== 7. FOOTER ==================== -->
    <footer id="footer-kontak" class="bg-emerald-950 text-stone-300 pt-16 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-emerald-900">
                <!-- Kolom 1: Identitas & Alamat -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-900 text-amber-400 flex items-center justify-center border border-emerald-800">
                            <i data-lucide="sprout" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <span class="block font-serif font-bold text-xl text-white">Padukuhan Karangrejo</span>
                            <span class="block text-xs text-amber-400 tracking-wider uppercase">Kalurahan Girimulyo, Kab. Kulon Progo</span>
                        </div>
                    </div>
                    <p class="text-sm text-stone-400 leading-relaxed max-w-md">
                        Website resmi media informasi publik, transparansi kegiatan kewilayahan, serta etalase promosi potensi UMKM dan wisata alam Padukuhan Karangrejo.
                    </p>
                    <div class="pt-2 space-y-2 text-sm">
                        <div class="flex items-start gap-3">
                            <i data-lucide="map-pin" class="w-4 h-4 text-amber-400 shrink-0 mt-1"></i>
                            <span>Jl. Raya Karangrejo No. 12, Padukuhan Karangrejo, Kalurahan Girimulyo, Daerah Istimewa Yogyakarta 55674</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div class="lg:col-span-3 space-y-4">
                    <h4 class="font-serif text-lg font-bold text-white">Navigasi Cepat</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#beranda" class="hover:text-amber-400 transition-colors">Beranda</a></li>
                        <li><a href="#profil" class="hover:text-amber-400 transition-colors">Profil & Perangkat Padukuhan</a></li>
                        <li><a href="#umkm" class="hover:text-amber-400 transition-colors">Katalog UMKM Lokal</a></li>
                        <li><a href="#kegiatan" class="hover:text-amber-400 transition-colors">Agenda Kegiatan Warga</a></li>
                        <li><a href="#fasilitas" class="hover:text-amber-400 transition-colors">Fasilitas Umum</a></li>
                        <li><a href="#galeri" class="hover:text-amber-400 transition-colors">Galeri Dokumentasi</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Jam Pelayanan & Kontak -->
                <div class="lg:col-span-4 space-y-4">
                    <h4 class="font-serif text-lg font-bold text-white">Pelayanan & Kontak Sekretariat</h4>
                    <div class="bg-emerald-900/50 rounded-2xl p-4 border border-emerald-800/80 space-y-3 text-sm">
                        <div class="flex items-start gap-3">
                            <i data-lucide="clock" class="w-4 h-4 text-amber-400 shrink-0 mt-0.5"></i>
                            <div>
                                <p class="font-semibold text-white">Jam Pelayanan Balai Padukuhan</p>
                                <p class="text-xs text-stone-300 mt-0.5">Senin – Jumat: 08.00 – 15.00 WIB</p>
                                <p class="text-xs text-stone-400">Sabtu & Minggu: Layanan Darurat / Janji Temu</p>
                            </div>
                        </div>
                        <div class="border-t border-emerald-800/80 pt-3 space-y-2">
                            <div class="flex items-center gap-3">
                                <i data-lucide="phone" class="w-4 h-4 text-amber-400 shrink-0"></i>
                                <span>+62 812-2789-4510 (Sekretariat Dukuh)</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i data-lucide="mail" class="w-4 h-4 text-amber-400 shrink-0"></i>
                                <span>info@padukuhankarangrejo.desa.id</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-400">
                <p>&copy; 2026 Pemerintah Padukuhan Karangrejo. Hak Cipta Dilindungi Undang-Undang.</p>
                <p>Dikelola oleh Kelompok Informasi Masyarakat (KIM) & Karang Taruna Tunas Bhakti.</p>
            </div>
        </div>
    </footer>

    <!-- ==================== MODAL DETAIL PRODUK UMKM ==================== -->
    <div id="umkm-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-stone-950/70 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-stone-200 animate-fadeIn">
            <div class="relative aspect-[16/10] bg-stone-200">
                <img id="modal-umkm-img" src="" alt="Detail Produk UMKM" class="w-full h-full object-cover">
                <button id="close-umkm-modal" aria-label="Tutup Modal" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-stone-900/70 text-white flex items-center justify-center hover:bg-stone-900 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
                <span id="modal-umkm-cat" class="absolute bottom-4 left-4 px-3 py-1 rounded-lg bg-emerald-900 text-stone-50 text-xs font-semibold uppercase tracking-wider"></span>
            </div>
            <div class="p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4 mb-2">
                    <h3 id="modal-umkm-title" class="font-serif text-2xl font-bold text-emerald-950"></h3>
                    <span id="modal-umkm-price" class="font-bold text-amber-700 text-lg shrink-0"></span>
                </div>
                <p id="modal-umkm-owner" class="text-xs font-medium text-stone-500 mb-4 flex items-center gap-1.5"></p>
                <p id="modal-umkm-desc" class="text-sm text-stone-600 leading-relaxed mb-6"></p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a id="modal-umkm-wa" href="#" target="_blank" rel="noopener noreferrer" class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-900 text-stone-50 font-semibold text-sm hover:bg-emerald-950 transition-colors">
                        <i data-lucide="message-circle" class="w-4 h-4 text-amber-400"></i>
                        <span>Pesan via WhatsApp</span>
                    </a>
                    <button id="close-umkm-modal-btn" class="px-5 py-3 rounded-xl border border-stone-300 text-stone-700 font-medium text-sm hover:bg-stone-100 transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== LIGHTBOX MODAL GALERI ==================== -->
    <div id="lightbox-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-stone-950/85 backdrop-blur-sm">
        <div class="max-w-4xl w-full relative">
            <button id="close-lightbox" aria-label="Tutup Foto" class="absolute -top-12 right-0 text-stone-200 hover:text-amber-400 flex items-center gap-2 text-sm font-medium">
                <span>Tutup</span>
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
            <div class="bg-stone-900 rounded-2xl overflow-hidden shadow-2xl border border-stone-800">
                <img id="lightbox-img" src="" alt="Preview Galeri" class="w-full max-h-[75vh] object-contain mx-auto bg-stone-950">
                <div class="p-5 bg-stone-900 text-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h4 id="lightbox-title" class="font-serif text-lg font-bold text-white"></h4>
                        <p id="lightbox-caption" class="text-sm text-stone-400 mt-0.5"></p>
                    </div>
                    <span id="lightbox-category" class="text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-lg bg-emerald-900 text-amber-300 self-start sm:self-center"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== SCRIPT INTERAKSI MURNI ==================== -->
    <script>
        // Data UMKM Lokal Padukuhan
        const umkmData = [
            {
                id: 1,
                nama: "Gula Semut Aren Organik",
                kategori: "pertanian",
                labelKategori: "Hasil Pertanian",
                harga: "Rp 28.000 / 500gr",
                pemilik: "Kelompok Tani Nira Lestari (RT 03)",
                wa: "6281227894510",
                deskripsi: "Gula aren kristal murni hasil sadapan nira pohon aren pegunungan Menoreh. Diproses secara higienis tanpa bahan pengawet, indeks glikemik rendah, dan beraroma karamel alami.",
                gambar: "https://images.unsplash.com/photo-1615485925600-97237c4fc1ec?auto=format&fit=crop&w=800&q=80"
            },
            {
                id: 2,
                nama: "Geblek & Tempe Benguk Khas",
                kategori: "kuliner",
                labelKategori: "Kuliner Tradisional",
                harga: "Rp 15.000 / Paket",
                pemilik: "Dapur Ibu Suminah (RT 05)",
                wa: "6281227894510",
                deskripsi: "Camilan tradisional legendaris berbahan pati singkong pilihan berpadu gurihnya tempe benguk bacem bumbu rempah khas pedesaan. Tersedia dalam kemasan vakum siap goreng.",
                gambar: "https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=800&q=80"
            },
            {
                id: 3,
                nama: "Anyaman Bambu & Besek Hantaran",
                kategori: "kerajinan",
                labelKategori: "Kerajinan Tangan",
                harga: "Rp 35.000 / Set",
                pemilik: "Sanggar Kriya Bambu (RT 08)",
                wa: "6281227894510",
                deskripsi: "Kerajinan tangan anyaman bambu halus ramah lingkungan untuk kemasan hantaran, kotak hampers, maupun dekorasi rumah bergaya etnik modern.",
                gambar: "https://images.unsplash.com/photo-1590736969955-71cc94901144?auto=format&fit=crop&w=800&q=80"
            },
            {
                id: 4,
                nama: "Kopi Robusta Petik Merah",
                kategori: "pertanian",
                labelKategori: "Hasil Pertanian",
                harga: "Rp 45.000 / 250gr",
                pemilik: "Kopi Lereng Karangrejo (RT 07)",
                wa: "6281227894510",
                deskripsi: "Biji kopi robusta pilihan yang ditanam pada ketinggian 600 mdpl, dipetik merah sempurna dan disangrai medium-dark sehingga menghasilkan cita rasa cokelat dan rempah yang kuat.",
                gambar: "https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=800&q=80"
            },
            {
                id: 5,
                nama: "Wedang Uwuh Komplit Kering",
                kategori: "kuliner",
                labelKategori: "Kuliner Tradisional",
                harga: "Rp 20.000 / Isi 10",
                pemilik: "Omah Rempah Bu Hartini (RT 02)",
                wa: "6281227894510",
                deskripsi: "Minuman herbal tradisional kaya antioksidan dari racikan kayu secang, jahe emprit kering, daun pala, cengkih, kayu manis, dan gula batu asli.",
                gambar: "https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=800&q=80"
            },
            {
                id: 6,
                nama: "Batik Tulis Motif Daun Menoreh",
                kategori: "kerajinan",
                labelKategori: "Kerajinan Tangan",
                harga: "Rp 275.000 / Lembar",
                pemilik: "Paguyuban Batik Sekar Arum (RT 04)",
                wa: "6281227894510",
                deskripsi: "Kain batik tulis katun primisima dengan pewarnaan alam dari kulit kayu mahoni dan daun indigo, mengangkat motif flora khas perbukitan Karangrejo.",
                gambar: "https://images.unsplash.com/photo-1528459801416-a9e53bbf4e17?auto=format&fit=crop&w=800&q=80"
            }
        ];

        // Data Galeri Padukuhan
        const galeriData = [
            {
                id: 1,
                judul: "Pagi di Terasering Karangrejo",
                deskripsi: "Hamparan sawah hijau berlatar perbukitan saat matahari terbit.",
                kategori: "alam",
                labelKategori: "Panorama Alam",
                gambar: "https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80"
            },
            {
                id: 2,
                judul: "Gotong Royong Perbaikan Jalan",
                deskripsi: "Kebersamaan warga RW 01 dan RW 02 bahu-membahu merawat fasilitas lingkungan.",
                kategori: "warga",
                labelKategori: "Kegiatan Warga",
                gambar: "https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80"
            },
            {
                id: 3,
                judul: "Panen Raya Padi Organik",
                deskripsi: "Kelompok tani memanen hasil pertanian ramah lingkungan di lahan bengkok padukuhan.",
                kategori: "warga",
                labelKategori: "Kegiatan Warga",
                gambar: "https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=900&q=80"
            },
            {
                id: 4,
                judul: "Aliran Mata Air Sendang Tirta",
                deskripsi: "Sumber mata air alami yang menjadi penopang irigasi dan air bersih masyarakat.",
                kategori: "alam",
                labelKategori: "Panorama Alam",
                gambar: "https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=900&q=80"
            },
            {
                id: 5,
                judul: "Produksi Kerajinan Anyaman Bambu",
                deskripsi: "Pengrajin lokal merangkai bilah bambu menjadi produk bernilai ekonomi tinggi.",
                kategori: "budaya",
                labelKategori: "Budaya & UMKM",
                gambar: "https://images.unsplash.com/photo-1590736969955-71cc94901144?auto=format&fit=crop&w=900&q=80"
            },
            {
                id: 6,
                judul: "Latihan Karawitan & Seni Tradisi",
                deskripsi: "Pelestarian seni gamelan Jawa oleh generasi muda dan sesepuh di Balai Padukuhan.",
                kategori: "budaya",
                labelKategori: "Budaya & UMKM",
                gambar: "https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=900&q=80"
            }
        ];

        // Inisialisasi saat DOM siap
        document.addEventListener('DOMContentLoaded', () => {
            // Aktifkan Ikon Lucide
            lucide.createIcons();

            // Render awal UMKM & Galeri
            renderUMKM('semua');
            renderGaleri('semua');

            // Setup Mobile Menu Toggle
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('menu-icon-open');
            const iconClose = document.getElementById('menu-icon-close');
            const mobileLinks = document.querySelectorAll('.mobile-nav-link');

            function toggleMobileMenu() {
                const isHidden = mobileMenu.classList.contains('hidden');
                if (isHidden) {
                    mobileMenu.classList.remove('hidden');
                    iconOpen.classList.add('hidden');
                    iconClose.classList.remove('hidden');
                } else {
                    mobileMenu.classList.add('hidden');
                    iconOpen.classList.remove('hidden');
                    iconClose.classList.add('hidden');
                }
            }

            mobileBtn.addEventListener('click', toggleMobileMenu);
            mobileLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (!mobileMenu.classList.contains('hidden')) {
                        toggleMobileMenu();
                    }
                });
            });

            // Filter UMKM
            const umkmFilterBtns = document.querySelectorAll('.umkm-filter-btn');
            umkmFilterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    umkmFilterBtns.forEach(b => {
                        b.classList.remove('bg-emerald-900', 'text-stone-50', 'font-semibold');
                        b.classList.add('bg-white', 'text-stone-700', 'font-medium', 'border', 'border-stone-200');
                    });
                    btn.classList.remove('bg-white', 'text-stone-700', 'font-medium', 'border', 'border-stone-200');
                    btn.classList.add('bg-emerald-900', 'text-stone-50', 'font-semibold');

                    const kategori = btn.getAttribute('data-filter');
                    renderUMKM(kategori);
                });
            });

            // Filter Galeri
            const galeriFilterBtns = document.querySelectorAll('.galeri-filter-btn');
            galeriFilterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    galeriFilterBtns.forEach(b => {
                        b.classList.remove('bg-emerald-900', 'text-stone-50', 'font-semibold');
                        b.classList.add('bg-stone-100', 'text-stone-700', 'font-medium');
                    });
                    btn.classList.remove('bg-stone-100', 'text-stone-700', 'font-medium');
                    btn.classList.add('bg-emerald-900', 'text-stone-50', 'font-semibold');

                    const kategori = btn.getAttribute('data-gallery-filter');
                    renderGaleri(kategori);
                });
            });

            // Tutup Modal UMKM
            const umkmModal = document.getElementById('umkm-modal');
            document.getElementById('close-umkm-modal').addEventListener('click', () => closeModal(umkmModal));
            document.getElementById('close-umkm-modal-btn').addEventListener('click', () => closeModal(umkmModal));
            umkmModal.addEventListener('click', (e) => {
                if (e.target === umkmModal) closeModal(umkmModal);
            });

            // Tutup Lightbox Galeri
            const lightboxModal = document.getElementById('lightbox-modal');
            document.getElementById('close-lightbox').addEventListener('click', () => closeModal(lightboxModal));
            lightboxModal.addEventListener('click', (e) => {
                if (e.target === lightboxModal) closeModal(lightboxModal);
            });

            // Highlight Navigasi Aktif saat Scroll
            const sections = document.querySelectorAll('section[id]');
            const navItems = document.querySelectorAll('.nav-item');

            window.addEventListener('scroll', () => {
                let current = '';
                const scrollPos = window.scrollY + 140;

                sections.forEach(section => {
                    const top = section.offsetTop;
                    const height = section.offsetHeight;
                    if (scrollPos >= top && scrollPos < top + height) {
                        current = section.getAttribute('id');
                    }
                });

                navItems.forEach(item => {
                    item.classList.remove('nav-link-active');
                    if (item.getAttribute('href') === `#${current}`) {
                        item.classList.add('nav-link-active');
                    }
                });
            });
        });

        // Fungsi Render Kartu UMKM
        function renderUMKM(filter) {
            const grid = document.getElementById('umkm-grid');
            const filtered = filter === 'semua' ? umkmData : umkmData.filter(item => item.kategori === filter);

            grid.innerHTML = filtered.map(item => {
                const pesanWA = encodeURIComponent(`Halo, saya tertarik dengan produk UMKM "${item.nama}" dari Padukuhan Karangrejo. Apakah stok masih tersedia?`);
                return `
                    <article class="bg-white rounded-2xl overflow-hidden border border-stone-200/80 flex flex-col justify-between card-hover">
                        <div>
                            <div class="relative aspect-[16/10] bg-stone-200 overflow-hidden">
                                <img
                                    src="${item.gambar}"
                                    alt="${item.nama}"
                                    class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                                    onerror="this.src='https://placehold.co/600x400/064e3b/fafaf9?text=${encodeURIComponent(item.nama)}'"
                                >
                                <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-lg bg-stone-900/75 backdrop-blur-sm text-stone-50 text-xs font-medium">
                                    ${item.labelKategori}
                                </span>
                            </div>
                            <div class="p-6">
                                <div class="flex items-start justify-between gap-2 mb-1.5">
                                    <h3 class="font-serif text-xl font-bold text-emerald-950 leading-snug">${item.nama}</h3>
                                </div>
                                <p class="text-base font-bold text-amber-700 mb-3">${item.harga}</p>
                                <p class="text-sm text-stone-600 line-clamp-2 leading-relaxed mb-4">
                                    ${item.deskripsi}
                                </p>
                                <div class="flex items-center gap-2 text-xs text-stone-500 pt-3 border-t border-stone-100">
                                    <i data-lucide="user-check" class="w-3.5 h-3.5 text-emerald-800 shrink-0"></i>
                                    <span class="truncate">${item.pemilik}</span>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-2 flex items-center gap-2.5">
                            <a href="https://wa.me/${item.wa}?text=${pesanWA}" target="_blank" rel="noopener noreferrer" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-900 text-stone-50 text-xs sm:text-sm font-semibold hover:bg-emerald-950 transition-colors">
                                <i data-lucide="message-circle" class="w-4 h-4 text-amber-400"></i>
                                <span>Hubungi WhatsApp</span>
                            </a>
                            <button onclick="openUmkmModal(${item.id})" class="px-3.5 py-2.5 rounded-xl border border-stone-200 text-stone-700 hover:border-amber-600 hover:text-amber-700 text-xs sm:text-sm font-medium transition-colors" title="Lihat Detail Produk">
                                Detail
                            </button>
                        </div>
                    </article>
                `;
            }).join('');

            lucide.createIcons();
        }

        // Fungsi Buka Modal Detail UMKM
        function openUmkmModal(id) {
            const item = umkmData.find(u => u.id === id);
            if (!item) return;

            const modal = document.getElementById('umkm-modal');
            document.getElementById('modal-umkm-img').src = item.gambar;
            document.getElementById('modal-umkm-cat').textContent = item.labelKategori;
            document.getElementById('modal-umkm-title').textContent = item.nama;
            document.getElementById('modal-umkm-price').textContent = item.harga;
            document.getElementById('modal-umkm-owner').innerHTML = `<i data-lucide="store" class="w-4 h-4 text-emerald-800"></i> Diproduksi oleh: ${item.pemilik}`;
            document.getElementById('modal-umkm-desc').textContent = item.deskripsi;

            const pesanWA = encodeURIComponent(`Halo, saya ingin memesan produk UMKM "${item.nama}" (${item.harga}) dari Padukuhan Karangrejo.`);
            document.getElementById('modal-umkm-wa').href = `https://wa.me/${item.wa}?text=${pesanWA}`;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            lucide.createIcons();
        }

        // Fungsi Render Galeri
        function renderGaleri(filter) {
            const grid = document.getElementById('galeri-grid');
            const filtered = filter === 'semua' ? galeriData : galeriData.filter(item => item.kategori === filter);

            grid.innerHTML = filtered.map(item => `
                <div onclick="openLightbox(${item.id})" class="group relative rounded-2xl overflow-hidden aspect-[4/3] bg-stone-200 cursor-pointer border border-stone-200/80 shadow-sm">
                    <img
                        src="${item.gambar}"
                        alt="${item.judul}"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        onerror="this.src='https://placehold.co/800x600/064e3b/fafaf9?text=${encodeURIComponent(item.judul)}'"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/85 via-emerald-950/20 to-transparent opacity-80 group-hover:opacity-95 transition-opacity"></div>
                    <div class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/90 text-emerald-950 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-sm">
                        <i data-lucide="maximize-2" class="w-4 h-4"></i>
                    </div>
                    <div class="absolute bottom-4 left-4 right-4 text-stone-50">
                        <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-amber-300 mb-1">${item.labelKategori}</span>
                        <h3 class="font-serif text-lg font-bold leading-snug">${item.judul}</h3>
                    </div>
                </div>
            `).join('');

            lucide.createIcons();
        }

        // Fungsi Buka Lightbox Galeri
        function openLightbox(id) {
            const item = galeriData.find(g => g.id === id);
            if (!item) return;

            const modal = document.getElementById('lightbox-modal');
            document.getElementById('lightbox-img').src = item.gambar;
            document.getElementById('lightbox-title').textContent = item.judul;
            document.getElementById('lightbox-caption').textContent = item.deskripsi;
            document.getElementById('lightbox-category').textContent = item.labelKategori;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        // Fungsi Tutup Modal
        function closeModal(modalElement) {
            modalElement.classList.add('hidden');
            modalElement.classList.remove('flex');
        }
    </script>
</body>
</html>
