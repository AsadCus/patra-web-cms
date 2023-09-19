<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use App\Models\User;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Priority;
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
            'dashboard',
            'role-index',
            'role-create',
            'role-show',
            'role-edit',
            'role-delete',
            'vehicle-index',
            'vehicle-create',
            'vehicle-show',
            'vehicle-edit',
            'vehicle-delete',
            'driver-index',
            'driver-create',
            'driver-show',
            'driver-edit',
            'driver-delete',
            'category-index',
            'category-create',
            'category-show',
            'category-edit',
            'category-delete',
            'ticket-index',
            'ticket-create',
            'ticket-show',
            'ticket-edit',
            'ticket-delete',
            'ticket-open',
            'ticket-forwading',
            'ticket-process',
            'ticket-done',
            'ticket-closed',
            'ticket-reopen',
            'activity-index',
            'activity-create',
            'activity-show',
            'activity-edit',
            'activity-delete',
            'division-index',
            'division-create',
            'division-show',
            'division-edit',
            'division-delete',
            'admin-index',
            'admin-create',
            'admin-show',
            'admin-edit',
            'admin-delete',
            'operator-index',
            'operator-create',
            'operator-show',
            'operator-edit',
            'operator-delete',
            'process-owner-index',
            'process-owner-create',
            'process-owner-show',
            'process-owner-edit',
            'process-owner-delete',
        ];
        
        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission,
            ]);
        }

        $priorities = [
            'low',
            'medium',
            'high',
        ];
        
        foreach ($priorities as $priority) {
            Priority::create([
                'name' => $priority,
            ]);
        }

        $superadminRole = Role::find(1);

        foreach ($permissions as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            $superadminRole->permissions()->attach($permission);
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
