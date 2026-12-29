@extends('layouts.app')

@section('title', 'Form Reservasi — '.$service->name)

@section('content')
<div class="page-header">
    <div class="container">
        <a href="{{ route('services.show', $service) }}" class="text-sm text-muted">&larr; Kembali ke Detail Layanan</a>
        <h1 class="mt-2">Form Reservasi Layanan Gym</h1>
        <p>Lengkapi jadwal dan jumlah peserta untuk memesan <strong>{{ $service->name }}</strong>.</p>
    </div>
</div>

<section class="section" style="padding-top:32px;">
    <div class="container">
        <div class="detail-grid">
            <div class="card">
                <div class="card-body">
                    <h2 style="font-size:20px; margin-bottom:20px;">Detail Pemesanan</h2>

                    <form method="POST" action="{{ route('reservations.store') }}" id="reservationForm">
                        @csrf
                        <input type="hidden" name="gym_service_id" value="{{ $service->id }}">
                        <input type="hidden" name="service_name" value="{{ $service->name }}">

                        <div class="grid-2">
                            <div class="form-group">
                                <label for="reservation_date" class="form-label">Tanggal Reservasi</label>
                                <input type="date"
                                       id="reservation_date"
                                       name="reservation_date"
                                       value="{{ old('reservation_date', $defaultDate) }}"
                                       min="{{ now()->toDateString() }}"
                                       class="form-control @error('reservation_date') is-invalid @enderror"
                                       required>
                                @error('reservation_date')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="reservation_time" class="form-label">Jam Sesi</label>
                                <select id="reservation_time"
                                        name="reservation_time"
                                        class="form-control @error('reservation_time') is-invalid @enderror"
                                        required>
                                    @php
                                        $selectedTime = old('reservation_time', $defaultTime);
                                        $allSlots = collect($timeSlots)->push($selectedTime)->unique()->sort()->values();
                                    @endphp
                                    @foreach($allSlots as $slot)
                                        <option value="{{ $slot }}" {{ $selectedTime === $slot ? 'selected' : '' }}>
                                            {{ $slot }} WIB
                                        </option>
                                    @endforeach
                                </select>
                                @error('reservation_time')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="participants" class="form-label">Jumlah Peserta</label>
                            <input type="number"
                                   id="participants"
                                   name="participants"
                                   value="{{ old('participants', 1) }}"
                                   min="1"
                                   max="{{ min($service->capacity, 20) }}"
                                   class="form-control @error('participants') is-invalid @enderror"
                                   required>
                            <span class="form-help">Kapasitas maksimal layanan ini adalah {{ $service->capacity }} peserta per sesi.</span>
                            @error('participants')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="notes" class="form-label">Catatan Tambahan <span class="text-muted">(opsional)</span></label>
                            <textarea id="notes"
                                      name="notes"
                                      class="form-control @error('notes') is-invalid @enderror"
                                      placeholder="Contoh: Butuh matras tambahan, fokus latihan bahu, dll.">{{ old('notes') }}</textarea>
                            @error('notes')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:24px;">
                            <button type="submit" class="btn btn-primary btn-lg">Konfirmasi Reservasi</button>
                            <a href="{{ route('services.show', $service) }}" class="btn btn-outline btn-lg">Batal</a>
                        </div>
                    </form>
                </div>
            </div>

            <aside class="sticky-box">
                <div class="card">
                    @if($service->imageUrl())
                        <div class="service-media">
                            <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}">
                            <span class="badge badge-{{ $service->category }} media-badge">{{ $service->categoryLabel() }}</span>
                        </div>
                    @endif
                    <div class="card-body">
                        <h3 style="font-size:18px;">{{ $service->name }}</h3>
                        <p class="text-sm text-muted mt-1">Instruktur: {{ $service->instructor }}</p>

                        <div class="mt-3">
                            <div class="summary-row">
                                <span class="text-muted">Harga Satuan</span>
                                <span class="font-semibold">{{ $service->formattedPrice() }}</span>
                            </div>
                            <div class="summary-row">
                                <span class="text-muted">Durasi Sesi</span>
                                <span class="font-semibold">{{ $service->duration_minutes }} menit</span>
                            </div>
                            <div class="summary-row">
                                <span class="text-muted">Jumlah Peserta</span>
                                <span class="font-semibold" id="summaryParticipants">1 orang</span>
                            </div>
                            <div class="summary-total">
                                <span>Total Biaya</span>
                                <span class="text-primary" id="summaryTotal">{{ $service->formattedPrice() }}</span>
                            </div>
                        </div>

                        <p class="text-xs text-muted mt-3">
                            Status awal reservasi adalah <strong>Menunggu Konfirmasi</strong>. Anda dapat langsung mengunduh bukti PDF di halaman riwayat reservasi.
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Modal Konfirmasi Reservasi -->
<div id="confirmModal" style="display:none; position:fixed; inset:0; z-index:60; background:rgba(15,23,42,0.55); backdrop-filter:blur(8px);" onclick="if(event.target===this) closeConfirm()">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); background:#ffffff; border-radius:16px; padding:28px; min-width:420px; max-width:90vw; box-shadow:0 25px 50px -12px rgba(15,23,42,0.3); border:1px solid #e2e8f0;">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
            <div style="width:40px;height:40px;border-radius:12px;background:#ecfdf5;color:#047857;display:flex;align-items:center;justify-content:center;font-size:20px;">⚠️</div>
            <h2 style="margin:0;font-size:18px;color:#0f172a;">Konfirmasi Reservasi</h2>
        </div>
        <p style="color:#475569;font-size:14px;margin-bottom:20px;">Apakah Anda yakin data reservasi berikut sudah benar?</p>
        
        <div id="confirmSummary" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;margin-bottom:22px;">
            <div style="display:flex;justify-content:space-between;border-bottom:1px solid #e2e8f0;padding-bottom:8px;margin-bottom:8px;">
                <span style="font-size:13px;color:#64748b;">Layanan</span>
                <span id="cfService" style="font-weight:600;color:#0f172a;"></span>
            </div>
            <div style="display:flex;justify-content:space-between;border-bottom:1px solid #e2e8f0;padding-bottom:8px;margin-bottom:8px;">
                <span style="font-size:13px;color:#64748b;">Tanggal</span>
                <span id="cfDate" style="font-weight:600;color:#0f172a;"></span>
            </div>
            <div style="display:flex;justify-content:space-between;border-bottom:1px solid #e2e8f0;padding-bottom:8px;margin-bottom:8px;">
                <span style="font-size:13px;color:#64748b;">Jam</span>
                <span id="cfTime" style="font-weight:600;color:#0f172a;"></span>
            </div>
            <div style="display:flex;justify-content:space-between;border-bottom:1px solid #e2e8f0;padding-bottom:8px;margin-bottom:8px;">
                <span style="font-size:13px;color:#64748b;">Peserta</span>
                <span id="cfParticipants" style="font-weight:600;color:#0f172a;"></span>
            </div>
            <div style="display:flex;justify-content:space-between;border-bottom:1px solid #e2e8f0;padding-bottom:8px;margin-bottom:8px;">
                <span style="font-size:13px;color:#64748b;">Total Biaya</span>
                <span id="cfTotal" style="font-weight:700;color:#059669;"></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding-top:8px;">
                <span style="font-size:13px;color:#64748b;">Catatan</span>
                <span id="cfNotes" style="font-weight:600;color:#0f172a;"></span>
            </div>
        </div>

        <div style="display:flex;gap:12px;justify-content:flex-end;">
            <button type="button" onclick="closeConfirm()" class="btn btn-outline" style="padding:10px 20px;">Batal</button>
            <button type="button" id="btnSetuju" class="btn btn-primary" style="padding:10px 24px;">Setuju, Pesan Sekarang</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('reservationForm');
        const modal = document.getElementById('confirmModal');
        const btnSetuju = document.getElementById('btnSetuju');

        function fillSummary() {
            const fd = new FormData(form);
            document.getElementById('cfService').textContent = fd.get('service_name') || '-';
            document.getElementById('cfDate').textContent = fd.get('reservation_date') || '-';
            document.getElementById('cfTime').textContent = (fd.get('reservation_time') || '-') + ' WIB';
            document.getElementById('cfParticipants').textContent = (fd.get('participants') || 1) + ' orang';
            document.getElementById('cfNotes').textContent = fd.get('notes') || '-';

            const price = {{ (int) $service->price }};
            const qty = parseInt(fd.get('participants')) || 1;
            document.getElementById('cfTotal').textContent = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(price * qty);
        }

        function openConfirm(e) {
            e.preventDefault();
            fillSummary();
            modal.style.display = 'block';
        }

        function closeConfirm() {
            modal.style.display = 'none';
        }

        form.addEventListener('submit', openConfirm);

        btnSetuju.addEventListener('click', function () {
            const fd = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: fd
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || 'Terjadi kesalahan saat menyimpan reservasi.');
                }
                closeConfirm();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        html: data.message,
                        confirmButtonColor: '#10b981',
                        confirmButtonText: 'Lihat Riwayat',
                        backdrop: `rgba(15, 23, 42, 0.55)`,
                        allowOutsideClick: false
                    }).then(() => {
                        window.location.href = data.redirect || '{{ route('reservations.index') }}';
                    });
                } else {
                    window.location.href = data.redirect || '{{ route('reservations.index') }}';
                }
            })
            .catch(err => {
                closeConfirm();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        html: err.message,
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'Coba Lagi',
                        backdrop: `rgba(15, 23, 42, 0.55)`,
                        allowOutsideClick: false
                    });
                } else {
                    alert(err.message);
                }
            });
        });

        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeConfirm();
        });
    });

    // Total biaya otomatis saat input berubah
    (function () {
        const unitPrice = {{ (int) $service->price }};
        const participantsInput = document.getElementById('participants');
        const summaryParticipants = document.getElementById('summaryParticipants');
        const summaryTotal = document.getElementById('summaryTotal');

        function formatRupiah(amount) {
            return 'Rp ' + amount.toLocaleString('id-ID');
        }

        function updateTotal() {
            const qty = Math.max(1, parseInt(participantsInput.value, 10) || 1);
            summaryParticipants.textContent = qty + ' orang';
            summaryTotal.textContent = formatRupiah(unitPrice * qty);
        }

        if (participantsInput) {
            participantsInput.addEventListener('input', updateTotal);
            updateTotal();
        }
    })();
</script>
@endpush
