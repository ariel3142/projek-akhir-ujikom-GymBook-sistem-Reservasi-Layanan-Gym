<?php

namespace App\Http\Controllers;

use App\Models\GymService;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\View\View;

/**
 * Controller untuk menampilkan halaman utama (landing page) GymBook.
 */
class HomeController extends Controller
{
    /**
     * Menampilkan halaman Home berisi hero banner, keunggulan gym,
     * statistik ringkas, dan daftar layanan unggulan.
     *
     * @return View Halaman beranda aplikasi.
     */
    public function index(): View
    {
        $featuredServices = GymService::active()
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'services' => GymService::active()->count(),
            'members' => User::where('role', User::ROLE_USER)->count(),
            'reservations' => Reservation::where('status', '!=', Reservation::STATUS_CANCELLED)->count(),
        ];

        return view('home', compact('featuredServices', 'stats'));
    }
}
