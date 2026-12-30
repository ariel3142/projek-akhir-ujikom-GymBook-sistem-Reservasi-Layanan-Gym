<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GymBook — Sistem Reservasi Layanan Gym')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <nav class="navbar-public" id="siteNavbar" aria-label="Navigasi utama">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6.5 6.5v11M17.5 6.5v11M4 9v6M20 9v6M6.5 12h11"/>
                    </svg>
                </span>
                <span>Gym<span class="accent">Book</span></span>
            </a>

            <button type="button" class="mobile-toggle" aria-label="Buka menu navigasi" onclick="document.getElementById('siteNavbar').classList.toggle('open')">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="4" y1="7" x2="20" y2="7"/>
                    <line x1="4" y1="12" x2="20" y2="12"/>
                    <line x1="4" y1="17" x2="20" y2="17"/>
                </svg>
            </button>

            <nav class="nav-links" aria-label="Tautan cepat">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">Layanan</a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('reservations.index') }}" class="nav-link {{ request()->routeIs('admin.*') || request()->routeIs('reservations.*') ? 'active' : '' }}">
                        {{ auth()->user()->isAdmin() ? 'Dashboard Admin' : 'Riwayat Saya' }}
                    </a>
                @endauth
            </nav>

            <div class="nav-actions">
                @auth
                    <span class="user-pill">
                        <span style="font-size:13px; font-weight:600; color:var(--ink-forest);">{{ auth()->user()->name }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-forest btn-sm">Daftar Member</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="footer-brand">
                        Gym<span class="accent">Book</span>
                    </a>
                    <p class="footer-desc">
                        Sistem reservasi kelas olahraga, personal trainer, dan fasilitas gym di Semarang. Jadwal terpadu, kuota transparan, bukti reservasi instan.
                    </p>
                </div>
                <div class="footer-col">
                    <div class="label">Kontak</div>
                    <a href="tel:081234567890">0812-3456-7890</a>
                    <a href="mailto:hello@gymbook.test">hello@gymbook.test</a>
                    <a href="#">Jl. GymBook No.1, Semarang</a>
                </div>
                <div class="footer-col">
                    <div class="label">Pikiran Cepat</div>
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('services.index') }}">Semua Layanan</a>
                    <a href="{{ route('login') }}">Masuk Admin</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} GymBook — Sistem Reservasi Layanan Gym.</span>
                <span>Proyek Akhir Uji Kompetensi Web Programmer</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const showLerdAlert = (type, title, text) => {
                const cfg = {
                    success: { icon: 'success', confirmButtonColor: '#1E3B2F', title: 'Berhasil' },
                    error: { icon: 'error', confirmButtonColor: '#7A2323', title: 'Terjadi Kesalahan' },
                    warning: { icon: 'warning', confirmButtonColor: '#6B4F1D', title: 'Perhatian' }
                }[type] || { icon: 'info', confirmButtonColor: '#2F5A47', title: 'Informasi' };

                Swal.fire({
                    icon: cfg.icon,
                    title: cfg.title,
                    html: text,
                    confirmButtonColor: cfg.confirmButtonColor,
                    confirmButtonText: 'OK',
                    background: '#ffffff',
                    color: '#0f172a',
                    backdrop: `rgba(30, 59, 47, 0.55)`,
                    allowOutsideClick: false
                });
            };

            const successMessage = @json(session('success'));
            const errorMessage = @json(session('error'));
            const warningMessage = @json(session('warning'));

            if (typeof Swal !== 'undefined') {
                if (successMessage) showLerdAlert('success', 'Berhasil', successMessage);
                else if (errorMessage) showLerdAlert('error', 'Terjadi Kesalahan', errorMessage);
                else if (warningMessage) showLerdAlert('warning', 'Perhatian', warningMessage);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
