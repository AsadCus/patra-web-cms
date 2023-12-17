<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Manager 1',
            'email' => 'manager1@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 6,
        ]);

        User::create([
            'name' => 'Manager 2',
            'email' => 'manager2@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 6,
        ]);
    }
}
