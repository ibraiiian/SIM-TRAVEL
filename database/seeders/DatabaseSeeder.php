<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Rute;
use App\Models\Armada;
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
        $roleSuperAdmin = Role::create(['name' => 'super_admin']);
        Role::create(['name' => 'admin_operasional']);
        Role::create(['name' => 'pelanggan']);

        // 1 user Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@travel.com',
            'password' => Hash::make('password'),
        ]);
        $superAdmin->assignRole($roleSuperAdmin);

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

        // 2 data armada contoh
        Armada::create([
            'nama' => 'Travelers X1',
            'jenis' => 'Minibus',
            'plat_nomor' => 'B 1234 ABC',
            'kapasitas' => 12,
            'status' => 'aktif',
        ]);

        Armada::create([
            'nama' => 'Travelers X2',
            'jenis' => 'Minibus',
            'plat_nomor' => 'D 5678 DEF',
            'kapasitas' => 14,
            'status' => 'aktif',
        ]);
    }
}
