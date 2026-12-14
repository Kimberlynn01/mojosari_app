<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UmkmUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'umkm_category_id' => 'required|exists:umkm_categories,id',
            'name' => 'required|string|max:255',
            'seller_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'maps_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'phone' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|max:20480',
            'deleted_images' => 'nullable|array',
            'deleted_images.*' => 'integer',
        ];
    }

    public function attributes(): array
    {
        return [
            'umkm_category_id' => 'kategori',
            'name' => 'nama UMKM',
            'seller_name' => 'nama penjual',
            'description' => 'deskripsi',
            'address' => 'alamat',
            'maps_url' => 'URL Google Maps',
            'instagram_url' => 'URL Instagram',
            'phone' => 'no. telepon',
            'images' => 'gambar',
            'images.*' => 'gambar',
            'deleted_images' => 'gambar yang dihapus',
            'deleted_images.*' => 'gambar yang dihapus',
        ];
    }
}
