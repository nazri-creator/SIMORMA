<?php

namespace App\Http\Requests;

use App\Models\Proker;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SimpanProkerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->id_lembaga !== null;
    }

    public function rules(): array
    {
        return [
            'judul_proker' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'jenis_proker' => ['nullable', Rule::in(array_keys(Proker::JENIS))],
            'tanggal_pelaksanaan' => ['required', 'date'],
            'anggaran' => ['nullable', 'numeric', 'min:0', 'max:9999999999999'],
            'penanggung_jawab' => ['required', 'string', 'max:100'],
            'jumlah_peserta' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'status' => ['required', Rule::in(array_keys(Proker::STATUS))],
        ];
    }

    // Tidak bisa Selesai sebelum semua bukti wajib diterima.
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->input('status') !== 'selesai') {
                return;
            }

            $proker = $this->route('proker');

            if (! $proker || ! $proker->buktiWajibLengkap()) {
                $validator->errors()->add('status', 'Proker hanya bisa Selesai setelah semua bukti wajib diterima BEM.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'judul_proker.required' => 'Nama program kerja wajib diisi.',
            'judul_proker.max' => 'Nama program kerja maksimal 150 karakter.',
            'tanggal_pelaksanaan.required' => 'Tanggal pelaksanaan wajib diisi.',
            'tanggal_pelaksanaan.date' => 'Format tanggal tidak valid.',
            'anggaran.numeric' => 'Anggaran harus berupa angka.',
            'penanggung_jawab.required' => 'Penanggung jawab wajib diisi.',
            'jumlah_peserta.integer' => 'Jumlah peserta harus berupa angka bulat.',
            'status.required' => 'Pilih status.',
            'status.in' => 'Status tidak valid.',
            'jenis_proker.in' => 'Jenis proker tidak valid.',
        ];
    }
}