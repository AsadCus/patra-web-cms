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
        /* ---------------------------------- role ---------------------------------- */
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
            'call-index',
            'call-create',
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
            'call-index',
            'call-create',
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
            'call-index',
            'call-create',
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
            'call-index',
            'call-create',
        ];

        foreach ($processOwnerPermissions as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            $processOwnerRole->permissions()->attach($permission);
        }

        /* ------------------------------- superadmin ------------------------------- */
        User::create([
            'name' => 'Superadmin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 1,
        ]);

        /* ---------------------------------- admin --------------------------------- */
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 2,
        ]);

        /* -------------------------------- operator -------------------------------- */
        User::create([
            'name' => 'Operator',
            'email' => 'operator@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 3,
        ]);

        /* ----------------------------- process owner 1 ---------------------------- */
        User::create([
            'name' => 'Process Owner 1',
            'email' => 'processowner1@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 4,
            'division_id' => 1,
        ]);

        /* ----------------------------- process owner 2 ---------------------------- */
        User::create([
            'name' => 'Process Owner 2',
            'email' => 'processowner2@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 4,
            'division_id' => 2,
        ]);
        
        /* --------------------------------- manager -------------------------------- */
        User::create([
            'name' => 'Manager',
            'email' => 'manager@gmail.com',
            'password' => bcrypt('par'),
            'role_id' => 6,
        ]);

        /* -------------------------------- priority -------------------------------- */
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

        /* -------------------------------- activity -------------------------------- */
        $activities = [
            ['open', 'ACT1', 'Open', '#71DD37'],
            ['forwarding', 'ACT2', 'Forwarding', 'Forwarded', '#03C3EC'],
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

        /* ---------------------------------- role ---------------------------------- */
        $divisions = [
            ['Customer Service Division', 'Divisi ini bertanggung jawab untuk menangani pertanyaan umum, permintaan bantuan, dan masalah pelanggan.'],
            ['Technical Support Division', 'Divisi ini memiliki agen yang memiliki pengetahuan teknis yang mendalam tentang produk atau layanan perusahaan.'],
            ['Human Resources Division', 'Divisi ini mengurus rekrutmen, pelatihan, penilaian kinerja, dan semua masalah SDM yang terkait.'],
        ];
        
        foreach ($divisions as $division) {
            Division::create([
                'name' => $division[0],
                'desc' => $division[1],
            ]);
        }
    }
}
