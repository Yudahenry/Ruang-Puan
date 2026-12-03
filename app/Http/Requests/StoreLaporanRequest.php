<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'pengguna';
    }

    public function rules(): array
    {
        return [
            'jenis_kasus' => [
                'required',
                'string',
                'in:kekerasan_fisik,kekerasan_psikis,kekerasan_seksual,kdrt,kekerasan_online,lainnya',
            ],
            'kronologi' => [
                'required',
                'string',
                'min:5',
            ],
            'tanggal_kejadian' => [
                'required',
                'date',
            ],
            'waktu_kejadian' => [
                'nullable',
                'string',
                'max:50',
            ],
            'provinsi_kode' => [
                'required_without:lokasi_kejadian',
                'nullable',
                'string',
            ],
            'kota_kode' => [
                'required_without:lokasi_kejadian',
                'nullable',
                'string',
            ],
            'kecamatan_kode' => [
                'nullable',
                'string',
            ],
            'alamat_detail' => [
                'required_without:lokasi_kejadian',
                'nullable',
                'string',
                'min:3',
                'max:1000',
            ],
            'lokasi_kejadian' => [
                'required_without:provinsi_kode',
                'nullable',
                'string',
                'max:255',
            ],
            'anonim' => [
                'nullable',
            ],
            'bukti' => [
                'nullable',
                'array',
            ],
            'bukti.*' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf,mp4,mov,doc,docx',
                'max:10240',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_kasus.required' => 'Pilih kategori kasus yang paling sesuai.',
            'jenis_kasus.in' => 'Kategori kasus yang dipilih tidak valid.',
            'kronologi.required' => 'Ceritakan kronologi kejadian yang kamu alami.',
            'kronologi.min' => 'Ceritakan kronologi kejadian lebih jelas.',
            'tanggal_kejadian.required' => 'Tanggal kejadian wajib diisi.',
            'tanggal_kejadian.date' => 'Format tanggal kejadian tidak valid.',
            'provinsi_kode.required' => 'Pilih provinsi lokasi kejadian.',
            'kota_kode.required' => 'Pilih kota atau kabupaten lokasi kejadian.',
            'alamat_detail.required' => 'Tuliskan alamat detail atau patokan lokasi kejadian.',
            'alamat_detail.min' => 'Alamat detail minimal 3 karakter.',
            'lokasi_kejadian.required' => 'Lokasi kejadian wajib diisi.',
            'bukti.*.mimes' => 'Format berkas bukti harus berupa gambar (jpg, png), PDF, dokumen, atau rekaman video/audio.',
            'bukti.*.max' => 'Ukuran berkas bukti maksimal 10MB per berkas.',
            'provinsi_kode.required_without' => 'Pilih provinsi lokasi kejadian.',
'kota_kode.required_without' => 'Pilih kota atau kabupaten lokasi kejadian.',
'alamat_detail.required_without' => 'Tuliskan alamat detail atau patokan lokasi kejadian.',
'lokasi_kejadian.required_without' => 'Lokasi kejadian wajib diisi.',
        ];
    }
}
