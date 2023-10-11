<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use App\Models\User;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Priority;
use App\Models\Attachment;
use App\Models\Division;
use App\Models\FileUpload;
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
            'Superadmin',
            'Admin',
            'Operator',
            'Process Owner',
            'Driver',
            'Manager',
        ];
        
        foreach ($roles as $role) {
            Role::create([
                'name' => $role,
                'desc' => 'Lorem ipsum dolor sit amet consectetur',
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
            'ticket-forwarding',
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
            'manager-index',
            'manager-create',
            'manager-show',
            'manager-edit',
            'manager-delete',
            'source-index',
            'source-create',
            'source-show',
            'source-edit',
            'source-delete',
        ];

        $superAdminPermissions = [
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
            'ticket-show',
            'ticket-open',
            'ticket-forwarding',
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
            'manager-index',
            'manager-create',
            'manager-show',
            'manager-edit',
            'manager-delete',
            'source-index',
            'source-create',
            'source-show',
            'source-edit',
            'source-delete',
        ];
        
        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission,
            ]);
        }

        $superadminRole = Role::where('name', 'Superadmin')->first();

        foreach ($superAdminPermissions as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            $superadminRole->permissions()->attach($permission);
        }

        $adminRole = Role::where('name', 'Admin')->first();

        $adminPermissions = [
            'dashboard',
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
            'ticket-forwarding',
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

        foreach ($adminPermissions as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            $adminRole->permissions()->attach($permission);
        }

        $operatorRole = Role::where('name', 'Operator')->first();

        $operatorPermissions = [
            'dashboard',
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
            'ticket-forwarding',
            'ticket-process',
            'ticket-done',
            'ticket-closed',
            'ticket-reopen',
            'division-index',
            'division-create',
            'division-show',
            'division-edit',
            'division-delete',
        ];

        foreach ($operatorPermissions as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            $operatorRole->permissions()->attach($permission);
        }

        $processOwnerRole = Role::where('name', 'Process Owner')->first();

        $processOwnerPermissions = [
            'dashboard',
            'ticket-index',
            'ticket-create',
            'ticket-show',
            'ticket-edit',
            'ticket-delete',
            'ticket-open',
            'ticket-forwarding',
            'ticket-process',
            'ticket-done',
            'ticket-closed',
            'ticket-reopen',
        ];

        foreach ($processOwnerPermissions as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            $processOwnerRole->permissions()->attach($permission);
        }

        User::create([
            'name' => 'Superadmin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 1,
        ]);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 2,
        ]);

        User::create([
            'name' => 'Operator',
            'email' => 'operator@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 3,
        ]);

        User::create([
            'name' => 'Process Owner',
            'email' => 'processowner@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 4,
            'division_id' => 1,
        ]);
        
        User::create([
            'name' => 'Driver',
            'email' => 'driver@gmail.com',
            'password' => bcrypt('par'),
            'phone_number' => '123456789',
            'gender' => 'men',
            'role_id' => 5,
        ]);

        User::create([
            'name' => 'Manager',
            'email' => 'manager@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 6,
        ]);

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

        FileUpload::create([
            'name' => 'driver',
            'table_ref' => 'drivers',
            'pk_ref' => 'id',
        ]);

        Attachment::create([
            'file_upload_id' => 1,
            'file_name' => '20230918153406-toodrunk.jpg',
            'file_path' => 'https://patrajasa.spero-lab.id/attachments/tickets/',
            'file_hash' => '8e2fec9f729fc71ee499d4eefb3886792e73a5ebb23553f8ce8f8dad8fd775aa.jpg',
        ]);

        Driver::create([
            'user_id' => 5,
            'driver_code' => 'DRIVER1',
            'file_upload_id' => 1,
        ]);

        Vehicle::create([
            'name' => 'Nissan S15',
            'vehicle_type' => 'Car',
            'production_year' => '2023',
            'model' => 'Sedan',
            'brand' => 'Nissan',
            'number_plate' => 'A 2828 ABC',
            'file_upload_id' => 1,
        ]);

        $activities = [
            ['open', 'ACT1', 'Open', '#71DD37'],
            ['forwarding', 'ACT2', 'Forwarding', '#03C3EC'],
            ['process', 'ACT3', 'Process', '#FFAB00'],
            ['done', 'ACT4', 'Done', '#696CFF'],
            ['closed', 'ACT5', 'Closed', '#8592A3'],
            ['reopen', 'ACT6', 'Re-Open', '#FF3E1D'],
        ];
        
        foreach ($activities as $activity) {
            Activity::create([
                'name' => $activity[0],
                'activity_code' => $activity[1],
                'public_name' => $activity[2],
                'color' => $activity[3],
            ]);
        }

        Category::create([
            'name' => 'Perbaikan Kendaraan',
            'acronym' => 'PK',
            'icon_url' => '<svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M135.2 117.4L109.1 192H402.9l-26.1-74.6C372.3 104.6 360.2 96 346.6 96H165.4c-13.6 0-25.7 8.6-30.2 21.4zM39.6 196.8L74.8 96.3C88.3 57.8 124.6 32 165.4 32H346.6c40.8 0 77.1 25.8 90.6 64.3l35.2 100.5c23.2 9.6 39.6 32.5 39.6 59.2V400v48c0 17.7-14.3 32-32 32H448c-17.7 0-32-14.3-32-32V400H96v48c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V400 256c0-26.7 16.4-49.6 39.6-59.2zM128 288a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm288 32a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/></svg>',
            'priority_id' => '1',
            'range_time' => '2023-12-12 12:00:00',
            'input_location' => '1',
            'input_file' => '1',
            'input_number_plate' => '1',
            'input_driver_code' => '1',
        ]);

        $divisions = [
            'GA',
            'HRD',
            'Accounting',
            'Operasional Bisnis',
        ];
        
        foreach ($divisions as $division) {
            Division::create([
                'name' => $division,
                'desc' => 'Lorem ipsum dolor sit amet consectetur',
            ]);
        }
    }
}
