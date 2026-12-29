@extends('layouts.app')

@section('title', $service->name.' — GymBook')

@section('content')
<div class="page-header">
    <div class="container">
        <a href="{{ route('services.index') }}" class="text-sm text-muted">&larr; Kembali ke Daftar Layanan</a>
        <div class="mt-2" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <span class="badge badge-{{ $service->category }}">{{ $service->categoryLabel() }}</span>
            @unless($service->is_active)
                <span class="badge badge-inactive">Sedang Nonaktif</span>
            @endunless
        </div>
        <h1 class="mt-2">{{ $service->name }}</h1>
    </div>
</div>

<section class="section" style="padding-top:32px;">
    <div class="container">
        <div class="detail-grid">
            <div>
                <div class="detail-banner">
                    @if($service->imageUrl())
                        <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}">
                    @endif
                </div>

                <div class="card">
                    <div class="card-body">
                        <h2 style="font-size:20px; margin-bottom:12px;">Tentang Layanan</h2>
                        <p style="margin:0; color:var(--ink-soft); white-space:pre-line;">{{ $service->description }}</p>

                        <h3 style="font-size:17px; margin-top:28px; margin-bottom:12px;">
                            Ketersediaan Slot Hari Ini ({{ \Carbon\Carbon::parse($today)->translatedFormat('d F Y') }})
                        </h3>
                        <div class="slot-grid">
                            @foreach($slotAvailability as $time => $remaining)
                                <a href="{{ route('reservations.create', ['service' => $service->id, 'date' => $today, 'time' => $time]) }}"
                                   class="slot-card {{ $remaining === 0 ? 'full' : '' }}">
                                    <strong>{{ $time }} WIB</strong>
                                    <span>{{ $remaining > 0 ? "Sisa {$remaining} kuota" : 'Kuota penuh' }}</span>
                                </a>
                            @endforeach
                        </div>
                        <p class="form-help mt-2">Klik salah satu slot jam untuk langsung menuju formulir reservasi, atau pilih tanggal lain pada halaman pemesanan.</p>
                    </div>
                </div>
            </div>

            <aside class="sticky-box">
                <div class="card">
                    <div class="card-body">
                        <div class="price-tag" style="font-size:26px;">
                            {{ $service->formattedPrice() }}
                            <small style="font-size:13px;">per peserta / sesi</small>
                        </div>

                        <div class="mt-4">
                            <div class="summary-row">
                                <span class="text-muted">Kategori</span>
                                <span class="font-semibold">{{ $service->categoryLabel() }}</span>
                            </div>
                            <div class="summary-row">
                                <span class="text-muted">Instruktur</span>
                                <span class="font-semibold">{{ $service->instructor }}</span>
                            </div>
                            <div class="summary-row">
                                <span class="text-muted">Durasi Sesi</span>
                                <span class="font-semibold">{{ $service->duration_minutes }} menit</span>
                            </div>
                            <div class="summary-row">
                                <span class="text-muted">Kuota Maksimal</span>
                                <span class="font-semibold">{{ $service->capacity }} peserta / sesi</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            @if($service->is_active)
                                @auth
                                    <a href="{{ route('reservations.create', $service) }}" class="btn btn-primary btn-lg btn-block">
                                        Pesan Layanan Ini
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-block">
                                        Masuk untuk Memesan
                                    </a>
                                    <p class="text-xs text-muted mt-2" style="text-align:center;">
                                        Belum punya akun? <a href="{{ route('register') }}" class="text-primary font-semibold">Daftar Member</a>
                                    </p>
                                @endauth
                            @else
                                <button type="button" class="btn btn-outline btn-block" disabled>Layanan Sedang Tidak Aktif</button>
                            @endif
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        @if($relatedServices->isNotEmpty())
            <div class="mt-6">
                <h2 style="font-size:22px; margin-bottom:20px;">Layanan Serupa</h2>
                <div class="grid-3">
                    @foreach($relatedServices as $related)
                        <article class="service-card">
                            <div class="service-media">
                                @if($related->imageUrl())
                                    <img src="{{ $related->imageUrl() }}" alt="{{ $related->name }}">
                                @endif
                                <span class="badge badge-{{ $related->category }} media-badge">{{ $related->categoryLabel() }}</span>
                            </div>
                            <div class="service-content">
                                <h3 class="service-title">{{ $related->name }}</h3>
                                <div class="service-footer">
                                    <div class="price-tag">{{ $related->formattedPrice() }}</div>
                                    <a href="{{ route('services.show', $related) }}" class="btn btn-outline btn-sm">Lihat</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
