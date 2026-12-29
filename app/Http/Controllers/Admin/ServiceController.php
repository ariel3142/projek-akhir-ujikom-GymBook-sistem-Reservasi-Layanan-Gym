<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\GymService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Controller CRUD layanan gym pada panel Administrator.
 */
class ServiceController extends Controller
{
    /**
     * Menampilkan daftar seluruh layanan gym untuk dikelola Admin.
     *
     * @param  Request  $request  Request HTTP yang dapat berisi parameter filter.
     * @return View Halaman daftar layanan gym (Admin).
     */
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $search = trim($request->string('search')->toString());

        $services = GymService::withCount('reservations')
            ->when(
                array_key_exists($category, GymService::CATEGORIES),
                fn ($query) => $query->where('category', $category)
            )
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('instructor', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = GymService::CATEGORIES;

        return view('admin.services.index', compact('services', 'categories', 'category', 'search'));
    }

    /**
     * Menampilkan formulir penambahan layanan gym baru.
     *
     * @return View Halaman form tambah layanan.
     */
    public function create(): View
    {
        $categories = GymService::CATEGORIES;

        return view('admin.services.create', compact('categories'));
    }

    /**
     * Menyimpan layanan gym baru ke dalam database.
     *
     * @param  StoreServiceRequest  $request  Request tambah layanan yang telah tervalidasi.
     * @return RedirectResponse Redirect ke halaman daftar layanan Admin.
     */
    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        GymService::create($data);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan gym baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir perubahan data layanan gym.
     *
     * @param  GymService  $service  Layanan gym yang akan diedit.
     * @return View Halaman form edit layanan.
     */
    public function edit(GymService $service): View
    {
        $categories = GymService::CATEGORIES;

        return view('admin.services.edit', compact('service', 'categories'));
    }

    /**
     * Memperbarui data layanan gym di database termasuk penggantian gambar opsional.
     *
     * @param  UpdateServiceRequest  $request  Request update layanan yang telah tervalidasi.
     * @param  GymService  $service  Layanan gym yang akan diperbarui.
     * @return RedirectResponse Redirect ke halaman daftar layanan Admin.
     */
    public function update(UpdateServiceRequest $request, GymService $service): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($service->image);
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        return redirect()
            ->route('admin.services.index')
            ->with('success', "Layanan \"{$service->name}\" berhasil diperbarui.");
    }

    /**
     * Menghapus layanan gym beserta gambar unggahannya (jika ada).
     *
     * @param  GymService  $service  Layanan gym yang akan dihapus.
     * @return RedirectResponse Redirect ke halaman daftar layanan Admin.
     */
    public function destroy(GymService $service): RedirectResponse
    {
        $serviceName = $service->name;

        $this->deleteUploadedImage($service->image);
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', "Layanan \"{$serviceName}\" berhasil dihapus.");
    }

    /**
     * Menghapus file gambar layanan dari disk public jika berasal dari unggahan user.
     *
     * @param  string|null  $imagePath  Path gambar yang tersimpan pada model.
     */
    private function deleteUploadedImage(?string $imagePath): void
    {
        if (blank($imagePath)) {
            return;
        }

        if (Str::startsWith($imagePath, 'services/') && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
