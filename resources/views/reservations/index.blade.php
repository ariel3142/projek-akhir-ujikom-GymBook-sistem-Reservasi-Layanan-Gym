@extends('layouts.app')

@section('title', 'Reservasi Saya — GymBook')

@section('content')
<div class="page-header">
    <div class="container" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
        <div>
            <h1>Riwayat Reservasi Saya</h1>
            <p>Pantau status pemesanan Anda dan unduh bukti reservasi berformat PDF.</p>
        </div>
        <a href="{{ route('services.index') }}" class="btn btn-primary">+ Buat Reservasi Baru</a>
    </div>
</div>

<section class="section" style="padding-top:32px;">
    <div class="container">
        <div class="filter-bar">
            <div class="chip-group">
                <a href="{{ route('reservations.index') }}" class="chip {{ $statusFilter === '' ? 'active' : '' }}">Semua Status</a>
                @foreach($statuses as $key => $label)
                    <a href="{{ route('reservations.index', ['status' => $key]) }}"
                       class="chip {{ $statusFilter === $key ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        <div class="card">
            @if($reservations->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <h3>Belum ada reservasi</h3>
                    <p>Pilih kelas olahraga, personal trainer, atau fasilitas favorit Anda untuk mulai memesan.</p>
                    <a href="{{ route('services.index') }}" class="btn btn-primary mt-2">Jelajahi Layanan</a>
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Layanan</th>
                                <th>Jadwal Sesi</th>
                                <th>Peserta</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservations as $reservation)
                                <tr>
                                    <td>
                                        <span class="font-bold">{{ $reservation->booking_code }}</span>
                                        <div class="text-xs text-muted">{{ $reservation->created_at->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td>
                                        <div class="font-semibold">{{ $reservation->gymService->name }}</div>
                                        <div class="text-xs text-muted">{{ $reservation->gymService->instructor }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $reservation->reservation_date->translatedFormat('d M Y') }}</div>
                                        <div class="text-xs text-muted">{{ $reservation->formattedTime() }} WIB ({{ $reservation->gymService->duration_minutes }} mnt)</div>
                                    </td>
                                    <td>{{ $reservation->participants }} org</td>
                                    <td class="font-semibold">{{ $reservation->formattedTotalPrice() }}</td>
                                    <td>
                                        <span class="badge badge-{{ $reservation->status }}">{{ $reservation->statusLabel() }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('reservations.pdf', $reservation) }}" class="btn btn-outline btn-sm">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                            Unduh PDF
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{ $reservations->links('partials.pagination') }}
    </div>
</section>
@endsection
