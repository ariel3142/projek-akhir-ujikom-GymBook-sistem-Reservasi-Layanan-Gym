<?php

namespace Database\Seeders;

use App\Models\GymService;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder utama untuk mengisi data awal aplikasi GymBook:
 * 1 akun Admin, 1 akun Member, 6 layanan gym, dan 3 reservasi contoh.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seluruh seeder database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@gymbook.test'],
            [
                'name' => 'Admin GymBook',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
                'phone' => '081200001111',
                'email_verified_at' => now(),
            ]
        );

        $member = User::updateOrCreate(
            ['email' => 'member@gymbook.test'],
            [
                'name' => 'Budi Santoso',
                'password' => 'password',
                'role' => User::ROLE_USER,
                'phone' => '081234567890',
                'email_verified_at' => now(),
            ]
        );

        $servicesData = [
            [
                'name' => 'Yoga Flow Morning',
                'category' => 'class',
                'instructor' => 'Nadia Putri',
                'description' => 'Kelas vinyasa yoga untuk melatih fleksibilitas, keseimbangan tubuh, serta pernapasan teratur di pagi hari. Cocok untuk pemula hingga tingkat menengah dengan matras premium tersedia di studio.',
                'price' => 85000,
                'capacity' => 15,
                'duration_minutes' => 60,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'is_active' => true,
            ],
            [
                'name' => 'HIIT Bootcamp',
                'category' => 'class',
                'instructor' => 'Raka Pratama',
                'description' => 'Latihan interval intensitas tinggi selama 45 menit yang dirancang untuk membakar kalori maksimal, meningkatkan daya tahan kardiovaskular, dan membangun kekuatan otot inti.',
                'price' => 110000,
                'capacity' => 12,
                'duration_minutes' => 45,
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'is_active' => true,
            ],
            [
                'name' => 'Indoor Cycling Studio',
                'category' => 'class',
                'instructor' => 'Dina Kusuma',
                'description' => 'Sesi bersepeda dalam ruangan berenergi tinggi dengan iringan musik ritmis dan pengaturan beban sepeda sesuai tingkat kebugaran masing-masing peserta.',
                'price' => 95000,
                'capacity' => 18,
                'duration_minutes' => 50,
                'image' => 'https://picsum.photos/seed/cycling/800/600',
                'is_active' => true,
            ],
            [
                'name' => 'Personal Trainer 1-on-1',
                'category' => 'personal_trainer',
                'instructor' => 'Coach Hendra Wijaya',
                'description' => 'Pendampingan eksklusif satu lawan satu bersama pelatih bersertifikat. Mencakup evaluasi komposisi tubuh, penyusunan program latihan personal, serta koreksi teknik gerakan secara langsung.',
                'price' => 275000,
                'capacity' => 2,
                'duration_minutes' => 60,
                'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'is_active' => true,
            ],
            [
                'name' => 'Strength & Hypertrophy Coaching',
                'category' => 'personal_trainer',
                'instructor' => 'Coach Kevin Tan',
                'description' => 'Program latihan beban terstruktur untuk meningkatkan kekuatan fungsional dan massa otot secara aman dengan pemantauan beban progresif setiap sesinya.',
                'price' => 320000,
                'capacity' => 2,
                'duration_minutes' => 75,
                'image' => 'https://picsum.photos/seed/strength/800/600',
                'is_active' => true,
            ],
            [
                'name' => 'Sauna & Cold Plunge Recovery',
                'category' => 'facility',
                'instructor' => 'Tim Recovery GymBook',
                'description' => 'Akses fasilitas pemulihan otot premium berupa sauna kayu kering dan kolam rendam air dingin untuk mempercepat pemulihan pasca-latihan berat serta mengurangi ketegangan otot.',
                'price' => 150000,
                'capacity' => 6,
                'duration_minutes' => 90,
                'image' => 'https://picsum.photos/seed/recovery/800/600',
                'is_active' => true,
            ],
        ];

        $services = [];
        foreach ($servicesData as $item) {
            $services[] = GymService::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }

        // Buat 3 reservasi contoh hanya jika tabel masih kosong agar seeder idempotent.
        if (Reservation::count() === 0 && $member && $admin) {
            $tomorrow = now()->addDay()->toDateString();
            $inTwoDays = now()->addDays(2)->toDateString();

            Reservation::create([
                'booking_code' => Reservation::generateBookingCode($tomorrow),
                'user_id' => $member->id,
                'gym_service_id' => $services[0]->id,
                'reservation_date' => $tomorrow,
                'reservation_time' => '09:00:00',
                'participants' => 2,
                'total_price' => $services[0]->price * 2,
                'status' => Reservation::STATUS_CONFIRMED,
                'notes' => 'Mohon siapkan 2 matras tambahan di barisan depan.',
            ]);

            Reservation::create([
                'booking_code' => Reservation::generateBookingCode($tomorrow),
                'user_id' => $member->id,
                'gym_service_id' => $services[3]->id,
                'reservation_date' => $tomorrow,
                'reservation_time' => '17:00:00',
                'participants' => 1,
                'total_price' => $services[3]->price,
                'status' => Reservation::STATUS_PENDING,
                'notes' => 'Fokus latihan bahu dan koreksi postur.',
            ]);

            Reservation::create([
                'booking_code' => Reservation::generateBookingCode($inTwoDays),
                'user_id' => $member->id,
                'gym_service_id' => $services[5]->id,
                'reservation_date' => $inTwoDays,
                'reservation_time' => '15:00:00',
                'participants' => 1,
                'total_price' => $services[5]->price,
                'status' => Reservation::STATUS_CANCELLED,
                'notes' => 'Jadwal berubah karena keperluan pekerjaan.',
            ]);
        }
    }
}
