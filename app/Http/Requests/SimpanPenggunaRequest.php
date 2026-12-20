<?php

namespace App\Http\Requests;

use App\Models\Lembaga;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Illuminate\Validation\Rules\Password;

class SimpanPenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peran === 'admin';
    }

    public function rules(): array
    {
        $id = $this->route('pengguna')?->id_pengguna;

        return [
            'nama_pengguna' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('pengguna', 'email')->ignore($id, 'id_pengguna')],
            'peran' => ['required', Rule::in(['admin', 'ormawa', 'bem', 'dpm', 'pembina', 'kemahasiswaan'])],
            'id_lembaga' => ['nullable', 'integer', Rule::exists('lembaga', 'id_lembaga')->where('status_aktif', true)],
            'sandi' => ['nullable', Password::min(8)],
        ];
    }

    // Peran ormawa, bem, dan dpm wajib punya lembaga yang jenisnya cocok.
    public function after(): array
    {
        return [function (Validator $validator) {
            $cocok = ['ormawa' => ['HIMA', 'UKM'], 'bem' => ['BEM'], 'dpm' => ['DPM']];
            $peran = $this->input('peran');

            if (! isset($cocok[$peran])) {
                return;
            }

            $lembaga = $this->filled('id_lembaga') ? Lembaga::find($this->input('id_lembaga')) : null;

            if (! $lembaga || ! in_array($lembaga->jenis_lembaga, $cocok[$peran], true)) {
                $validator->errors()->add('id_lembaga', 'Pilih lembaga yang sesuai dengan peran ini.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'nama_pengguna.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'peran.required' => 'Pilih peran.',
            'peran.in' => 'Peran tidak valid.',
            'id_lembaga.exists' => 'Lembaga tidak ditemukan atau sudah nonaktif.',
            'sandi.min' => 'Kata sandi minimal 8 karakter.',
        ];
    }
}