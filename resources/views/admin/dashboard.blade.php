@extends('layouts.admin')

@section('title', 'Dashboard Admin — GymBook')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<div class="grid-4">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Layanan Gym</div>
            <div class="stat-value">{{ $metrics['total_services'] }}</div>
            <div class="stat-sub">{{ $metrics['active_services'] }} layanan aktif</div>
        </div>
        <div class="stat-icon dark">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6.5 6.5v11M17.5 6.5v11M4 9v6M20 9v6M6.5 12h11"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Total Reservasi</div>
            <div class="stat-value">{{ $metrics['total_reservations'] }}</div>
            <div class="stat-sub">{{ $metrics['confirmed_reservations'] }} terkonfirmasi</div>
        </div>
        <div class="stat-icon blue">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Menunggu Konfirmasi</div>
            <div class="stat-value">{{ $metrics['pending_reservations'] }}</div>
            <div class="stat-sub">Perlu tindakan Admin</div>
        </div>
        <div class="stat-icon amber">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Total Pendapatan</div>
            <div class="stat-value" style="font-size:21px;">Rp {{ number_format($metrics['total_revenue'], 0, ',', '.') }}</div>
            <div class="stat-sub">Dari reservasi terkonfirmasi</div>
        </div>
        <div class="stat-icon green">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body" style="padding-bottom:14px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
        <div>
            <h2 style="font-size:18px;">Daftar Reservasi Member</h2>
            <p class="text-sm text-muted mt-1">Kelola status reservasi masuk menjadi Dikonfirmasi atau Dibatalkan.</p>
        </div>
        <div class="chip-group">
            <a href="{{ route('admin.dashboard') }}" class="chip {{ $statusFilter === '' ? 'active' : '' }}">Semua</a>
            @foreach($statuses as $key => $label)
                <a href="{{ route('admin.dashboard', ['status' => $key]) }}"
                   class="chip {{ $statusFilter === $key ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    @if($recentReservations->isEmpty())
        <div class="empty-state">
            <h3>Belum ada data reservasi</h3>
            <p>Reservasi dari member akan muncul di sini.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Member</th>
                        <th>Layanan</th>
                        <th>Jadwal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentReservations as $reservation)
                        <tr>
                            <td>
                                <span class="font-bold">{{ $reservation->booking_code }}</span>
                                <div class="text-xs text-muted">{{ $reservation->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td>
                                <div class="font-semibold">{{ $reservation->user->name }}</div>
                                <div class="text-xs text-muted">{{ $reservation->user->email }}</div>
                            </td>
                            <td>
                                <div class="font-semibold">{{ $reservation->gymService->name }}</div>
                                <div class="text-xs text-muted">{{ $reservation->participants }} peserta</div>
                            </td>
                            <td>
                                <div>{{ $reservation->reservation_date->translatedFormat('d M Y') }}</div>
                                <div class="text-xs text-muted">{{ $reservation->formattedTime() }} WIB</div>
                            </td>
                            <td class="font-semibold">{{ $reservation->formattedTotalPrice() }}</td>
                            <td>
                                <span class="badge badge-{{ $reservation->status }}">{{ $reservation->statusLabel() }}</span>
                            </td>
                            <td>
                                <div style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                                    @if($reservation->status !== \App\Models\Reservation::STATUS_CONFIRMED)
                                        <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="btn btn-success-soft btn-sm">Konfirmasi</button>
                                        </form>
                                    @endif

                                    @if($reservation->status !== \App\Models\Reservation::STATUS_CANCELLED)
                                        <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                        </form>
                                    @endif

                                    <a href="{{ route('reservations.pdf', $reservation) }}" class="btn btn-outline btn-sm" title="Unduh Bukti PDF">PDF</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{ $recentReservations->links('partials.pagination') }}
@endsection
