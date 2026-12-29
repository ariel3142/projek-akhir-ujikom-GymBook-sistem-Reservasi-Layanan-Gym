<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi input saat Admin menambahkan layanan gym baru.
 */
class StoreServiceRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berwenang membuat request ini.
     *
     * @return bool True jika pengguna adalah admin.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi untuk penambahan layanan gym baru.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['class', 'personal_trainer', 'facility'])],
            'instructor' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:480'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Pesan kesalahan validasi dalam bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama layanan wajib diisi.',
            'name.max' => 'Nama layanan maksimal 120 karakter.',
            'category.required' => 'Kategori layanan wajib dipilih.',
            'category.in' => 'Kategori layanan tidak valid.',
            'instructor.required' => 'Nama instruktur atau penanggung jawab wajib diisi.',
            'description.required' => 'Deskripsi layanan wajib diisi.',
            'description.min' => 'Deskripsi layanan minimal 10 karakter.',
            'price.required' => 'Harga layanan wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga tidak boleh bernilai negatif.',
            'capacity.required' => 'Kuota maksimal peserta wajib diisi.',
            'capacity.integer' => 'Kuota harus berupa angka bulat.',
            'capacity.min' => 'Kuota minimal adalah 1 peserta.',
            'duration_minutes.required' => 'Durasi sesi wajib diisi.',
            'duration_minutes.min' => 'Durasi sesi minimal 15 menit.',
            'duration_minutes.max' => 'Durasi sesi maksimal 480 menit (8 jam).',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
