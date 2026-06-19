<?php

namespace App\Http\Requests;

use App\Models\Kategori;
use App\Rules\KodeBukuFormat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Tugas 1: Validation Rules Advanced — Form Request untuk update buku.
 * Sama seperti StoreBukuRequest, hanya saja unique kode_buku mengabaikan record saat ini.
 */
class UpdateBukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $bukuId = $this->route('buku');

        return [
            'kode_buku'    => ['required', 'string', 'max:20', Rule::unique('buku', 'kode_buku')->ignore($bukuId), new KodeBukuFormat],
            'judul'        => ['required', 'string', 'max:255'],
            'pengarang'    => ['required', 'string', 'max:255'],
            'penerbit'     => ['nullable', 'string', 'max:255'],
            'isbn'         => ['nullable', 'string', 'max:20'],
            'tahun_terbit' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'bahasa'       => ['required', 'string', 'max:50'],
            'kategori_id'  => ['required', 'exists:kategori,id'],
            'harga'        => ['required', 'numeric', 'min:0'],
            'deskripsi'    => ['nullable', 'string'],
            'stok'         => ['required', 'integer', 'min:0'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $kategori = Kategori::find($this->input('kategori_id'));

            if ($kategori && $kategori->nama_kategori === 'Programming'
                && $this->input('bahasa') !== 'Inggris') {
                $validator->errors()->add(
                    'bahasa',
                    'Untuk kategori Programming, bahasa buku harus diisi "Inggris".'
                );
            }

            if ($this->filled('tahun_terbit') && $this->filled('stok')
                && (int) $this->input('tahun_terbit') < 2000
                && (int) $this->input('stok') > 5) {
                $validator->errors()->add(
                    'stok',
                    'Untuk buku terbitan sebelum tahun 2000, stok maksimal adalah 5.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'kode_buku.required'    => 'Kode buku wajib diisi.',
            'kode_buku.unique'      => 'Kode buku sudah digunakan, silakan gunakan kode lain.',
            'kode_buku.max'         => 'Kode buku maksimal 20 karakter.',

            'judul.required'        => 'Judul buku wajib diisi.',
            'judul.max'             => 'Judul buku maksimal 255 karakter.',

            'pengarang.required'    => 'Nama pengarang wajib diisi.',

            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.integer'  => 'Tahun terbit harus berupa angka.',
            'tahun_terbit.min'      => 'Tahun terbit tidak valid.',
            'tahun_terbit.max'      => 'Tahun terbit tidak boleh lebih dari tahun depan.',

            'bahasa.required'       => 'Bahasa buku wajib diisi.',

            'kategori_id.required'  => 'Kategori buku wajib dipilih.',
            'kategori_id.exists'    => 'Kategori yang dipilih tidak valid.',

            'harga.required'        => 'Harga buku wajib diisi.',
            'harga.numeric'         => 'Harga buku harus berupa angka.',
            'harga.min'             => 'Harga buku tidak boleh negatif.',

            'stok.required'         => 'Jumlah stok wajib diisi.',
            'stok.integer'          => 'Jumlah stok harus berupa angka.',
            'stok.min'              => 'Jumlah stok tidak boleh negatif.',
        ];
    }
}
