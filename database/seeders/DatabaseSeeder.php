<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Rute;
use App\Models\Armada;
use App\Models\Kursi;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 3 roles: super_admin, admin_operasional, pelanggan
        $roleSuperAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $roleAdminOps = Role::firstOrCreate(['name' => 'admin_operasional']);
        $rolePelanggan = Role::firstOrCreate(['name' => 'pelanggan']);

        // Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@travel.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $superAdmin->assignRole($roleSuperAdmin);

        // Admin Operasional
        $adminOps = User::create([
            'name' => 'Admin Operasional',
            'email' => 'operator@travel.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $adminOps->assignRole($roleAdminOps);

        // Pelanggan Demo
        $pelanggan = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $pelanggan->assignRole($rolePelanggan);

        // 3 data rute contoh
        Rute::create([
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Bandung',
            'durasi_menit' => 150,
            'jarak_km' => 150.5,
            'is_aktif' => true,
        ]);

        Rute::create([
            'kota_asal' => 'Surabaya',
            'kota_tujuan' => 'Malang',
            'durasi_menit' => 120,
            'jarak_km' => 95.0,
            'is_aktif' => true,
        ]);

        Rute::create([
            'kota_asal' => 'Semarang',
            'kota_tujuan' => 'Yogyakarta',
            'durasi_menit' => 180,
            'jarak_km' => 130.0,
            'is_aktif' => true,
        ]);

        // 2 data armada contoh + auto-generate kursi
        $armadas = [
            ['nama' => 'Travelers X1', 'jenis' => 'Minibus', 'plat_nomor' => 'B 1234 ABC', 'kapasitas' => 12, 'status' => 'aktif'],
            ['nama' => 'Travelers X2', 'jenis' => 'Minibus', 'plat_nomor' => 'D 5678 DEF', 'kapasitas' => 14, 'status' => 'aktif'],
        ];

        $letters = ['A', 'B', 'C', 'D'];

        foreach ($armadas as $armadaData) {
            $armada = Armada::create($armadaData);

            for ($i = 0; $i < $armada->kapasitas; $i++) {
                $row = floor($i / 4) + 1;
                $col = $i % 4;
                $nomor_kursi = $letters[$col] . $row;
                $tipe = in_array($col, [1, 2]) ? 'aisle' : 'window';

                Kursi::create([
                    'armada_id' => $armada->id,
                    'nomor_kursi' => $nomor_kursi,
                    'tipe' => $tipe,
                ]);
            }
        }

        // ==========================================
        // DUMMY DATA JADWAL
        // ==========================================
        $rutes = Rute::all();
        $armada1 = Armada::where('plat_nomor', 'B 1234 ABC')->first();
        $armada2 = Armada::where('plat_nomor', 'D 5678 DEF')->first();

        // Jadwal 1: Hari ini, Rute Jakarta-Bandung
        $jadwal1 = Jadwal::create([
            'rute_id' => $rutes[0]->id,
            'armada_id' => $armada1->id,
            'tanggal_berangkat' => Carbon::today()->format('Y-m-d'),
            'jam_berangkat' => '08:00:00',
            'jam_tiba' => '10:30:00',
            'harga' => 120000,
            'sisa_kursi' => $armada1->kapasitas,
            'status' => 'tersedia',
            'catatan' => 'Berangkat on time',
        ]);

        // Jadwal 2: Besok, Rute Surabaya-Malang
        $jadwal2 = Jadwal::create([
            'rute_id' => $rutes[1]->id,
            'armada_id' => $armada2->id,
            'tanggal_berangkat' => Carbon::tomorrow()->format('Y-m-d'),
            'jam_berangkat' => '09:00:00',
            'jam_tiba' => '11:00:00',
            'harga' => 85000,
            'sisa_kursi' => $armada2->kapasitas,
            'status' => 'tersedia',
        ]);

        // Jadwal 3: Lusa, Rute Semarang-Yogyakarta
        $jadwal3 = Jadwal::create([
            'rute_id' => $rutes[2]->id,
            'armada_id' => $armada1->id,
            'tanggal_berangkat' => Carbon::today()->addDays(2)->format('Y-m-d'),
            'jam_berangkat' => '13:00:00',
            'jam_tiba' => '16:00:00',
            'harga' => 150000,
            'sisa_kursi' => $armada1->kapasitas,
            'status' => 'tersedia',
        ]);

        // ==========================================
        // DUMMY DATA PEMESANAN & PEMBAYARAN
        // ==========================================
        
        // Pemesanan 1 (Dikonfirmasi/Selesai Pembayaran)
        $kursiJadwal1 = Kursi::where('armada_id', $armada1->id)->take(2)->get();
        $pemesanan1 = Pemesanan::create([
            'user_id' => $pelanggan->id,
            'jadwal_id' => $jadwal1->id,
            'no_booking' => 'TRV' . strtoupper(Str::random(6)),
            'jumlah_penumpang' => 2,
            'total_harga' => $jadwal1->harga * 2,
            'status' => 'lunas',
            'batas_bayar' => Carbon::now()->addHours(2),
        ]);

        // Detail Penumpang 1
        foreach ($kursiJadwal1 as $index => $kursi) {
            DetailPemesanan::create([
                'pemesanan_id' => $pemesanan1->id,
                'kursi_id' => $kursi->id,
                'nama_penumpang' => 'Penumpang ' . ($index + 1),
                'nik' => '320' . rand(1000000000000, 9999999999999),
                'no_hp' => '0812' . rand(10000000, 99999999),
            ]);
        }
        
        // Update Sisa Kursi
        $jadwal1->decrement('sisa_kursi', 2);

        // Pembayaran 1
        Pembayaran::create([
            'pemesanan_id' => $pemesanan1->id,
            'jumlah' => $pemesanan1->total_harga,
            'metode_pembayaran' => 'transfer_bank',
            'tanggal_bayar' => Carbon::now()->subHours(1),
            'bukti_pembayaran' => null, // Dummy no image
            'status' => 'lunas'
        ]);

        // Pemesanan 2 (Pending)
        $kursiJadwal2 = Kursi::where('armada_id', $armada2->id)->take(1)->get();
        $pemesanan2 = Pemesanan::create([
            'user_id' => $pelanggan->id,
            'jadwal_id' => $jadwal2->id,
            'no_booking' => 'TRV' . strtoupper(Str::random(6)),
            'jumlah_penumpang' => 1,
            'total_harga' => $jadwal2->harga * 1,
            'status' => 'menunggu_pembayaran',
            'batas_bayar' => Carbon::now()->addHours(2),
        ]);

        DetailPemesanan::create([
            'pemesanan_id' => $pemesanan2->id,
            'kursi_id' => $kursiJadwal2[0]->id,
            'nama_penumpang' => 'Siti Aminah',
            'nik' => '320' . rand(1000000000000, 9999999999999),
            'no_hp' => '0813' . rand(10000000, 99999999),
        ]);

        $jadwal2->decrement('sisa_kursi', 1);

        // Pembayaran 2 (Menunggu Konfirmasi)
        Pembayaran::create([
            'pemesanan_id' => $pemesanan2->id,
            'jumlah' => $pemesanan2->total_harga,
            'metode_pembayaran' => 'qris',
            'tanggal_bayar' => Carbon::now(),
            'status' => 'pending'
        ]);
        
        // Selesai dummy data
    }
}
