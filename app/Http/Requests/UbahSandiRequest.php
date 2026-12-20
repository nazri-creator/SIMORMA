<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UbahSandiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peran === 'admin';
    }

    public function rules(): array
    {
        return [
            'sandi_lama' => ['required', 'current_password'],
            'sandi_baru' => ['required', 'confirmed', 'different:sandi_lama', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'sandi_lama.required' => 'Kata sandi saat ini wajib diisi.',
            'sandi_lama.current_password' => 'Kata sandi saat ini salah.',
            'sandi_baru.required' => 'Kata sandi baru wajib diisi.',
            'sandi_baru.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'sandi_baru.different' => 'Kata sandi baru harus berbeda dari yang lama.',
            'sandi_baru.min' => 'Kata sandi baru minimal 8 karakter.',
        ];
    }
}