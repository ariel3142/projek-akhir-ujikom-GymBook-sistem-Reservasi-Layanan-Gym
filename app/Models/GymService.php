<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Model layanan gym (kelas olahraga, personal trainer, dan fasilitas).
 *
 * @property int $id
 * @property string $name
 * @property string $category
 * @property string $instructor
 * @property string $description
 * @property int $price
 * @property int $capacity
 * @property int $duration_minutes
 * @property string|null $image
 * @property bool $is_active
 */
#[Fillable([
    'name',
    'category',
    'instructor',
    'description',
    'price',
    'capacity',
    'duration_minutes',
    'image',
    'is_active',
])]
class GymService extends Model
{
    use HasFactory;

    /**
     * Daftar kategori layanan gym beserta label tampilannya.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'class' => 'Kelas Olahraga',
        'personal_trainer' => 'Personal Trainer',
        'facility' => 'Fasilitas Gym',
    ];

    /**
     * Menentukan casting atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'capacity' => 'integer',
            'duration_minutes' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi satu-ke-banyak ke reservasi yang memilih layanan ini.
     *
     * @return HasMany<Reservation, $this>
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Scope query untuk mengambil layanan yang berstatus aktif saja.
     *
     * @param  Builder<GymService>  $query
     * @return Builder<GymService>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Mengembalikan label kategori layanan yang ramah pengguna.
     *
     * @return string Nama kategori dalam bahasa Indonesia.
     */
    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    /**
     * Mengembalikan harga layanan dalam format Rupiah.
     *
     * @return string Harga terformat (contoh: "Rp 150.000").
     */
    public function formattedPrice(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    /**
     * Menghitung jumlah peserta yang sudah terpesan pada tanggal dan jam tertentu.
     * Reservasi berstatus 'cancelled' tidak mengurangi kuota sesi.
     *
     * @param  string  $date  Tanggal reservasi (format Y-m-d).
     * @param  string  $time  Jam reservasi (format H:i atau H:i:s).
     * @return int Total peserta yang telah memesan slot tersebut.
     */
    public function bookedParticipants(string $date, string $time): int
    {
        $normalizedTime = strlen($time) === 5 ? $time.':00' : $time;

        return (int) $this->reservations()
            ->whereDate('reservation_date', $date)
            ->where('reservation_time', $normalizedTime)
            ->where('status', '!=', Reservation::STATUS_CANCELLED)
            ->sum('participants');
    }

    /**
     * Menghitung sisa kuota yang masih tersedia untuk slot tanggal dan jam tertentu.
     *
     * @param  string  $date  Tanggal reservasi (format Y-m-d).
     * @param  string  $time  Jam reservasi (format H:i atau H:i:s).
     * @return int Jumlah kuota tersisa (minimum 0).
     */
    public function remainingQuota(string $date, string $time): int
    {
        return max(0, $this->capacity - $this->bookedParticipants($date, $time));
    }

    /**
     * Menghitung total peserta aktif untuk hari ini (default tampilan katalog).
     *
     * @return int Total kuota tersisa hari ini dibandingkan kapasitas maksimum.
     */
    public function todayRemainingSummary(): int
    {
        $bookedToday = (int) $this->reservations()
            ->whereDate('reservation_date', now()->toDateString())
            ->where('status', '!=', Reservation::STATUS_CANCELLED)
            ->sum('participants');

        return max(0, $this->capacity - $bookedToday);
    }

    /**
     * Mengembalikan URL gambar layanan dari storage upload, file publik, atau null.
     *
     * @return string|null URL gambar yang siap dipakai pada tag img.
     */
    public function imageUrl(): ?string
    {
        if (blank($this->image)) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://', '/'])) {
            return $this->image;
        }

        if (file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        if (Storage::disk('public')->exists($this->image)) {
            return Storage::disk('public')->url($this->image);
        }

        return null;
    }
}
