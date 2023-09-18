<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use App\Models\User;
use App\Models\Activity;
use App\Models\Permission;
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
            ['Process Owner', 'Nec dignissim nibh'],
            ['Driver', 'Nec dignissim nibh'],
        ];
        
        foreach ($roles as $role) {
            Role::create([
                'name' => $role[0],
                'desc' => $role[1],
            ]);
        }

        $permissions = [
            'vehicle-index',
            'vehicle-create',
            'vehicle-show',
            'vehicle-edit',
            'vehicle-delete',
        ];
        
        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission,
            ]);
        }

        foreach ($roles as $roleName) {
            $role = Role::where('name', $roleName)->first();

            foreach ($permissions as $permissionName) {
                $permission = Permission::where('name', $permissionName)->first();
                $role->permissions()->attach($permission);
            }
        }

        User::create([
            'name' => 'Superadmin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt(12345678),
            'role_id' => 1,
        ]);

        $activities = [
            ['open', 'ACT1', 'Open'],
            ['forwading', 'ACT2', 'Forwading'],
            ['process', 'ACT3', 'Process'],
            ['done', 'ACT4', 'Done'],
            ['closed', 'ACT5', 'Closed'],
            ['reopen', 'ACT6', 'Reopen'],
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
