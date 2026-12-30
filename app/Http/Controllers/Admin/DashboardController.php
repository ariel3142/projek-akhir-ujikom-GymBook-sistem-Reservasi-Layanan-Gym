<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GymService;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk halaman Dashboard Administrator GymBook.
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan statistik ringkasan gym dan daftar reservasi terbaru
     * dengan dukungan filter status.
     *
     * @param  Request  $request  Request HTTP yang dapat berisi parameter `status`.
     * @return View Halaman Dashboard Admin.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();

        $metrics = [
            'total_services' => GymService::count(),
            'active_services' => GymService::active()->count(),
            'total_members' => User::where('role', User::ROLE_USER)->count(),
            'total_reservations' => Reservation::count(),
            'total_today' => Reservation::whereDate('created_at', today())->count(),
            'confirmed_today' => Reservation::where('status', Reservation::STATUS_CONFIRMED)->whereDate('created_at', today())->count(),
            'pending_reservations' => Reservation::where('status', Reservation::STATUS_PENDING)->count(),
            'confirmed_reservations' => Reservation::where('status', Reservation::STATUS_CONFIRMED)->count(),
            'total_revenue' => (int) Reservation::where('status', Reservation::STATUS_CONFIRMED)->sum('total_price'),
        ];

        $recentReservations = Reservation::with(['user', 'gymService'])
            ->when(
                array_key_exists($statusFilter, Reservation::STATUS_LABELS),
                fn ($query) => $query->where('status', $statusFilter)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statuses = Reservation::STATUS_LABELS;

        return view('admin.dashboard', compact('metrics', 'recentReservations', 'statuses', 'statusFilter'));
    }
}
