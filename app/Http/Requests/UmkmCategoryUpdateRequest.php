<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UmkmCategoryUpdateRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('umkm_categories', 'name')->ignore($this->route('id')),
            ],
            'description' => 'required|string|max:255',
        ];
    }
    public function attributes(): array
    {
        return [
            'name' => 'nama kategori',
            'description' => 'isi deskripsi',
        ];
    }
}
