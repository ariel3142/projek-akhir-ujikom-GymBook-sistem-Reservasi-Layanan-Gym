<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model transaksi pemesanan/reservasi layanan gym.
 *
 * @property int $id
 * @property string $booking_code
 * @property int $user_id
 * @property int $gym_service_id
 * @property Carbon $reservation_date
 * @property string $reservation_time
 * @property int $participants
 * @property int $total_price
 * @property string $status
 * @property string|null $notes
 */
#[Fillable([
    'booking_code',
    'user_id',
    'gym_service_id',
    'reservation_date',
    'reservation_time',
    'participants',
    'total_price',
    'status',
    'notes',
])]
class Reservation extends Model
{
    use HasFactory;

    /**
     * Konstanta status reservasi.
     */
    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * Daftar label status reservasi dalam bahasa Indonesia.
     *
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Menunggu Konfirmasi',
        self::STATUS_CONFIRMED => 'Dikonfirmasi',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    /**
     * Menentukan casting atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'participants' => 'integer',
            'total_price' => 'integer',
        ];
    }

    /**
     * Relasi banyak-ke-satu ke pengguna (member) yang membuat reservasi.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi banyak-ke-satu ke layanan gym yang dipesan.
     *
     * @return BelongsTo<GymService, $this>
     */
    public function gymService(): BelongsTo
    {
        return $this->belongsTo(GymService::class);
    }

    /**
     * Mengembalikan label status reservasi dalam bahasa Indonesia.
     *
     * @return string Label status yang ramah pengguna.
     */
    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Mengembalikan total harga dalam format Rupiah.
     *
     * @return string Total harga terformat (contoh: "Rp 300.000").
     */
    public function formattedTotalPrice(): string
    {
        return 'Rp '.number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Mengembalikan waktu reservasi ringkas (HH:MM).
     *
     * @return string Waktu format H:i.
     */
    public function formattedTime(): string
    {
        return substr((string) $this->reservation_time, 0, 5);
    }

    /**
     * Membuat kode booking unik dengan format GYM-YYYYMMDD-XXX.
     * Nomor urut dihitung dari kode terakhir pada tanggal reservasi yang sama.
     *
     * @param  string  $date  Tanggal reservasi (format Y-m-d).
     * @return string Kode booking unik baru.
     */
    public static function generateBookingCode(string $date): string
    {
        $dateSegment = Carbon::parse($date)->format('Ymd');
        $prefix = "GYM-{$dateSegment}-";

        $lastCode = static::query()
            ->where('booking_code', 'like', $prefix.'%')
            ->orderByDesc('booking_code')
            ->value('booking_code');

        $nextNumber = 1;
        if ($lastCode) {
            $suffix = (int) substr($lastCode, strlen($prefix));
            $nextNumber = $suffix + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
