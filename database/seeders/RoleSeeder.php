<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['Superadmin', 'Superadmin adalah pemegang peran tertinggi dalam sistem, dengan akses penuh untuk mengelola dan mengendalikan semua aspek dan fitur dalam platform atau aplikasi.'],
            ['Admin', 'Admin Pengelola Pengguna adalah individu yang bertanggung jawab untuk mengelola akun pengguna, memberikan izin akses, dan memantau aktivitas pengguna dalam sistem atau aplikasi.'],
            ['Operator', 'Operator CMS mengelola konten dalam sistem untuk menjaga kebaruan dan relevansi informasi.'],
            ['Process Owner', 'Operator CMS mengelola konten dalam sistem untuk menjaga kebaruan dan relevansi informasi.'],
            ['Driver', 'Driver adalah individu yang bertugas mengemudikan kendaraan untuk tujuan pengiriman atau transportasi.'],
            ['Manager', 'Manager adalah pemimpin yang mengelola dan mengkoordinasikan aktivitas tim.'],
        ];

        foreach ($roles as $role) {
            Role::create([
                'name' => $role[0],
                'desc' => $role[1],
            ]);
        }
    }
}
