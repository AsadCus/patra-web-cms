<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Activity;
use App\Models\Role;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            ['Superadmin', 'Lorem ipsum dolor sit amet consectetur'],
            ['Admin', 'Sollicitudin posuere mollis'],
            ['Operator', 'Nec dignissim nibh suspendisse nulla'],
            ['Driver', 'Nec dignissim nibh'],
            ['Process Owner', 'Nec dignissim nibh'],
            ['Technician', 'Nec dignissim nibh'],
        ];
        
        foreach ($roles as $role) {
            Role::create([
                'name' => $role[0],
                'desc' => $role[1],
            ]);
        }

        User::create([
            'name' => 'Superadmin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt(12345678),
            'role_id' => 1,
        ]);

        $activities = [
            ['Lorem ipsum consectetur adipiscing', 'ACT00001', 'Lorem ipsum'],
            ['Laoreet curabitur vehicula', 'ACT00002', 'Laoreet curabitur'],
            ['Libero cubilia porttitor', 'ACT00003', 'Libero'],
            ['Nec dignissim consequat ullamcorper habitasse', 'ACT00004', 'Nec dignissim'],
            ['Sollicitudin posuere', 'ACT00005', 'Sollicitudin'],
        ];
        
        foreach ($activities as $activity) {
            Activity::create([
                'name' => $activity[0],
                'activity_code' => $activity[1],
                'public_name' => $activity[2],
            ]);
        }
    }
}
