<?php

namespace App\Http\Requests;

use App\Http\Controllers\Pengelola\FolderController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanFolderRequest extends FormRequest
{
    public function authorize(): bool
    {
       return $this->user() !== null && FolderController::bolehBuat($this->user());
    }

    public function rules(): array
    {
        $jenisTujuan = FolderController::TUJUAN[$this->user()->peran];

        return [
            'nama_folder' => ['required', 'string', 'max:100'],
            'jenis_berkas' => ['required', Rule::in(FolderController::JENIS_BERKAS)],
            'periode' => ['required', 'string', 'max:20'],
            'tanggal_mulai' => ['nullable', 'date'],
            'batas_pengumpulan' => ['required', 'date', Rule::when($this->filled('tanggal_mulai'), ['after_or_equal:tanggal_mulai'])],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'semua' => ['nullable', 'boolean'],
            'tujuan' => ['required_without:semua', 'array'],
            'tujuan.*' => [
                'integer', 'distinct',
                Rule::exists('lembaga', 'id_lembaga')->whereIn('jenis_lembaga', $jenisTujuan)->where('status_aktif', true),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_folder.required' => 'Nama folder wajib diisi.',
            'jenis_berkas.required' => 'Pilih jenis berkas.',
            'jenis_berkas.in' => 'Jenis berkas tidak valid.',
            'periode.required' => 'Periode wajib diisi.',
            'batas_pengumpulan.required' => 'Batas pengumpulan wajib diisi.',
            'batas_pengumpulan.after_or_equal' => 'Batas pengumpulan tidak boleh sebelum tanggal mulai.',
            'tujuan.required_without' => 'Pilih minimal satu lembaga tujuan.',
            'tujuan.*.exists' => 'Ada lembaga tujuan yang tidak valid.',
        ];
    }
}