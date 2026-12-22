<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanRelasiPembinaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peran === 'admin';
    }

    public function rules(): array
    {
        return [
            'lembaga' => ['nullable', 'array'],
            'lembaga.*' => [
                'integer',
                'distinct',
                Rule::exists('lembaga', 'id_lembaga'),
                Rule::unique('pembina_lembaga', 'id_lembaga')->ignore($this->route('pengguna')?->id_pengguna, 'id_pengguna'),
            ],
        ];
    }

        public function messages(): array
        {
            return [
            'lembaga.*.exists' => 'Ada lembaga yang tidak ditemukan.',
            'lembaga.*.unique' => 'Ada lembaga yang sudah punya pembina lain.',
            ];
        }
}
