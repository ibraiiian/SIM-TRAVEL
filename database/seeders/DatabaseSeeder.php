<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Rute;
use App\Models\Armada;
use App\Models\Kursi;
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
    }
}
