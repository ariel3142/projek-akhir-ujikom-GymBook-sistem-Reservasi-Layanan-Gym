<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Controller pengelolaan status reservasi member oleh Administrator.
 */
class ReservationController extends Controller
{
    /**
     * Memperbarui status reservasi member (pending, confirmed, atau cancelled).
     *
     * @param  Request  $request  Request HTTP yang berisi status baru.
     * @param  Reservation  $reservation  Reservasi target yang akan diperbarui.
     * @return RedirectResponse Redirect kembali ke halaman sebelumnya dengan notifikasi.
     */
    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Reservation::STATUS_PENDING,
                Reservation::STATUS_CONFIRMED,
                Reservation::STATUS_CANCELLED,
            ])],
        ], [
            'status.required' => 'Status reservasi wajib dipilih.',
            'status.in' => 'Status reservasi yang dipilih tidak valid.',
        ]);

        $reservation->update([
            'status' => $validated['status'],
        ]);

        $label = $reservation->statusLabel();

        return back()->with(
            'success',
            "Status reservasi {$reservation->booking_code} berhasil diubah menjadi \"{$label}\"."
        );
    }
}
