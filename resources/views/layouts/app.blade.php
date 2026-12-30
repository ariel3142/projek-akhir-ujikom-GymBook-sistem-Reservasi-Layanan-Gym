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
    <header class="navbar-public" id="siteNavbar" aria-label="Navigasi utama">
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

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">Layanan Gym</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Dashboard Admin</a>
                    @else
                        <a href="{{ route('reservations.index') }}" class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}">Reservasi Saya</a>
                    @endif
                @endauth
            </nav>

            <div class="nav-actions">
                @auth
                    <span class="user-pill">
                        <span style="font-size:13px; font-weight:600; color:var(--ink-forest);">{{ auth()->user()->name }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar Member</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="brand" style="color:#fff;">
                        <span class="brand-mark" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6.5 6.5v11M17.5 6.5v11M4 9v6M20 9v6M6.5 12h11"/>
                            </svg>
                        </span>
                        <span>Gym<span style="color:#34d399;">Book</span></span>
                    </a>
                    <p class="text-sm mt-2" style="max-width:340px; color:#94a3b8;">
                        Platform reservasi kelas olahraga, sesi personal trainer, dan fasilitas pemulihan gym yang praktis, cepat, dan bebas antre.
                    </p>
                </div>
                <div style="display:flex; gap:40px; flex-wrap:wrap;">
                    <div>
                        <div class="font-semibold" style="color:#fff; margin-bottom:10px; font-size:14px;">Navigasi</div>
                        <div style="display:flex; flex-direction:column; gap:6px; font-size:13.5px;">
                            <a href="{{ route('home') }}">Home</a>
                            <a href="{{ route('services.index') }}">Daftar Layanan</a>
                            <a href="{{ route('services.index', ['category' => 'class']) }}">Kelas Olahraga</a>
                            <a href="{{ route('services.index', ['category' => 'personal_trainer']) }}">Personal Trainer</a>
                        </div>
                    </div>
                    <div>
                        <div class="font-semibold" style="color:#fff; margin-bottom:10px; font-size:14px;">Jam Operasional</div>
                        <div style="font-size:13.5px; line-height:1.8;">
                            Senin – Jumat: 06.00 – 22.00 WIB<br>
                            Sabtu – Minggu: 07.00 – 20.00 WIB
                        </div>
                    </div>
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
                    success: { icon: 'success', confirmButtonColor: '#10b981', title: 'Berhasil' },
                    error: { icon: 'error', confirmButtonColor: '#dc2626', title: 'Terjadi Kesalahan' },
                    warning: { icon: 'warning', confirmButtonColor: '#d97706', title: 'Perhatian' }
                }[type] || { icon: 'info', confirmButtonColor: '#2563eb', title: 'Informasi' };

                Swal.fire({
                    icon: cfg.icon,
                    title: cfg.title,
                    html: text,
                    confirmButtonColor: cfg.confirmButtonColor,
                    confirmButtonText: 'OK',
                    background: '#ffffff',
                    color: '#0f172a',
                    backdrop: `rgba(15, 23, 42, 0.55)`,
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
