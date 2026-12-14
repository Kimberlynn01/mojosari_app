<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActivityUpdateRequest extends FormRequest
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
            'activity_category_id' => 'required|exists:activity_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instagram_url' => 'nullable|url|max:255',
            'deleted_images' => 'nullable|array',
            'deleted_images.*' => 'integer|exists:activity_images,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'activity_category_id' => 'kategori',
            'name' => 'nama UMKM',
            'description' => 'deskripsi',
            'instagram_url' => 'URL Instagram',
            'deleted_images' => 'gambar yang dihapus',
            'deleted_images.*' => 'gambar yang dihapus',
        ];
    }
}
