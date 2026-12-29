# GymBook — Sistem Reservasi Layanan Gym

Aplikasi web reservasi layanan gym (kelas olahraga, sesi personal trainer, dan fasilitas gym) sebagai proyek akhir pelatihan Uji Kompetensi Web Programmer. Dibangun dengan **Laravel 13**, arsitektur **MVC**, database **MySQL melalui LERD**, dan dilengkapi fitur cetak bukti reservasi PDF.

## Tech Stack

- **Framework:** Laravel 13 (PHP 8.5)
- **Database:** MySQL / MariaDB via LERD
- **Arsitektur:** MVC (Model–View–Controller)
- **Template Engine:** Blade
- **CSS:** Custom CSS (`public/css/gymbook.css`)
- **Font:** Plus Jakarta Sans (Google Fonts CDN)
- **Notifikasi:** SweetAlert2 (CDN)
- **Cetak PDF:** `barryvdh/laravel-dompdf`

## Library Eksternal (di luar Laravel)

| Library | Versi | Tujuan |
|---------|-------|--------|
| `barryvdh/laravel-dompdf` | `^3.1` | Cetak/unduh bukti reservasi dalam format PDF |
| `sweetalert2` | CDN | Notifikasi interaktif saat berhasil/gagal CRUD dan reservasi |
| Google Fonts | CDN | Typography UI |
| Unsplash / Picsum / Harvard | External | Foto ilustrasi layanan gym |

## Struktur Direktori (MVC)

```
app/
├── Models/
│   ├── User.php              → Model pengguna (admin & member)
│   ├── GymService.php        → Model layanan gym
│   └── Reservation.php       → Model reservasi pemesanan
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── ServiceController.php          → Katalog layanan (user)
│   │   ├── AuthController.php             → Login / Register / Logout
│   │   ├── ReservationController.php      → Pemesanan & PDF (user)
│   │   └── Admin/
│   │       ├── DashboardController.php    → Statistik admin
│   │       ├── ServiceController.php      → CRUD layanan (admin)
│   │       └── ReservationController.php  → Ubah status reservasi (admin)
│   ├── Middleware/
│   │   └── EnsureUserIsAdmin.php          → Proteksi rute /admin/*
│   └── Requests/
│       ├── StoreServiceRequest.php
│       ├── UpdateServiceRequest.php
│       ├── StoreReservationRequest.php
│       ├── LoginRequest.php
│       └── RegisterRequest.php
routes/
└── web.php                    → Routing aplikasi
resources/
└── views/
    ├── home.blade.php                    → Halaman Home
    ├── services/index.blade.php          → Daftar layanan user
    ├── services/show.blade.php           → Detail layanan
    ├── reservations/create.blade.php     → Form pemesanan
    ├── reservations/index.blade.php      → Riwayat reservasi user
    ├── reservations/pdf.blade.php        → Bukti reservasi PDF
    ├── auth/login.blade.php              → Login
    ├── auth/register.blade.php           → Registrasi member
    ├── admin/dashboard.blade.php         → Dashboard admin
    └── admin/services/                   → CRUD layanan admin
database/
├── migrations/                         → Skema tabel (users, gym_services, reservations)
└── seeders/
    └── DatabaseSeeder.php              → Data awal (admin, member, 6 layanan, 3 reservasi)
```

## Akun Demo (hasil seeder)

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@gymbook.test` | `password` |
| Member | `member@gymbook.test` | `password` |

## Instalasi & Menjalankan

1. Pastikan LERD sudah terinstall dan berjalan (MySQL, PHP 8.5).
2. Link site ke LERD:
   ```bash
   lerd site link --name gymbook --path /path/to/project-akhir --yes
   ```
3. Set database ke MySQL:
   ```bash
   lerd db set --database mysql
   lerd env setup
   ```
4. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
5. Buka browser ke `http://gymbook.test/`.

## Fitur Utama

### User / Member
- Melihat halaman Home dan katalog layanan gym.
- Melihat detail layanan (instruktur, harga, durasi, kuota, gambar).
- Melakukan reservasi layanan dengan validasi kuota dan tanggal tidak di masa lalu.
- Melihat riwayat reservasi milik sendiri.
- Mengunduh bukti reservasi dalam format **PDF** (dompdf).
- Login & Register.

### Admin
- Login ke area Admin.
- Dashboard Admin: statistik jumlah layanan, total reservasi, reservasi pending, dan pendapatan.
- CRUD Layanan Gym (tambah, lihat, ubah, hapus) dengan upload gambar.
- Mengelola status reservasi member (`pending` → `confirmed` / `cancelled`).
- Proteksi halaman admin dengan middleware `auth` dan `role:admin`.

## Database (Tabel Utama)

- **users**: id, name, email, password, role (admin/user), phone, timestamps
- **gym_services**: id, name, category, instructor, description, price, capacity, duration_minutes, image, is_active, timestamps
- **reservations**: id, booking_code, user_id, gym_service_id, reservation_date, reservation_time, participants, total_price, status (pending/confirmed/cancelled), notes, timestamps

## Dokumentasi Kode

Setiap **Model**, **Controller**, dan **Form Request** dilengkapi blok **PHPDoc** yang menjelaskan tujuan class, parameter method, dan nilai kembalian. Logika bisnis penting (validasi kuota, transaksi database, generate kode booking) juga diberikan komentar penjelasan di dalam blok kode.

## Contoh Alur Penggunaan

1. Buka `http://gymbook.test/` → Halaman Home.
2. Klik layanan → Detail layanan + slot waktu tersedia.
3. Login sebagai Member → Pilih tanggal, jam, peserta → Konfirmasi reservasi.
4. Buka `my-reservations` → Lihat riwayat → Klik **Unduh PDF**.
5. Logout → Login sebagai Admin → `admin/dashboard` → Ubah status reservasi → CRUD layanan.

## Lisensi

Proyek ini dibuat untuk keperluan pelatihan Uji Kompetensi Kampus.