<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware khusus untuk memastikan hanya pengguna dengan peran Admin
 * yang dapat mengakses rute panel administrasi (/admin/*).
 */
class EnsureUserIsAdmin
{
    /**
     * Menangani request masuk dan memverifikasi hak akses Admin.
     *
     * @param  Request  $request  Request HTTP saat ini.
     * @param  Closure(Request): (Response)  $next  Handler middleware berikutnya.
     * @return Response Response lanjutan atau redirect/403 jika ditolak.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman Admin.');
        }

        if (! $user->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh Administrator.');
        }

        return $next($request);
    }
}
