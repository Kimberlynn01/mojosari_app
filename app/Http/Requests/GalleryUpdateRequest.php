<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GalleryUpdateRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'required|filled|string',
            'event_date' => 'required|date',
            'images' => 'nullable|array',
            'images.*' => 'image|max:20480',
            'deleted_images' => 'nullable|array',
            'deleted_images.*' => 'integer',
        ];
    }

    public function attributes()
    {
        return [
            'title' => 'Nama Gambar dibutuhkan',
            'description' => 'Nama Deskripsi dibutuhkan',
            'event_date' => 'Tanggal Event/Acara dibutuhkan',
            'images' => 'nullable|array',
            'images.*' => 'image|max:20480',
            'deleted_images' => 'nullable|array',
            'deleted_images.*' => 'integer',
        ];
    }
}
