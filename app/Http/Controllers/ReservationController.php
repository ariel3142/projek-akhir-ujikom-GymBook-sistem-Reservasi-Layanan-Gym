<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\GymService;
use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

/**
 * Controller untuk mengelola proses reservasi layanan gym oleh Member,
 * termasuk riwayat pemesanan dan cetak bukti reservasi PDF (dompdf).
 */
class ReservationController extends Controller
{
    /**
     * Menampilkan daftar riwayat reservasi milik Member yang sedang login.
     *
     * @param  Request  $request  Request HTTP saat ini.
     * @return View Halaman riwayat reservasi user.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();

        $reservations = $request->user()
            ->reservations()
            ->with('gymService')
            ->when(
                array_key_exists($statusFilter, Reservation::STATUS_LABELS),
                fn ($query) => $query->where('status', $statusFilter)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statuses = Reservation::STATUS_LABELS;

        return view('reservations.index', compact('reservations', 'statuses', 'statusFilter'));
    }

    /**
     * Menampilkan formulir pemesanan untuk satu layanan gym tertentu.
     *
     * @param  GymService  $service  Layanan gym yang ingin dipesan.
     * @return View|RedirectResponse Halaman form pemesanan atau redirect jika layanan nonaktif.
     */
    public function create(GymService $service): View|RedirectResponse
    {
        if (! $service->is_active) {
            return redirect()
                ->route('services.index')
                ->with('error', 'Maaf, layanan ini sedang tidak tersedia untuk reservasi.');
        }

        $timeSlots = ['07:00', '08:30', '10:00', '13:00', '15:00', '17:00', '19:00'];
        $defaultDate = request('date', now()->addDay()->toDateString());
        $defaultTime = request('time', '09:00');

        return view('reservations.create', compact('service', 'timeSlots', 'defaultDate', 'defaultTime'));
    }

    /**
     * Memvalidasi kuota dan menyimpan data reservasi baru di dalam transaksi database.
     *
     * @param  StoreReservationRequest  $request  Request reservasi yang sudah tervalidasi.
     * @return RedirectResponse|JsonResponse Redirect ke halaman riwayat reservasi atau respons JSON.
     */
    public function store(StoreReservationRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        try {
            $reservation = DB::transaction(function () use ($validated, $request): Reservation {
                // Kunci baris layanan selama transaksi untuk mencegah overbooking bersamaan.
                $service = GymService::whereKey($validated['gym_service_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $service->is_active) {
                    throw new RuntimeException('Layanan yang dipilih saat ini sedang tidak aktif.');
                }

                $remainingQuota = $service->remainingQuota(
                    $validated['reservation_date'],
                    $validated['reservation_time']
                );

                if ($validated['participants'] > $remainingQuota) {
                    $message = $remainingQuota > 0
                        ? "Kuota tidak mencukupi. Sisa kuota pada jadwal tersebut hanya {$remainingQuota} peserta."
                        : 'Mohon maaf, kuota untuk tanggal dan jam tersebut sudah penuh. Silakan pilih jadwal lain.';

                    throw new RuntimeException($message);
                }

                $totalPrice = $service->price * (int) $validated['participants'];

                return Reservation::create([
                    'booking_code' => Reservation::generateBookingCode($validated['reservation_date']),
                    'user_id' => $request->user()->id,
                    'gym_service_id' => $service->id,
                    'reservation_date' => $validated['reservation_date'],
                    'reservation_time' => $validated['reservation_time'].':00',
                    'participants' => (int) $validated['participants'],
                    'total_price' => $totalPrice,
                    'status' => Reservation::STATUS_PENDING,
                    'notes' => $validated['notes'] ?? null,
                ]);
            });
        } catch (RuntimeException $exception) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $exception->getMessage(),
                ], 422);
            }

            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        $successMessage = "Reservasi {$reservation->booking_code} berhasil dibuat! Silakan tunggu konfirmasi Admin atau unduh bukti PDF.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'redirect' => route('reservations.index'),
            ], 201);
        }

        return redirect()
            ->route('reservations.index')
            ->with('success', $successMessage);
    }

    /**
     * Menghasilkan dan mengunduh bukti reservasi dalam format PDF menggunakan dompdf.
     * Hanya pemilik reservasi atau Administrator yang diizinkan mengunduh tiket ini.
     *
     * @param  Request  $request  Request HTTP saat ini.
     * @param  Reservation  $reservation  Data reservasi yang akan dicetak.
     * @return Response File PDF yang dikirim sebagai unduhan browser.
     */
    public function downloadPdf(Request $request, Reservation $reservation): Response
    {
        $user = $request->user();

        if (! $user->isAdmin() && $reservation->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengunduh bukti reservasi ini.');
        }

        $reservation->load(['user', 'gymService']);

        $pdf = Pdf::loadView('reservations.pdf', compact('reservation'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("bukti-reservasi-{$reservation->booking_code}.pdf");
    }
}
