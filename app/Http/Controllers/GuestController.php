<?php

namespace App\Http\Controllers;

use App\Models\Activities;
use App\Models\ActivityCategories;
use App\Models\Facilities;
use App\Models\FacilityCategories;
use App\Models\Galleries;
use App\Models\Umkm;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    public function index()
    {
        return view('landing.welcome');
    }

    public function umkm()
    {
        $umkms = Umkm::query()
            ->with(['category', 'images'])
            ->orderBy('name')
            ->get()
            ->map(function (Umkm $umkm): array {
                $image = $umkm->images->first()?->image;

                return [
                    'name' => $umkm->name,
                    'seller_name' => $umkm->seller_name,
                    'category' => $umkm->category?->name,
                    'description' => $umkm->description,
                    'address' => $umkm->address,
                    'image_url' => $this->imageUrl($image),
                    'maps_url' => $this->mapsUrl($umkm),
                    'whatsapp_url' => $this->whatsappUrl($umkm->phone, $umkm->name),
                ];
            });

        $isDemo = $umkms->isEmpty();
        if ($isDemo) {
            $umkms = collect([
                [
                    'name' => 'Contoh Warung Kuliner',
                    'seller_name' => 'Penjual Contoh',
                    'category' => 'Contoh · Kuliner',
                    'description' => 'Kartu dummy untuk pratinjau direktori. Ganti dengan deskripsi usaha sebenarnya.',
                    'address' => 'Alamat contoh, Mojosari',
                    'image_url' => asset('assets/images/product/product-01.jpg'),
                    'maps_url' => $this->demoMapsUrl('Kuliner Mojosari'),
                    'whatsapp_url' => null,
                ],
                [
                    'name' => 'Contoh Toko Kelontong',
                    'seller_name' => 'Penjual Contoh',
                    'category' => 'Contoh · Kebutuhan harian',
                    'description' => 'Kartu dummy untuk pratinjau direktori. Ganti dengan deskripsi usaha sebenarnya.',
                    'address' => 'Alamat contoh, Mojosari',
                    'image_url' => asset('assets/images/product/product-02.jpg'),
                    'maps_url' => $this->demoMapsUrl('Toko kelontong Mojosari'),
                    'whatsapp_url' => null,
                ],
                [
                    'name' => 'Contoh Kerajinan Warga',
                    'seller_name' => 'Penjual Contoh',
                    'category' => 'Contoh · Kerajinan',
                    'description' => 'Kartu dummy untuk pratinjau direktori. Ganti dengan deskripsi usaha sebenarnya.',
                    'address' => 'Alamat contoh, Mojosari',
                    'image_url' => asset('assets/images/product/product-03.jpg'),
                    'maps_url' => $this->demoMapsUrl('Kerajinan Mojosari'),
                    'whatsapp_url' => null,
                ],
            ]);
        }

        return view('landing.umkm', compact('umkms', 'isDemo'));
    }

    public function fasilitas()
    {
        $categories = collect(['Umum', 'Olahraga', 'Kesehatan', 'Pendidikan', 'Ibadah'])
            ->merge(FacilityCategories::query()
                ->orderBy('name')
                ->pluck('name'))
            ->unique(fn (string $category): string => Str::slug($category))
            ->values()
            ->map(fn (string $category): array => [
                'name' => $category,
                'key' => Str::slug($category),
            ]);

        $facilities = Facilities::query()
            ->with(['category', 'images'])
            ->orderBy('name')
            ->get()
            ->map(function (Facilities $facility): array {
                return [
                    'name' => $facility->name,
                    'category' => $facility->category?->name ?: 'Umum',
                    'category_key' => Str::slug($facility->category?->name ?: 'Umum'),
                    'description' => $facility->description,
                    'address' => $facility->address,
                    'image_url' => $this->imageUrl($facility->images->first()?->image),
                    'maps_url' => $this->facilityMapsUrl($facility),
                    'is_demo' => false,
                ];
            });

        if ($facilities->isEmpty()) {
            $facilities = collect([
                [
                    'name' => 'Balai Padukuhan Mojosari',
                    'category' => 'Umum',
                    'description' => 'Contoh ruang pelayanan warga dan tempat berlangsungnya pertemuan masyarakat.',
                    'image' => 'balai-padukuhan.svg',
                    'maps_search' => 'Balai Padukuhan Mojosari',
                ],
                [
                    'name' => 'Pos Ronda Warga',
                    'category' => 'Umum',
                    'description' => 'Contoh pos keamanan lingkungan untuk kegiatan ronda dan jaga malam.',
                    'image' => 'pos-ronda.svg',
                    'maps_search' => 'Pos Ronda Mojosari',
                ],
                [
                    'name' => 'Lapangan Olahraga Warga',
                    'category' => 'Olahraga',
                    'description' => 'Contoh ruang terbuka untuk olahraga dan kegiatan bersama warga.',
                    'image' => 'lapangan-olahraga.svg',
                    'maps_search' => 'Lapangan Olahraga Mojosari',
                ],
                [
                    'name' => 'Posyandu Mojosari',
                    'category' => 'Kesehatan',
                    'description' => 'Contoh tempat layanan kesehatan dasar bagi ibu, balita, dan warga.',
                    'image' => 'posyandu.svg',
                    'maps_search' => 'Posyandu Mojosari',
                ],
                [
                    'name' => 'PAUD / TK Mojosari',
                    'category' => 'Pendidikan',
                    'description' => 'Contoh fasilitas pendidikan dan kegiatan belajar anak usia dini.',
                    'image' => 'paud.svg',
                    'maps_search' => 'PAUD TK Mojosari',
                ],
                [
                    'name' => 'Masjid / Musala Mojosari',
                    'category' => 'Ibadah',
                    'description' => 'Contoh tempat ibadah dan kegiatan keagamaan masyarakat.',
                    'image' => 'tempat-ibadah.svg',
                    'maps_search' => 'Masjid Musala Mojosari',
                ],
            ])->map(fn (array $facility): array => [
                'name' => $facility['name'],
                'category' => $facility['category'],
                'category_key' => Str::slug($facility['category']),
                'description' => $facility['description'],
                'address' => null,
                'image_url' => asset('assets/images/facilities/'.$facility['image']),
                'maps_url' => $this->demoMapsUrl($facility['maps_search']),
                'is_demo' => true,
            ]);
        }

        return view('landing.fasilitas', compact('categories', 'facilities'));
    }

    public function kegiatan()
    {
        $categories = collect(['Lingkungan', 'Kemasyarakatan', 'Olahraga', 'Kesehatan', 'Keagamaan', 'Budaya'])
            ->merge(ActivityCategories::query()->orderBy('name')->pluck('name'))
            ->unique(fn (string $category): string => Str::slug($category))
            ->values()
            ->map(fn (string $category): array => [
                'name' => $category,
                'key' => Str::slug($category),
            ]);

        $activities = Activities::query()
            ->with(['category', 'images'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function (Activities $activity): array {
                $category = $activity->category?->name ?: 'Kegiatan warga';

                return [
                    'name' => $activity->name,
                    'category' => $category,
                    'category_key' => Str::slug($category),
                    'description' => $activity->description,
                    'image_url' => $this->imageUrl($activity->images->first()?->image),
                    'is_demo' => false,
                ];
            });

        if ($activities->isEmpty()) {
            $activities = collect([
                [
                    'name' => 'Kerja Bakti Lingkungan',
                    'category' => 'Lingkungan',
                    'description' => 'Contoh kegiatan gotong royong warga untuk menjaga kebersihan dan kenyamanan lingkungan.',
                    'image' => 'photo-1500382017468-9049fed747ef',
                ],
                [
                    'name' => 'Pertemuan Warga',
                    'category' => 'Kemasyarakatan',
                    'description' => 'Contoh ruang berkumpul untuk berbagi informasi dan membahas kegiatan lingkungan.',
                    'image' => 'photo-1528605248644-14dd04022da1',
                ],
                [
                    'name' => 'Senam Sehat Bersama',
                    'category' => 'Olahraga',
                    'description' => 'Contoh aktivitas kebugaran yang dapat dilakukan bersama oleh warga.',
                    'image' => 'photo-1517457373958-b7bdd4587205',
                ],
                [
                    'name' => 'Posyandu Bulanan',
                    'category' => 'Kesehatan',
                    'description' => 'Contoh layanan kesehatan bagi ibu, balita, dan warga di lingkungan padukuhan.',
                    'image' => 'photo-1556761175-b413da4baf72',
                ],
                [
                    'name' => 'Pengajian dan Doa Bersama',
                    'category' => 'Keagamaan',
                    'description' => 'Contoh kegiatan keagamaan dan kebersamaan masyarakat.',
                    'image' => 'photo-1511632765486-a01980e01a18',
                ],
                [
                    'name' => 'Perayaan Hari Kemerdekaan',
                    'category' => 'Budaya',
                    'description' => 'Contoh perayaan dan kegiatan budaya untuk mempererat kebersamaan warga.',
                    'image' => 'photo-1470770841072-f978cf4d019e',
                ],
            ])->map(fn (array $activity): array => [
                'name' => $activity['name'],
                'category' => $activity['category'],
                'category_key' => Str::slug($activity['category']),
                'description' => $activity['description'],
                'image_url' => "https://images.unsplash.com/{$activity['image']}?auto=format&fit=crop&w=1000&q=80",
                'is_demo' => true,
            ]);
        }

        return view('landing.kegiatan', compact('categories', 'activities'));
    }

    public function galeri()
    {
        $galleries = Galleries::query()
            ->orderByDesc('event_date')
            ->orderBy('title')
            ->get()
            ->map(fn (Galleries $gallery): array => [
                'title' => $gallery->title,
                'description' => $gallery->description,
                'image_url' => $this->imageUrl($gallery->image),
                'event_date' => $gallery->event_date,
                'is_demo' => false,
            ]);

        if ($galleries->isEmpty()) {
            $galleries = collect([
                [
                    'title' => 'Suasana alam',
                    'description' => 'Ilustrasi pemandangan alam dan ruang terbuka.',
                    'image' => 'photo-1500382017468-9049fed747ef',
                ],
                [
                    'title' => 'Kebersamaan warga',
                    'description' => 'Ilustrasi momen berkumpul dan berbagi cerita.',
                    'image' => 'photo-1528605248644-14dd04022da1',
                ],
                [
                    'title' => 'Aktivitas lokal',
                    'description' => 'Ilustrasi kegiatan dan karya masyarakat.',
                    'image' => 'photo-1556761175-b413da4baf72',
                ],
                [
                    'title' => 'Kegiatan masyarakat',
                    'description' => 'Ilustrasi aktivitas dan kebersamaan warga.',
                    'image' => 'photo-1517457373958-b7bdd4587205',
                ],
                [
                    'title' => 'Ruang terbuka',
                    'description' => 'Ilustrasi lanskap alam di sekitar permukiman.',
                    'image' => 'photo-1470770841072-f978cf4d019e',
                ],
                [
                    'title' => 'Cerita warga',
                    'description' => 'Ilustrasi interaksi dan kegiatan komunitas.',
                    'image' => 'photo-1511632765486-a01980e01a18',
                ],
            ])->map(fn (array $gallery): array => [
                'title' => $gallery['title'],
                'description' => $gallery['description'],
                'image_url' => "https://images.unsplash.com/{$gallery['image']}?auto=format&fit=crop&w=1000&q=80",
                'event_date' => null,
                'is_demo' => true,
            ]);
        }

        return view('landing.galeri', compact('galleries'));
    }

    private function mapsUrl(Umkm $umkm): string
    {
        $url = trim((string) $umkm->maps_url);
        if ($this->isHttpUrl($url)) {
            return $url;
        }

        $query = implode(', ', array_filter([
            $umkm->name,
            $umkm->address,
            'Mojosari, Hargosari, Tanjungsari, Gunungkidul',
        ]));

        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query);
    }

    private function facilityMapsUrl(Facilities $facility): string
    {
        $url = trim((string) $facility->maps_url);
        if ($this->isHttpUrl($url)) {
            return $url;
        }

        $query = implode(', ', array_filter([
            $facility->name,
            $facility->address,
            'Mojosari, Hargosari, Tanjungsari, Gunungkidul',
        ]));

        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query);
    }

    private function demoMapsUrl(string $search): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode(
            "{$search}, Hargosari, Tanjungsari, Gunungkidul"
        );
    }

    private function whatsappUrl(?string $phone, string $businessName): ?string
    {
        $number = preg_replace('/\D+/', '', $phone ?? '') ?? '';
        if ($number === '') {
            return null;
        }

        if (str_starts_with($number, '00')) {
            $number = substr($number, 2);
        } elseif (str_starts_with($number, '0') || str_starts_with($number, '8')) {
            $number = '62'.substr($number, str_starts_with($number, '0') ? 1 : 0);
        }

        if (strlen($number) < 9 || strlen($number) > 15) {
            return null;
        }

        $message = rawurlencode("Halo, saya ingin bertanya tentang {$businessName}.");

        return "https://wa.me/{$number}?text={$message}";
    }

    private function imageUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return null;
        }

        if ($this->isHttpUrl($path)) {
            return $path;
        }

        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $path)) {
            return null;
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    private function isHttpUrl(string $url): bool
    {
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        return in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
    }
}
