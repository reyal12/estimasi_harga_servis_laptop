<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EstimasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'frekuensi_keluhan' => ['required', 'in:sesekali,beberapa_kali_sehari,hampir_terus_menerus'],
            'usia_laptop' => ['required', 'numeric', 'min:0', 'max:10'],
            'dampak_penggunaan' => ['required', 'in:masih_bisa_dipakai,fungsi_terganggu,tidak_bisa_dipakai'],
        ];
    }

    public function messages(): array
    {
        return [
            'frekuensi_keluhan.required' => 'Frekuensi keluhan wajib dipilih.',
            'frekuensi_keluhan.in' => 'Pilih salah satu frekuensi keluhan yang tersedia.',
            'usia_laptop.required' => 'Usia laptop wajib diisi.',
            'usia_laptop.numeric' => 'Usia laptop harus berupa angka.',
            'usia_laptop.min' => 'Usia laptop minimal 0.',
            'usia_laptop.max' => 'Usia laptop maksimal 10 (jika lebih dari 10 tahun, isi 10).',
            'dampak_penggunaan.required' => 'Dampak pada penggunaan wajib dipilih.',
            'dampak_penggunaan.in' => 'Pilih salah satu dampak penggunaan yang tersedia.',
        ];
    }

    public function attributes(): array
    {
        return [
            'frekuensi_keluhan' => 'Frekuensi Keluhan',
            'usia_laptop' => 'Usia Laptop',
            'dampak_penggunaan' => 'Dampak Penggunaan',
        ];
    }
}
