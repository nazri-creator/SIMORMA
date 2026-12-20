<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanLembagaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peran === 'admin';
    }

    public function rules(): array
    {
        $id = $this->route('lembaga')?->id_lembaga;

        return [
            'nama_lembaga' => ['required', 'string', 'max:100', Rule::unique('lembaga', 'nama_lembaga')->ignore($id, 'id_lembaga')],
            'kode' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9-]+$/', Rule::unique('lembaga', 'kode')->ignore($id, 'id_lembaga')],
            'jenis_lembaga' => ['required', Rule::in(['BEM', 'DPM', 'HIMA', 'UKM'])],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lembaga.required' => 'Nama lembaga wajib diisi.',
            'nama_lembaga.max' => 'Nama lembaga maksimal 100 karakter.',
            'nama_lembaga.unique' => 'Nama lembaga sudah terdaftar.',
            'jenis_lembaga.required' => 'Pilih jenis lembaga.',
            'jenis_lembaga.in' => 'Jenis lembaga tidak valid.',
            'kode.required' => 'Kode lembaga wajib diisi.',
            'kode.max' => 'Kode lembaga maksimal 20 karakter.',
            'kode.regex' => 'Kode hanya boleh huruf, angka, dan tanda hubung (contoh: HIMA-TI).',
            'kode.unique' => 'Kode lembaga sudah dipakai.',
        ];
    }
}
