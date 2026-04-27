<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Buat role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $tpkRole = Role::firstOrCreate(['name' => 'TPK']);
        $superadminRole = Role::firstOrCreate(['name' => 'superadmin']);

        // Tambahkan data manajemens (agar tidak error FK)
        DB::table('manajemens')->insertOrIgnore([
            [
                'NIK' => '9999999999999999',
                'nama' => 'DPPKB Kota Parepare',
                'kecamatan' => 'Bacukiki Barat',
                'kelurahan' => 'Bumi Harapan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'NIK' => '2727272727272727',
                'nama' => 'Super Admin',
                'kecamatan' => 'Kecamatan Super',
                'kelurahan' => 'Kelurahan Super',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Jika mau tambahkan TPK juga, tambahkan di sini:
            // [
            //     'NIK' => '9876543210987654',
            //     'nama' => 'TPK',
            //     'kecamatan' => 'Contoh Kecamatan',
            //     'kelurahan' => 'Contoh Kelurahan',
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ],
        ]);

        // Buat user dan assign role

        $admin = User::firstOrCreate(
            ['NIK' => '9999999999999999'],
            [
                'name' => 'DPPKB Kota Parepare',
                'email' => 'DPPKBKotaParepare@example.com',
                'password' => bcrypt('password'),
            ]
        );
        $admin->assignRole($adminRole);

        $superadmin = User::firstOrCreate(
            ['NIK' => '2727272727272727'],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'password' => bcrypt('password'),
            ]
        );
        $superadmin->assignRole($superadminRole);

        // Jika mau aktifkan TPK, uncomment dan sesuaikan di bawah ini
        // $tpk = User::firstOrCreate(
        //     ['NIK' => '9876543210987654'],
        //     [
        //         'name' => 'TPK',
        //         'email' => 'tpk@example.com',
        //         'password' => bcrypt('password'),
        //     ]
        // );
        // $tpk->assignRole($tpkRole);
    }
}
