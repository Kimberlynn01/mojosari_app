<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UmkmStoreRequest extends FormRequest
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
            'phone' => 'nullable|string|max:20',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:20480',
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
            'phone' => 'No. telepon harus berupa angka 8-15 digit.',
            'images' => 'gambar',
            'images.*' => 'gambar',
        ];
    }
    public function messages(): array
    {
        return [
            'phone.regex' => 'No. telepon harus berupa angka 8-15 digit.',

        ];
    }
}
