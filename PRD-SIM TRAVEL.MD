**PRODUCT REQUIREMENTS DOCUMENT**

**Sistem Informasi Pengelolaan**

**Pemesanan Travel**

Laravel 12 · Blade Templating · Tailwind CSS · MySQL

| **Versi Dokumen** | 1.0                                   |
| ----------------- | ------------------------------------- |
| **Tanggal**       | 2025                                  |
| **Status**        | Draft                                 |
| **Stack**         | Laravel 12 / Blade / Tailwind / MySQL |
| **Tipe Proyek**   | Sistem Informasi Web                  |

# **1\. Pendahuluan**

## **1.1 Latar Belakang**

Industri transportasi dan travel di Indonesia berkembang pesat seiring meningkatnya mobilitas masyarakat. Banyak perusahaan travel masih mengandalkan pencatatan manual atau sistem tidak terintegrasi, yang menyebabkan potensi kehilangan data pemesanan, ketidakakuratan informasi jadwal, dan sulitnya pembuatan laporan.

Sistem Informasi Pengelolaan Pemesanan Travel ini dirancang untuk mendigitalisasi proses operasional travel secara menyeluruh, mulai dari pengelolaan jadwal perjalanan, pemesanan tiket, hingga pelaporan berkala - dengan antarmuka yang intuitif dan mudah digunakan oleh admin maupun pelanggan.

## **1.2 Tujuan Produk**

- Menyediakan sistem terpusat untuk mengelola jadwal perjalanan travel.
- Memungkinkan proses pemesanan tiket yang cepat, akurat, dan terekam.
- Menyajikan laporan pemesanan yang komprehensif dan dapat diekspor.
- Mengurangi kesalahan operasional akibat proses manual.
- Meningkatkan transparansi data antara admin dan pelanggan.

## **1.3 Ruang Lingkup**

Sistem ini mencakup tiga modul utama:

- Modul Jadwal Perjalanan - kelola rute, armada, harga, dan keberangkatan.
- Modul Pemesanan Tiket - pemesanan oleh pelanggan dan verifikasi oleh admin.
- Modul Laporan - ringkasan transaksi, pendapatan, dan riwayat perjalanan.

Sistem tidak mencakup fitur payment gateway (pembayaran eksternal) pada versi 1.0, namun mendukung pencatatan status pembayaran secara manual.

## **1.4 Definisi & Singkatan**

| **Istilah / Singkatan** | **Definisi**                                                     |
| ----------------------- | ---------------------------------------------------------------- |
| Admin                   | Pengguna dengan hak akses penuh untuk mengelola data sistem.     |
| Pelanggan / Customer    | Pengguna yang melakukan pemesanan tiket perjalanan.              |
| Jadwal                  | Data keberangkatan travel pada rute dan waktu tertentu.          |
| Armada                  | Kendaraan (bus, minibus, dll.) yang digunakan dalam perjalanan.  |
| Pemesanan / Booking     | Tindakan memesan kursi pada jadwal perjalanan tertentu.          |
| Tiket                   | Bukti pemesanan yang diterbitkan setelah transaksi dikonfirmasi. |
| PRD                     | Product Requirements Document - dokumen spesifikasi produk ini.  |
| CRUD                    | Create, Read, Update, Delete - operasi dasar manajemen data.     |

# **2\. Deskripsi Produk**

## **2.1 Perspektif Produk**

Sistem ini adalah aplikasi web berbasis Laravel 12 yang dijalankan di atas server (self-hosted atau cloud). Antarmuka menggunakan Blade templating engine dengan styling Tailwind CSS, menghadirkan UI yang responsif dan modern. Database MySQL 8.0 digunakan sebagai penyimpanan data utama.

## **2.2 Jenis Pengguna (User Roles)**

| **Role**          | **Deskripsi**                                   | **Hak Akses Utama**                                       |
| ----------------- | ----------------------------------------------- | --------------------------------------------------------- |
| Super Admin       | Pengelola sistem secara keseluruhan.            | Semua fitur termasuk manajemen user & konfigurasi sistem. |
| Admin Operasional | Staff yang mengelola jadwal & pemesanan harian. | CRUD jadwal, konfirmasi pemesanan, cetak laporan.         |
| Pelanggan         | Penumpang yang memesan tiket secara mandiri.    | Lihat jadwal, buat pemesanan, lihat riwayat tiket.        |

## **2.3 Asumsi & Ketergantungan**

- Server mendukung PHP 8.2+ dan MySQL 8.0+.
- Composer tersedia untuk manajemen dependency Laravel.
- Node.js tersedia untuk kompilasi asset Tailwind CSS melalui Vite.
- Koneksi internet tersedia untuk CDN Tailwind (opsional, bisa lokal).
- Email SMTP dikonfigurasi untuk notifikasi otomatis (opsional versi 1.0).

# **3\. Fitur & Kebutuhan Fungsional**

## **3.1 Modul Autentikasi & Manajemen User**

### **3.1.1 Login & Logout**

- Form login dengan email dan password.
- Validasi kredensial dengan feedback error yang jelas.
- Session management menggunakan Laravel Auth.
- Fitur "ingat saya" (remember me) opsional.
- Proteksi CSRF pada semua form.

### **3.1.2 Manajemen User (Super Admin)**

- Tambah, edit, hapus, dan nonaktifkan akun pengguna.
- Assign role: Super Admin, Admin Operasional, Pelanggan.
- Reset password manual oleh admin.
- Tabel daftar user dengan pencarian & filter role.

## **3.2 Modul Pengelolaan Jadwal Perjalanan**

### **3.2.1 Manajemen Rute**

- CRUD data rute: kota asal, kota tujuan, estimasi durasi, jarak (km).
- Rute dapat dinonaktifkan tanpa dihapus dari sistem.
- Pencarian dan filter rute berdasarkan kota asal/tujuan.

### **3.2.2 Manajemen Armada**

- CRUD data armada: nama kendaraan, jenis, plat nomor, kapasitas kursi.
- Upload foto kendaraan (opsional).
- Status armada: Aktif, Perawatan, Tidak Aktif.

### **3.2.3 Manajemen Jadwal Keberangkatan**

- Buat jadwal baru: pilih rute, armada, tanggal, jam berangkat, jam tiba.
- Tentukan harga tiket per jadwal (dapat berbeda tiap hari/musim).
- Tampilkan sisa kursi tersedia secara real-time.
- Duplikasi jadwal untuk keberangkatan berulang.
- Status jadwal: Tersedia, Penuh, Dibatalkan, Selesai.
- Kalender view & list view untuk navigasi jadwal.

## **3.3 Modul Pemesanan Tiket**

### **3.3.1 Pencarian Jadwal oleh Pelanggan**

- Form pencarian: kota asal, kota tujuan, tanggal berangkat, jumlah penumpang.
- Hasil pencarian menampilkan jadwal tersedia beserta harga dan sisa kursi.
- Filter hasil berdasarkan waktu berangkat dan harga.

### **3.3.2 Proses Pemesanan**

- Pilih jadwal → pilih kursi → isi data penumpang → konfirmasi.
- Form data penumpang: nama lengkap, NIK/KTP (opsional), nomor HP.
- Sistem mencegah double-booking pada kursi yang sama.
- Generate nomor booking unik otomatis (format: TRV-YYYYMMDD-XXXX).
- Batas waktu pembayaran dapat dikonfigurasi (default: 2 jam).

### **3.3.3 Status & Konfirmasi Pemesanan**

| **Status**          | **Keterangan**                                                    |
| ------------------- | ----------------------------------------------------------------- |
| Menunggu Pembayaran | Pemesanan dibuat, menunggu konfirmasi/bukti bayar dari pelanggan. |
| Terkonfirmasi       | Admin telah mengkonfirmasi pembayaran, tiket diterbitkan.         |
| Dibatalkan          | Pemesanan dibatalkan oleh pelanggan atau admin.                   |
| Selesai             | Perjalanan telah dilaksanakan.                                    |

### **3.3.4 Tiket Digital**

- Generate tiket PDF/printable setelah konfirmasi pembayaran.
- Tiket memuat: nomor booking, nama penumpang, rute, jadwal, kursi, harga.
- QR Code unik pada tiket untuk verifikasi di lapangan (opsional v1.1).

### **3.3.5 Pembatalan Pemesanan**

- Pelanggan dapat membatalkan pemesanan dengan status "Menunggu Pembayaran".
- Admin dapat membatalkan pemesanan dengan status apapun disertai alasan.
- Kursi otomatis dikembalikan ke pool tersedia setelah pembatalan.

## **3.4 Modul Laporan Pemesanan**

### **3.4.1 Dashboard Ringkasan**

- Total pemesanan hari ini, minggu ini, bulan ini.
- Pendapatan kotor periode berjalan.
- Grafik tren pemesanan (line chart / bar chart) per 7 atau 30 hari.
- Jadwal keberangkatan hari ini beserta status kursi.
- 5 rute terpopuler berdasarkan jumlah pemesanan.

### **3.4.2 Laporan Pemesanan**

- Filter laporan: rentang tanggal, rute, status pemesanan, armada.
- Tabel detail: nomor booking, pelanggan, rute, jadwal, kursi, harga, status.
- Ekspor laporan ke format Excel (.xlsx) dan PDF.
- Cetak laporan langsung dari browser.

### **3.4.3 Laporan Pendapatan**

- Rekap pendapatan harian, mingguan, dan bulanan.
- Breakdown pendapatan per rute dan per armada.
- Perbandingan pendapatan periode berjalan vs periode sebelumnya.

## **3.5 Modul Notifikasi**

- Notifikasi in-app (bell icon): pemesanan baru, konfirmasi, pembatalan.
- Email notifikasi ke pelanggan saat pemesanan berhasil dan dikonfirmasi.
- Email reminder keberangkatan H-1 (opsional, via Laravel Queue).

# **4\. Kebutuhan Non-Fungsional**

| **Kategori**    | **Kebutuhan**                                                                                           |
| --------------- | ------------------------------------------------------------------------------------------------------- |
| Performa        | Halaman utama dan daftar jadwal load < 3 detik pada koneksi standar.                                    |
| Keamanan        | Proteksi CSRF, SQL Injection (Eloquent ORM), XSS (Blade auto-escape). Password di-hash dengan bcrypt.   |
| Responsivitas   | UI responsif: mobile (360px+), tablet (768px+), desktop (1280px+) menggunakan Tailwind CSS breakpoints. |
| Usability       | Navigasi maksimal 3 klik untuk fitur utama. Pesan error/sukses yang informatif pada setiap aksi.        |
| Skalabilitas    | Struktur database dan kode mendukung penambahan fitur tanpa refactor besar (gunakan Service Pattern).   |
| Ketersediaan    | Target uptime 99% untuk penggunaan operasional harian.                                                  |
| Maintainability | Kode mengikuti PSR-12, penggunaan Repository/Service Pattern, dan dokumentasi inline PHPDoc.            |
| Kompatibilitas  | Browser: Chrome 110+, Firefox 110+, Edge 110+, Safari 16+.                                              |

# **5\. Arsitektur & Tech Stack**

## **5.1 Tech Stack Detail**

| **Layer**         | **Teknologi**               | **Keterangan**                                   |
| ----------------- | --------------------------- | ------------------------------------------------ |
| Backend Framework | Laravel 12                  | PHP 8.2+, MVC + Service Pattern.                 |
| Templating        | Blade                       | Engine bawaan Laravel, komponen & layout system. |
| Styling           | Tailwind CSS v3             | Utility-first CSS, dikompilasi via Vite.         |
| Build Tool        | Vite                        | Hot Module Replacement saat development.         |
| Database          | MySQL 8.0                   | Relational DB, diakses via Eloquent ORM.         |
| Auth              | Laravel Breeze / Fortify    | Session-based auth dengan role management.       |
| Authorization     | Spatie Laravel-Permission   | Role & permission management.                    |
| PDF Export        | DomPDF / Barryvdh           | Generate tiket dan laporan PDF.                  |
| Excel Export      | Laravel Excel (Maatwebsite) | Export laporan ke .xlsx.                         |
| Queue             | Laravel Queue (Database)    | Proses email notifikasi asinkron.                |
| Storage           | Laravel Storage (local)     | Upload foto armada & dokumen.                    |

## **5.2 Struktur Direktori Utama**

Mengikuti struktur standar Laravel dengan tambahan Service Layer:

- app/Http/Controllers/ - Controller per modul.
  - JadwalController, PemesananController, LaporanController, dll.
- app/Services/ - Business logic terisolasi dari controller.
  - JadwalService, PemesananService, LaporanService
- app/Models/ - Eloquent Models.
- resources/views/ - Blade templates terorganisir per modul.
  - layouts/, auth/, jadwal/, pemesanan/, laporan/, dashboard/
- routes/web.php - Semua route web dikelompokkan dengan prefix & middleware.
- database/migrations/ - Semua migration database.
- database/seeders/ - Data awal (user admin, rute, armada sample).

# **6\. Desain Database**

## **6.1 Daftar Tabel**

| **Nama Tabel**    | **Deskripsi**                                                                   |
| ----------------- | ------------------------------------------------------------------------------- |
| users             | Data pengguna sistem (admin, pelanggan). Terintegrasi dengan Spatie Permission. |
| roles             | Tabel role (via Spatie): super_admin, admin_operasional, pelanggan.             |
| rutes             | Data rute perjalanan: kota asal, tujuan, durasi, jarak.                         |
| armadas           | Data kendaraan: nama, jenis, plat, kapasitas, status.                           |
| jadwals           | Jadwal keberangkatan: rute_id, armada_id, tanggal, jam, harga, status.          |
| kursis            | Data kursi per armada: nomor kursi, tipe (misal: window/aisle).                 |
| pemesanans        | Data transaksi pemesanan: user_id, jadwal_id, no_booking, status, total.        |
| detail_pemesanans | Penumpang per pemesanan: kursi, nama, NIK, no_hp.                               |
| pembayarans       | Catatan pembayaran: pemesanan_id, jumlah, metode, tanggal_bayar, bukti.         |

## **6.2 ERD Ringkasan Relasi**

- users → pemesanans (1:N) - Satu user memiliki banyak pemesanan.
- rutes → jadwals (1:N) - Satu rute memiliki banyak jadwal keberangkatan.
- armadas → jadwals (1:N) - Satu armada dipakai di banyak jadwal.
- armadas → kursis (1:N) - Satu armada memiliki banyak kursi.
- jadwals → pemesanans (1:N) - Satu jadwal memiliki banyak pemesanan.
- pemesanans → detail_pemesanans (1:N) - Satu pemesanan mencakup beberapa penumpang.
- pemesanans → pembayarans (1:1) - Satu pemesanan memiliki satu data pembayaran.

## **6.3 Skema Kolom Utama**

### **Tabel: jadwals**

| **Kolom**               | **Tipe**        | **Nullable** | **Keterangan**                       |
| ----------------------- | --------------- | ------------ | ------------------------------------ |
| id                      | BIGINT UNSIGNED | No           | Primary Key, Auto Increment          |
| rute_id                 | BIGINT UNSIGNED | No           | FK → rutes.id                        |
| armada_id               | BIGINT UNSIGNED | No           | FK → armadas.id                      |
| tanggal_berangkat       | DATE            | No           | Tanggal keberangkatan                |
| jam_berangkat           | TIME            | No           | Jam keberangkatan                    |
| jam_tiba                | TIME            | Yes          | Estimasi jam tiba                    |
| harga                   | DECIMAL(12,0)   | No           | Harga tiket per orang                |
| sisa_kursi              | INT             | No           | Dihitung dari kapasitas - booked     |
| status                  | ENUM            | No           | tersedia\|penuh\|dibatalkan\|selesai |
| catatan                 | TEXT            | Yes          | Catatan tambahan admin               |
| created_at / updated_at | TIMESTAMP       | Yes          | Otomatis Laravel                     |

### **Tabel: pemesanans**

| **Kolom**               | **Tipe**        | **Nullable** | **Keterangan**                               |
| ----------------------- | --------------- | ------------ | -------------------------------------------- |
| id                      | BIGINT UNSIGNED | No           | Primary Key                                  |
| user_id                 | BIGINT UNSIGNED | No           | FK → users.id (pemesan)                      |
| jadwal_id               | BIGINT UNSIGNED | No           | FK → jadwals.id                              |
| no_booking              | VARCHAR(25)     | No           | Unik, format: TRV-YYYYMMDD-XXXX              |
| jumlah_penumpang        | TINYINT         | No           | Jumlah tiket dipesan                         |
| total_harga             | DECIMAL(14,0)   | No           | Total pembayaran                             |
| status                  | ENUM            | No           | menunggu\|terkonfirmasi\|dibatalkan\|selesai |
| catatan_pembatalan      | TEXT            | Yes          | Alasan pembatalan jika ada                   |
| batas_bayar             | DATETIME        | Yes          | Deadline konfirmasi pembayaran               |
| created_at / updated_at | TIMESTAMP       | Yes          | Otomatis Laravel                             |

# **7\. Daftar Halaman & Routing**

| **Method** | **Route**                  | **Akses**   | **Deskripsi**                                |
| ---------- | -------------------------- | ----------- | -------------------------------------------- |
| GET        | /login                     | Guest       | Halaman login.                               |
| POST       | /login                     | Guest       | Proses autentikasi.                          |
| POST       | /logout                    | Auth        | Logout user.                                 |
| GET        | /dashboard                 | Auth        | Dashboard utama dengan statistik.            |
| GET        | /rute                      | Admin       | Daftar semua rute perjalanan.                |
| GET        | /rute/create               | Admin       | Form tambah rute baru.                       |
| POST       | /rute                      | Admin       | Simpan rute baru.                            |
| GET        | /rute/{id}/edit            | Admin       | Form edit rute.                              |
| PUT        | /rute/{id}                 | Admin       | Update data rute.                            |
| DELETE     | /rute/{id}                 | Admin       | Hapus / nonaktifkan rute.                    |
| GET        | /armada                    | Admin       | Daftar armada kendaraan.                     |
| GET        | /armada/create             | Admin       | Form tambah armada.                          |
| POST       | /armada                    | Admin       | Simpan armada baru.                          |
| GET        | /armada/{id}/edit          | Admin       | Form edit armada.                            |
| PUT        | /armada/{id}               | Admin       | Update data armada.                          |
| GET        | /jadwal                    | Auth        | Daftar jadwal keberangkatan.                 |
| GET        | /jadwal/create             | Admin       | Form buat jadwal baru.                       |
| POST       | /jadwal                    | Admin       | Simpan jadwal baru.                          |
| GET        | /jadwal/{id}               | Auth        | Detail jadwal & sisa kursi.                  |
| GET        | /jadwal/{id}/edit          | Admin       | Form edit jadwal.                            |
| PUT        | /jadwal/{id}               | Admin       | Update jadwal.                               |
| DELETE     | /jadwal/{id}               | Admin       | Batalkan / hapus jadwal.                     |
| GET        | /pemesanan                 | Auth        | Daftar semua pemesanan (admin) / milik user. |
| GET        | /pemesanan/cari            | Auth        | Halaman pencarian jadwal oleh pelanggan.     |
| POST       | /pemesanan                 | Auth        | Buat pemesanan baru.                         |
| GET        | /pemesanan/{id}            | Auth        | Detail pemesanan.                            |
| PUT        | /pemesanan/{id}/konfirmasi | Admin       | Konfirmasi pembayaran.                       |
| PUT        | /pemesanan/{id}/batal      | Auth        | Batalkan pemesanan.                          |
| GET        | /pemesanan/{id}/tiket      | Auth        | Download tiket PDF.                          |
| GET        | /laporan/pemesanan         | Admin       | Laporan daftar pemesanan + filter.           |
| GET        | /laporan/pendapatan        | Admin       | Laporan pendapatan per periode.              |
| GET        | /laporan/export/excel      | Admin       | Export laporan ke Excel.                     |
| GET        | /laporan/export/pdf        | Admin       | Export laporan ke PDF.                       |
| GET        | /user                      | Super Admin | Daftar user terdaftar.                       |
| GET        | /user/create               | Super Admin | Form tambah user.                            |
| POST       | /user                      | Super Admin | Simpan user baru.                            |
| PUT        | /user/{id}                 | Super Admin | Update data user & role.                     |
| DELETE     | /user/{id}                 | Super Admin | Nonaktifkan user.                            |

# **8\. Daftar Halaman UI (Blade Views)**

## **8.1 Struktur Layout**

- layouts/app.blade.php - Layout utama: navbar, sidebar, content area, footer.
- layouts/guest.blade.php - Layout halaman login/register (tanpa sidebar).
- components/ - Komponen reusable: alert, badge-status, modal-konfirmasi, tabel-kosong.

## **8.2 Halaman Utama per Modul**

| **View File**                | **Konten Halaman**                                                 |
| ---------------------------- | ------------------------------------------------------------------ |
| auth/login.blade.php         | Form login dengan email & password.                                |
| dashboard/index.blade.php    | Statistik ringkasan, grafik tren, jadwal hari ini.                 |
| jadwal/index.blade.php       | Tabel jadwal dengan filter tanggal, rute, status.                  |
| jadwal/create.blade.php      | Form buat jadwal: dropdown rute & armada, date-time picker, harga. |
| jadwal/show.blade.php        | Detail jadwal: info perjalanan, denah kursi, daftar pemesan.       |
| jadwal/edit.blade.php        | Form edit jadwal (sama struktur dengan create).                    |
| pemesanan/cari.blade.php     | Form pencarian + hasil jadwal tersedia untuk pelanggan.            |
| pemesanan/create.blade.php   | Form pemesanan: pilih kursi, isi data penumpang, ringkasan harga.  |
| pemesanan/index.blade.php    | Tabel semua pemesanan (admin) atau riwayat (pelanggan).            |
| pemesanan/show.blade.php     | Detail pemesanan: status timeline, data penumpang, tombol aksi.    |
| laporan/pemesanan.blade.php  | Filter & tabel laporan pemesanan, tombol export.                   |
| laporan/pendapatan.blade.php | Grafik & tabel rekap pendapatan.                                   |
| rute/index.blade.php         | Tabel daftar rute + tombol CRUD.                                   |
| armada/index.blade.php       | Tabel daftar armada + status kendaraan.                            |
| user/index.blade.php         | Tabel daftar user + assign role.                                   |

# **9\. Milestone & Estimasi Pengerjaan**

Estimasi durasi pengerjaan untuk 1 developer (solo fullstack):

| **Fase** | **Scope Pekerjaan**                                                                            | **Durasi Est.** | **Deliverable**                                     |
| -------- | ---------------------------------------------------------------------------------------------- | --------------- | --------------------------------------------------- |
| 0        | Setup project: Laravel install, Tailwind, auth scaffolding, Spatie Permission, ERD finalisasi. | 2-3 hari        | Project skeleton, database migration, seeder admin. |
| 1        | Modul Rute & Armada: CRUD lengkap + validasi.                                                  | 2 hari          | CRUD Rute & Armada berfungsi penuh.                 |
| 2        | Modul Jadwal: CRUD jadwal, manajemen kursi, kalender view.                                     | 3-4 hari        | Jadwal dapat dibuat, dilihat, diedit.               |
| 3        | Modul Pemesanan: alur booking pelanggan, konfirmasi admin, generate tiket PDF.                 | 4-5 hari        | End-to-end flow pemesanan berfungsi.                |
| 4        | Modul Laporan: dashboard statistik, laporan, export Excel & PDF.                               | 3 hari          | Dashboard & laporan dapat dieksport.                |
| 5        | Manajemen User, notifikasi in-app, polish UI, testing & bug fix.                               | 3 hari          | Sistem siap demo/deploy.                            |

Total estimasi: ±17-20 hari kerja (full-time).

# **10\. Aturan Validasi Form**

| **Field**        | **Aturan Validasi**                                                               |
| ---------------- | --------------------------------------------------------------------------------- |
| Email (Login)    | required \| email \| max:255 \| exists:users,email                                |
| Password (Login) | required \| string \| min:8                                                       |
| Harga Tiket      | required \| numeric \| min:1000                                                   |
| Tanggal Jadwal   | required \| date \| after_or_equal:today                                          |
| Jam Berangkat    | required \| date_format:H:i                                                       |
| Kapasitas Armada | required \| integer \| min:1 \| max:60                                            |
| No. HP Penumpang | required \| string \| regex:/^08\[0-9\]{8,11}\$/                                  |
| Jumlah Penumpang | required \| integer \| min:1 \| max:sisa_kursi                                    |
| NIK (KTP)        | nullable \| string \| digits:16                                                   |
| Rentang Laporan  | required \| date \| before_or_equal:date_to (from), after_or_equal:date_from (to) |

# **11\. Pertimbangan Keamanan**

- Semua route yang membutuhkan login dilindungi middleware auth.
- Otorisasi role menggunakan Spatie Permission (role:super_admin, role:admin_operasional).
- Policy Laravel untuk memastikan user hanya dapat akses resource miliknya sendiri.
- Semua input divalidasi di sisi server menggunakan Laravel Form Request.
- Output data diescaping otomatis oleh Blade {{ }} untuk mencegah XSS.
- Eloquent ORM mencegah SQL Injection secara default (prepared statements).
- Rate limiting pada endpoint login untuk mencegah brute force (throttle middleware).
- File upload dibatasi tipe (jpg, png, pdf) dan ukuran maksimum (2MB).
- Session invalidation saat logout dan timeout otomatis setelah inaktivitas.

# **12\. Out of Scope - Versi 1.0**

- Pelacakan posisi armada real-time (GPS).
- Sistem review & rating perjalanan oleh pelanggan.
- Multi-bahasa (internasionalisasi) - default Bahasa Indonesia.
- Modul akuntansi & keuangan terintegrasi.

# **13\. Referensi**

- Laravel 12 Documentation - <https://laravel.com/docs/12.x>
- Tailwind CSS v3 Documentation - <https://tailwindcss.com/docs>
- Spatie Laravel Permission - <https://spatie.be/docs/laravel-permission>
- Maatwebsite Laravel Excel - <https://laravel-excel.com>
- Barryvdh Laravel DomPDF - <https://github.com/barryvdh/laravel-dompdf>

_- Akhir Dokumen PRD -_

Sistem Informasi Pengelolaan Pemesanan Travel · Versi 1.0