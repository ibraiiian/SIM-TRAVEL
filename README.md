# SIM Travel

Sistem informasi pemesanan travel antarkota: kelola rute, armada, dan jadwal, lalu pelanggan memesan kursi dan mengunduh tiketnya sendiri.

## Fitur

**Pelanggan**

- Daftar, login, dan cari jadwal
- Pilih kursi per penumpang
- Lihat status pemesanan dan batas waktu pembayaran 2 jam
- Unduh tiket PDF setelah pembayaran dikonfirmasi
- Notifikasi di dalam aplikasi

**Admin operasional**

- Kelola rute, armada, dan jadwal, termasuk menyalin jadwal yang sudah ada
- Konfirmasi pembayaran secara manual
- Laporan pemesanan dan pendapatan, dengan ekspor Excel dan PDF

**Super admin**

- Semua akses admin operasional
- Kelola akun pengguna

Saat dua orang memesan kursi yang sama hampir bersamaan, sistem mengunci jadwalnya dulu di database lalu mengecek ulang kursinya, supaya satu kursi tidak terjual dua kali.

## Teknologi

- Laravel 12, PHP 8.2+
- Blade, Alpine.js, Tailwind CSS 3, Vite 7
- Laravel Breeze untuk login, `spatie/laravel-permission` untuk peran
- `barryvdh/laravel-dompdf` untuk PDF, `maatwebsite/excel` untuk Excel

## Instalasi

```bash
git clone https://github.com/ibraiiian/SIM-TRAVEL.git
cd SIM-TRAVEL
composer install
npm install
cp .env.example .env
php artisan key:generate
```

`.env.example` memakai SQLite. Kalau mau MySQL, ubah bagian `DB_*` di `.env` dulu. Setelah itu:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Buka http://localhost:8000.

### Akun contoh

Seeder membuat tiga akun untuk percobaan. Semuanya memakai password `password`.

| Peran | Email |
|---|---|
| Super admin | `admin@travel.com` |
| Admin operasional | `operator@travel.com` |
| Pelanggan | `budi@email.com` |

Jangan jalankan seeder di server asli, atau ganti semua password ini lebih dulu.

### Status jadwal otomatis

Perintah `jadwal:update-status` menandai jadwal yang sudah lewat sebagai selesai dan menyesuaikan status penuh atau tersedia. Penjadwal menjalankannya setiap 30 menit:

```bash
php artisan schedule:work
```

Di server, pasang cron berikut:

```cron
* * * * * cd /path/ke/proyek && php artisan schedule:run >> /dev/null 2>&1
```

## Test

```bash
php artisan test
```

Test yang ada baru mencakup login dan profil. Alur pemesanan belum punya test.

## Dokumen

Kebutuhan lengkapnya ada di [PRD-SIM TRAVEL.MD](PRD-SIM%20TRAVEL.MD).
