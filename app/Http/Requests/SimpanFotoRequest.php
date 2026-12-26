<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SimpanFotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return ['foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']];
    }

    public function messages(): array
    {
        return [
            'foto.required' => 'Pilih foto dulu.',
            'foto.uploaded' => 'Foto gagal diunggah. Maksimal 2 MB.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}