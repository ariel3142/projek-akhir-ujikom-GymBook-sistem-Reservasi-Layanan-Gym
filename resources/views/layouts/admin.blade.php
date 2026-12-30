<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — GymBook')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6.5 6.5v11M17.5 6.5v11M4 9v6M20 9v6M6.5 12h11"/>
                    </svg>
                </span>
                <span>Gym<span class="accent">Book</span></span>
            </a>

            <div class="sidebar-label">Panel Admin</div>
            <nav class="sidebar-nav" aria-label="Menu Admin">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6.5 6.5v11M17.5 6.5v11M4 9v6M20 9v6M6.5 12h11"/>
                    </svg>
                    <span>Kelola Layanan</span>
                </a>
                <a href="{{ route('admin.services.create') }}" class="sidebar-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <line x1="12" y1="8" x2="12" y2="16"/>
                        <line x1="8" y1="12" x2="16" y2="12"/>
                    </svg>
                    <span>Tambah Layanan</span>
                </a>
            </nav>

            <div class="sidebar-label">Situs Publik</div>
            <nav class="sidebar-nav">
                <a href="{{ route('home') }}" class="sidebar-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>
                    </svg>
                    <span>Lihat Halaman Home</span>
                </a>
                <a href="{{ route('services.index') }}" class="sidebar-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                        <polyline points="15 3 21 3 21 9"/>
                        <line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                    <span>Katalog Layanan</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-block btn-sm">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div>
                    <strong class="font-serif">@yield('page_title', 'Dashboard Admin')</strong>
                </div>
                <div style="display:flex; align-items:center; gap:12px;">
                    <span style="display:inline-flex; align-items:center; gap:8px; padding:6px 12px; background:rgba(244,234,213,0.15); border:1px solid rgba(244,234,213,0.3); border-radius:12px;">
                        <span style="width:26px;height:26px;border-radius:50%;background:#a7d2a3;color:#162e24;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span style="font-size:13px; font-weight:600; color:var(--ink-forest);">{{ auth()->user()->name }}</span>
                    </span>
                </div>
            </header>

            <div class="admin-content">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const showAdminAlert = (type, title, text) => {
                const cfg = {
                    success: { icon: 'success', confirmButtonColor: '#1E3B2F', title: 'Berhasil' },
                    error: { icon: 'error', confirmButtonColor: '#7A2323', title: 'Gagal' },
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

            if (typeof Swal !== 'undefined') {
                if (successMessage) showAdminAlert('success', 'Berhasil', successMessage);
                else if (errorMessage) showAdminAlert('error', 'Gagal', errorMessage);
            }

            document.querySelectorAll('.js-confirm-delete').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    const itemName = form.getAttribute('data-name') || 'data ini';

                    if (typeof Swal === 'undefined') {
                        if (confirm('Hapus ' + itemName + '?')) form.submit();
                        return;
                    }

                    Swal.fire({
                        title: 'Hapus Layanan?',
                        html: 'Anda yakin ingin menghapus <strong>"' + itemName + '"</strong>? Data reservasi terkait juga akan ikut terhapus.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#7A2323',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal',
                        backdrop: `rgba(30, 59, 47, 0.55)`
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
