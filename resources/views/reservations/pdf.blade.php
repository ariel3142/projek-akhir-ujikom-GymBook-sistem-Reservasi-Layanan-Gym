<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Reservasi {{ $reservation->booking_code }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
            padding: 24px;
        }
        .ticket {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
        }
        .header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 22px 26px;
        }
        .header table {
            width: 100%;
            border-collapse: collapse;
        }
        .brand {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: -0.5px;
        }
        .brand span {
            color: #34d399;
        }
        .subtitle {
            color: #cbd5e1;
            font-size: 11px;
            margin-top: 2px;
        }
        .code-box {
            text-align: right;
        }
        .code-label {
            font-size: 10px;
            text-transform: uppercase;
            color: #94a3b8;
            letter-spacing: 1px;
        }
        .code-value {
            font-size: 17px;
            font-weight: bold;
            color: #34d399;
            margin-top: 2px;
        }
        .body {
            padding: 24px 26px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-confirmed { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .status-pending { background-color: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .status-cancelled { background-color: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            margin: 20px 0 8px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 4px;
        }
        table.info {
            width: 100%;
            border-collapse: collapse;
        }
        table.info td {
            padding: 7px 4px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        table.info td.label {
            width: 36%;
            color: #64748b;
        }
        table.info td.val {
            font-weight: bold;
            color: #0f172a;
        }
        .total-box {
            margin-top: 18px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 18px;
        }
        .total-box table {
            width: 100%;
            border-collapse: collapse;
        }
        .total-label {
            font-size: 13px;
            font-weight: bold;
            color: #334155;
        }
        .total-amount {
            font-size: 19px;
            font-weight: bold;
            color: #059669;
            text-align: right;
        }
        .footer {
            background-color: #f1f5f9;
            padding: 14px 26px;
            font-size: 10px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
        .notes {
            margin-top: 14px;
            padding: 10px 14px;
            background-color: #f8fafc;
            border-left: 3px solid #10b981;
            font-size: 11px;
            color: #334155;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <table>
                <tr>
                    <td>
                        <div class="brand">Gym<span>Book</span></div>
                        <div class="subtitle">Bukti Reservasi Resmi Layanan Gym</div>
                    </td>
                    <td class="code-box">
                        <div class="code-label">Kode Booking</div>
                        <div class="code-value">{{ $reservation->booking_code }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="body">
            <div>
                <span class="status-badge status-{{ $reservation->status }}">
                    Status: {{ $reservation->statusLabel() }}
                </span>
            </div>

            <div class="section-title">Informasi Member</div>
            <table class="info">
                <tr>
                    <td class="label">Nama Lengkap</td>
                    <td class="val">{{ $reservation->user->name }}</td>
                </tr>
                <tr>
                    <td class="label">Email</td>
                    <td class="val">{{ $reservation->user->email }}</td>
                </tr>
                <tr>
                    <td class="label">No. Telepon</td>
                    <td class="val">{{ $reservation->user->phone ?: '-' }}</td>
                </tr>
            </table>

            <div class="section-title">Detail Layanan &amp; Jadwal</div>
            <table class="info">
                <tr>
                    <td class="label">Layanan Gym</td>
                    <td class="val">{{ $reservation->gymService->name }}</td>
                </tr>
                <tr>
                    <td class="label">Kategori</td>
                    <td class="val">{{ $reservation->gymService->categoryLabel() }}</td>
                </tr>
                <tr>
                    <td class="label">Instruktur / Coach</td>
                    <td class="val">{{ $reservation->gymService->instructor }}</td>
                </tr>
                <tr>
                    <td class="label">Tanggal Reservasi</td>
                    <td class="val">{{ $reservation->reservation_date->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Waktu &amp; Durasi</td>
                    <td class="val">{{ $reservation->formattedTime() }} WIB ({{ $reservation->gymService->duration_minutes }} menit)</td>
                </tr>
                <tr>
                    <td class="label">Jumlah Peserta</td>
                    <td class="val">{{ $reservation->participants }} orang</td>
                </tr>
                <tr>
                    <td class="label">Harga Satuan</td>
                    <td class="val">{{ $reservation->gymService->formattedPrice() }}</td>
                </tr>
            </table>

            @if($reservation->notes)
                <div class="notes">
                    <strong>Catatan Member:</strong><br>
                    {{ $reservation->notes }}
                </div>
            @endif

            <div class="total-box">
                <table>
                    <tr>
                        <td class="total-label">Total Pembayaran</td>
                        <td class="total-amount">{{ $reservation->formattedTotalPrice() }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="footer">
            Harap hadir minimal 15 menit sebelum jadwal sesi dimulai dan tunjukkan bukti reservasi ini kepada resepsionis GymBook.<br>
            Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }} WIB &bull; Dokumen ini dihasilkan secara otomatis oleh sistem GymBook.
        </div>
    </div>
</body>
</html>
