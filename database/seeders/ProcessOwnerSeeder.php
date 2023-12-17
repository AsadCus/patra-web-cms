<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProcessOwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Process Owner 1',
            'email' => 'processowner1@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 4,
            'division_id' => 1,
        ]);

        User::create([
            'name' => 'Process Owner 2',
            'email' => 'processowner2@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 4,
            'division_id' => 2,
        ]);
    }
}
