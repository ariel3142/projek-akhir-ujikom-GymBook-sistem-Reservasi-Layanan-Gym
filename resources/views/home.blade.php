@extends('layouts.public')

@section('title', 'GymBook — Jadwal & Reservasi Layanan Gym')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="hero-eyebrow">Semarang · Open Session</span>
            <h1>Latihan Terjadwal, <br>Tanpa Antre.</h1>
            <p class="hero-lead">
                Pilih sesi latihan yang sesuai target Anda — kelas olahraga, personal trainer, atau fasilitas pemulihan. Kuota dihitung secara real-time sehingga tempat Anda terjamin sebelum check-in.
            </p>
            <div class="hero-cta">
                <a href="{{ route('services.index') }}" class="btn btn-forest btn-lg">Lihat Semua Layanan</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline btn-lg">Daftar Sekarang</a>
                @else
                    <a href="{{ route('reservations.index') }}" class="btn btn-outline btn-lg">Lihat Reservasi Saya</a>
                @endguest
            </div>
        </div>

        <div class="hero-media">
            <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Instruktur guiding member di studio gym">
            <div class="hero-caption">Sesi personal training di GymBook — instruktur bersertifikat memantau setiap gerakan.</div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:24px;">
    <div class="container">
        <div class="ops-list">
            <div class="ops-item">
                <div class="ops-num">01</div>
                <div class="ops-body">
                    <strong>Jam Buka</strong>
                    <span>Senin–Jumat 06.00–22.00 WIB · Sabtu–Minggu 07.00–20.00 WIB</span>
                </div>
            </div>
            <div class="ops-item">
                <div class="ops-num">02</div>
                <div class="ops-body">
                    <strong>Kapasitas Sesi</strong>
                    <span>Dibatasi agar instruktur bisa memandu setiap peserta maksimal</span>
                </div>
            </div>
            <div class="ops-item">
                <div class="ops-num">03</div>
                <div class="ops-body">
                    <strong>Pembatalan</strong>
                    <span>Batalkan minimal 6 jam sebelum jadwal dimulai tanpa biaya</span>
                </div>
            </div>
            <div class="ops-item">
                <div class="ops-num">04</div>
                <div class="ops-body">
                    <strong>Bukti Reservasi</strong>
                    <span>PDF instan tersedia setelah konfirmasi reservasi berhasil</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-eyebrow">Layanan Unggulan</span>
                <h2 class="section-title">Pilihan Sesi Populer Minggu Ini</h2>
            </div>
            <a href="{{ route('services.index') }}" class="btn btn-outline btn-sm">Lihat Semua Layanan &rarr;</a>
        </div>

        @if($featuredServices->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <h3>Belum ada layanan tersedia</h3>
                <p>Silakan tambahkan layanan gym melalui Dashboard Admin.</p>
            </div>
        @else
            <div class="grid-3">
                @foreach($featuredServices as $service)
                    <article class="service-card">
                        <div class="service-media">
                            @if($service->imageUrl())
                                <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}">
                            @else
                                <div style="width:100%;height:100%;background:#2E4A3B;display:flex;align-items:center;justify-content:center;color:rgba(244,234,213,0.4);font-size:12px;">Foto tidak tersedia</div>
                            @endif
                            <span class="badge badge-{{ $service->category }}">{{ $service->categoryLabel() }}</span>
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
                                    {{ $service->duration_minutes }} menit
                                </span>
                            </div>
                            <p class="service-desc">{{ $service->description }}</p>
                            <div class="service-footer">
                                <div class="price-tag">
                                    {{ $service->formattedPrice() }}
                                    <small>per peserta / sesi</small>
                                </div>
                                <a href="{{ route('services.show', $service) }}" class="btn btn-forest btn-sm">Detail &amp; Pesan</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="section" style="padding-top:32px;">
    <div class="container">
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-num">01</div>
                <h3 class="step-title">Pilih Sesi</h3>
                <p class="step-desc">Lihat katalog layanan, pilih instruktur, tanggal, dan jam yang tersedia.</p>
            </div>
            <div class="step-card">
                <div class="step-num">02</div>
                <h3 class="step-title">Konfirmasi Slot</h3>
                <p class="step-desc">Isi jumlah peserta dan catatan, lalu konfirmasi reservasi Anda.</p>
            </div>
            <div class="step-card">
                <div class="step-num">03</div>
                <h3 class="step-title">Check-in di Lokasi</h3>
                <p class="step-desc">Tunjukkan bukti reservasi PDF kepada resepsionis saat tiba di gym.</p>
            </div>
        </div>
    </div>
</section>
@endsection
