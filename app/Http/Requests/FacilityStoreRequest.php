<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FacilityStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "facility_category_id" => 'required|exists:facility_categories,id',
            "name" => 'required|string|max:255',
            "description" => 'nullable|string',
            "address" => 'nullable|string',
            "maps_url" => 'nullable|string',
            'deleted_images' => 'nullable|array',
            'deleted_images.*' => 'integer|exists:facility_images,id',
        ];
    }

    public function attributes(): array
    {
        return [
            "facility_category_id" => 'Kategori Fasilitas',
            "name" => 'Nama Fasilitas',
            "description" => 'Deskripsi Fasilitas',
            "address" => 'Alamat Fasilitas Jika ada!',
            "maps_url" => 'Lokasi Fasilitas Jika ada!',
            'deleted_images' => 'gambar yang dihapus',
            'deleted_images.*' => 'gambar yang dihapus',
        ];
    }

}
