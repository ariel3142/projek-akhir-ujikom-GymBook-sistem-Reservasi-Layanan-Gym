<?php

namespace App\Http\Controllers;

use App\Models\GymService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller katalog layanan gym yang dapat diakses oleh pengunjung dan member.
 */
class ServiceController extends Controller
{
    /**
     * Menampilkan daftar layanan gym aktif dengan fitur pencarian dan filter kategori.
     *
     * @param  Request  $request  Request HTTP yang dapat berisi parameter `category` dan `search`.
     * @return View Halaman katalog layanan gym.
     */
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $search = trim($request->string('search')->toString());

        $services = GymService::active()
            ->when(
                array_key_exists($category, GymService::CATEGORIES),
                fn ($query) => $query->where('category', $category)
            )
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('instructor', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = GymService::CATEGORIES;

        return view('services.index', compact('services', 'categories', 'category', 'search'));
    }

    /**
     * Menampilkan halaman detail informasi satu layanan gym beserta ketersediaan kuota.
     *
     * @param  GymService  $service  Instance layanan gym hasil route model binding.
     * @return View Halaman detail layanan.
     */
    public function show(GymService $service): View
    {
        if (! $service->is_active && ! auth()->user()?->isAdmin()) {
            abort(404, 'Layanan gym sedang tidak aktif.');
        }

        // Ambil slot waktu populer untuk membantu user memeriksa sisa kuota hari ini.
        $defaultSlots = ['07:00', '09:00', '11:00', '14:00', '16:30', '19:00'];
        $today = now()->toDateString();
        $slotAvailability = [];

        foreach ($defaultSlots as $slot) {
            $slotAvailability[$slot] = $service->remainingQuota($today, $slot);
        }

        $relatedServices = GymService::active()
            ->where('category', $service->category)
            ->where('id', '!=', $service->id)
            ->take(3)
            ->get();

        return view('services.show', compact('service', 'slotAvailability', 'today', 'relatedServices'));
    }
}
