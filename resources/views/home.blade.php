@extends('layouts.app')

@section('title', 'GymBook — Reservasi Kelas, Personal Trainer & Fasilitas Gym')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="badge badge-dark">Sistem Reservasi Layanan Gym</span>
            <h1>Latihan Lebih Terjadwal, <span class="highlight">Tanpa Antre</span> di GymBook.</h1>
            <p class="hero-lead">
                Pesan kelas olahraga favorit, jadwalkan sesi eksklusif bersama personal trainer bersertifikat, atau akses fasilitas pemulihan otot hanya dalam beberapa klik.
            </p>
            <div class="hero-cta">
                <a href="{{ route('services.index') }}" class="btn btn-primary btn-lg">Jelajahi Layanan</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Daftar Member Gratis</a>
                @else
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('reservations.index') }}" class="btn btn-outline-light btn-lg">
                        {{ auth()->user()->isAdmin() ? 'Buka Dashboard Admin' : 'Lihat Reservasi Saya' }}
                    </a>
                @endguest
            </div>

            <div class="hero-stats">
                <div>
                    <div class="hero-stat-value">{{ $stats['services'] }}+</div>
                    <div class="hero-stat-label">Layanan Aktif</div>
                </div>
                <div>
                    <div class="hero-stat-value">{{ $stats['members'] }}+</div>
                    <div class="hero-stat-label">Member Terdaftar</div>
                </div>
                <div>
                    <div class="hero-stat-value">{{ $stats['reservations'] }}+</div>
                    <div class="hero-stat-label">Sesi Terjadwal</div>
                </div>
            </div>
        </div>

        <aside class="hero-card">
            <h3>Cara Mudah Reservasi</h3>
            <div class="hero-step">
                <div class="hero-step-num">1</div>
                <div>
                    <div class="hero-step-title">Pilih Layanan Gym</div>
                    <div class="hero-step-desc">Bandingkan jadwal, durasi, instruktur, dan harga transparan.</div>
                </div>
            </div>
            <div class="hero-step">
                <div class="hero-step-num">2</div>
                <div>
                    <div class="hero-step-title">Tentukan Tanggal &amp; Jam</div>
                    <div class="hero-step-desc">Kuota sesi dihitung otomatis untuk mencegah bentrok jadwal.</div>
                </div>
            </div>
            <div class="hero-step">
                <div class="hero-step-num">3</div>
                <div>
                    <div class="hero-step-title">Unduh Bukti Reservasi PDF</div>
                    <div class="hero-step-desc">Tunjukkan e-ticket berkode booking unik saat tiba di studio.</div>
                </div>
            </div>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-eyebrow">Keunggulan Kami</span>
                <h2 class="section-title">Mengapa Berlatih Bersama GymBook?</h2>
            </div>
        </div>

        <div class="grid-3">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <h3>Penjadwalan Real-Time</h3>
                <p>Sisa kuota tiap sesi otomatis diperbarui sehingga Anda dapat memastikan tempat tersedia sebelum datang.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <h3>Instruktur Bersertifikat</h3>
                <p>Didampingi pelatih profesional yang berpengalaman di bidang yoga, HIIT, kekuatan otot, dan pemulihan.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="8" y1="13" x2="16" y2="13"/>
                        <line x1="8" y1="17" x2="13" y2="17"/>
                    </svg>
                </div>
                <h3>Bukti Reservasi PDF Instan</h3>
                <p>Setiap pemesanan dilengkapi kode booking unik dan bukti digital berformat PDF yang siap diunduh kapan saja.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:16px;">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-eyebrow">Layanan Unggulan</span>
                <h2 class="section-title">Pilihan Kelas &amp; Fasilitas Populer</h2>
            </div>
            <a href="{{ route('services.index') }}" class="btn btn-outline">Lihat Semua Layanan &rarr;</a>
        </div>

        @if($featuredServices->isEmpty())
            <div class="card empty-state">
                <h3>Belum ada layanan yang tersedia</h3>
                <p>Silakan tambahkan layanan gym melalui Dashboard Admin.</p>
            </div>
        @else
            <div class="grid-3">
                @foreach($featuredServices as $service)
                    <article class="service-card">
                        <div class="service-media">
                            @if($service->imageUrl())
                                <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}">
                            @endif
                            <span class="badge badge-{{ $service->category }} media-badge">{{ $service->categoryLabel() }}</span>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">{{ $service->name }}</h3>
                            <div class="service-meta">
                                <span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                                    {{ $service->instructor }}
                                </span>
                                <span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                    {{ $service->duration_minutes }} mnt
                                </span>
                                <span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Kuota {{ $service->capacity }}
                                </span>
                            </div>
                            <p class="service-desc">{{ $service->description }}</p>
                            <div class="service-footer">
                                <div class="price-tag">
                                    {{ $service->formattedPrice() }}
                                    <small>per peserta / sesi</small>
                                </div>
                                <a href="{{ route('services.show', $service) }}" class="btn btn-primary btn-sm">Detail &amp; Pesan</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
