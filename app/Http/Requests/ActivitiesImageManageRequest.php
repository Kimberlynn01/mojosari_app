<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActivitiesImageManageRequest extends FormRequest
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
            'images' => 'nullable|array',
            'images.*' => 'image|max:20480',
            'deleted_images' => 'nullable|array',
            'deleted_images.*' => 'integer',
        ];
    }

    public function attributes(): array
    {
        return [
            'images' => 'gambar',
            'images.*' => 'gambar',
            'deleted_images' => 'gambar yang dihapus',
        ];
    }
}
