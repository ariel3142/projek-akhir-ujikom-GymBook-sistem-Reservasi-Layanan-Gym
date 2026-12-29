<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi input saat Member melakukan reservasi layanan gym.
 */
class StoreReservationRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berwenang membuat request ini.
     *
     * @return bool True jika pengguna sudah login.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Aturan validasi untuk formulir pemesanan layanan gym.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'gym_service_id' => ['required', 'integer', 'exists:gym_services,id'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'participants' => ['required', 'integer', 'min:1', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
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
            'gym_service_id.required' => 'Layanan gym wajib dipilih.',
            'gym_service_id.exists' => 'Layanan gym yang dipilih tidak ditemukan.',
            'reservation_date.required' => 'Tanggal reservasi wajib dipilih.',
            'reservation_date.date' => 'Format tanggal reservasi tidak valid.',
            'reservation_date.after_or_equal' => 'Tanggal reservasi tidak boleh di masa lalu.',
            'reservation_time.required' => 'Jam sesi reservasi wajib dipilih.',
            'reservation_time.date_format' => 'Format jam sesi harus HH:MM (contoh: 09:00).',
            'participants.required' => 'Jumlah peserta wajib diisi.',
            'participants.integer' => 'Jumlah peserta harus berupa angka bulat.',
            'participants.min' => 'Jumlah peserta minimal 1 orang.',
            'participants.max' => 'Jumlah peserta maksimal 20 orang dalam sekali reservasi.',
            'notes.max' => 'Catatan tambahan maksimal 500 karakter.',
        ];
    }
}
