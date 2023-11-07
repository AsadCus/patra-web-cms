<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use App\Models\User;
use App\Models\Action;
use App\Models\Driver;
use App\Models\Message;
use App\Models\Vehicle;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Division;
use App\Models\Priority;
use App\Models\Attachment;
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

        /* ------------------------------- permission ------------------------------- */
        $permissions = [
            'dashboard',
            'division-index',
            'division-create',
            'division-show',
            'division-edit',
            'division-delete',
            'vehicle-index',
            'vehicle-create',
            'vehicle-show',
            'vehicle-edit',
            'vehicle-delete',
            'source-index',
            'source-create',
            'source-show',
            'source-edit',
            'source-delete',
            'category-index',
            'category-create',
            'category-show',
            'category-edit',
            'category-delete',
            'role-index',
            'role-create',
            'role-show',
            'role-edit',
            'role-delete',

            /* ---------------------------------- admin --------------------------------- */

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
            'driver-index',
            'driver-create',
            'driver-show',
            'driver-edit',
            'driver-delete',
            'manager-index',
            'manager-create',
            'manager-show',
            'manager-edit',
            'manager-delete',
          
            /* --------------------------------- ticket --------------------------------- */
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
            'call-index',
            'call-create',
            'call-show',
            'call-edit',
            'call-delete',
            'omni-index',
            'omni-create',
            'omni-show',
            'omni-edit',
            'omni-delete',
            'caller-index',
        ];

        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission,
            ]);
        }

        $superadmin = Role::where('id', 1)->first();
        $permissionsToAttach = Permission::whereNotIn('name', ['ticket-create', 'ticket-edit', 'ticket-delete'])->get();
        $superadmin->permissions()->attach($permissionsToAttach);

        $admin = Role::where('id', 2)->first();
        $permissionsToAttach = Permission::whereNotIn('name', ['division-index', 'division-create', 'division-show', 'division-edit', 'division-delete', 'vehicle-index', 'vehicle-create', 'vehicle-show', 'vehicle-edit', 'vehicle-delete', 'source-index', 'source-create', 'source-show', 'source-edit', 'source-delete', 'category-index', 'category-create', 'category-show', 'category-edit', 'category-delete', 'ticket-index', 'ticket-create', 'ticket-show', 'ticket-edit', 'ticket-delete', 'ticket-open', 'ticket-forwarding', 'ticket-process', 'ticket-done', 'ticket-closed', 'ticket-reopen', 'activity-index', 'activity-create', 'activity-show', 'activity-edit', 'activity-delete', 'call-index', 'call-create', 'call-show', 'call-edit', 'call-delete', 'omni-index', 'omni-create', 'omni-show', 'omni-edit', 'omni-delete', 'caller-index'])->get();
        $admin->permissions()->attach($permissionsToAttach);

        $admin = Role::where('id', 3)->first();
        $permissionsToAttach = Permission::whereNotIn('name', ['role-index', 'role-create', 'role-show', 'role-edit', 'role-delete', 'admin-index', 'admin-create', 'admin-show', 'admin-edit', 'admin-delete', 'operator-index', 'operator-create', 'operator-show', 'operator-edit', 'operator-delete', 'process-owner-index', 'process-owner-create', 'process-owner-show', 'process-owner-edit', 'process-owner-delete', 'driver-index', 'driver-create', 'driver-show', 'driver-edit', 'driver-delete', 'manager-index', 'manager-create', 'manager-show', 'manager-edit', 'manager-delete'])->get();
        $admin->permissions()->attach($permissionsToAttach);

        $admin = Role::where('id', 4)->first();
        $permissionsToAttach = Permission::whereNotIn('name', ['division-index', 'division-create', 'division-show', 'division-edit', 'division-delete', 'vehicle-index', 'vehicle-create', 'vehicle-show', 'vehicle-edit', 'vehicle-delete', 'source-index', 'source-create', 'source-show', 'source-edit', 'source-delete', 'category-index', 'category-create', 'category-show', 'category-edit', 'category-delete', 'role-index', 'role-create', 'role-show', 'role-edit', 'role-delete', 'admin-index', 'admin-create', 'admin-show', 'admin-edit', 'admin-delete', 'operator-index', 'operator-create', 'operator-show', 'operator-edit', 'operator-delete', 'process-owner-index', 'process-owner-create', 'process-owner-show', 'process-owner-edit', 'process-owner-delete', 'driver-index', 'driver-create', 'driver-show', 'driver-edit', 'driver-delete', 'manager-index', 'manager-create', 'manager-show', 'manager-edit', 'manager-delete'])->get();
        $admin->permissions()->attach($permissionsToAttach);

        /* ------------------------------- superadmin ------------------------------- */
        User::create([
            'name' => 'Superadmin',
            'email' => 'superadmin@par.com',
            'password' => bcrypt('par'),
            'role_id' => 1,
        ]);

        /* ---------------------------------- admin --------------------------------- */
        User::create([
            'name' => 'Admin',
            'email' => 'admin@par.com',
            'password' => bcrypt('par'),
            'role_id' => 2,
        ]);

        /* -------------------------------- operator 1 -------------------------------- */
        User::create([
            'name' => 'Operator 1',
            'email' => 'operator1@par.com',
            'password' => bcrypt('par'),
            'role_id' => 3,
        ]);

        /* -------------------------------- operator 2 -------------------------------- */
        User::create([
            'name' => 'Operator 2',
            'email' => 'operator2@par.com',
            'password' => bcrypt('par'),
            'role_id' => 3,
        ]);

        /* ----------------------------- process owner 1 ---------------------------- */
        User::create([
            'name' => 'Process Owner 1',
            'email' => 'processowner1@par.com',
            'password' => bcrypt('par'),
            'role_id' => 4,
            'division_id' => 1,
        ]);

        /* ----------------------------- process owner 2 ---------------------------- */
        User::create([
            'name' => 'Process Owner 2',
            'email' => 'processowner2@par.com',
            'password' => bcrypt('par'),
            'role_id' => 4,
            'division_id' => 2,
        ]);

        /* --------------------------------- manager -------------------------------- */
        User::create([
            'name' => 'Manager',
            'email' => 'manager@par.com',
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
            ['open', 'ACT1', 'Open', null, '#71DD37'],
            ['forwarding', 'ACT2', 'Forwarding', 'Forwarded', '#03C3EC'],
            ['process', 'ACT3', 'Process', null, '#FFAB00'],
            ['done', 'ACT4', 'Done', null, '#696CFF'],
            ['closed', 'ACT5', 'Closed', null, '#8592A3'],
            ['reopen', 'ACT6', 'Reopen', null, '#FF3E1D'],
        ];

        foreach ($activities as $activity) {
            Activity::create([
                'name' => $activity[0],
                'activity_code' => $activity[1],
                'public_name' => $activity[2],
                'after_status' => $activity[3],
                'color' => $activity[4],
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

        /* ---------------------------------- action ---------------------------------- */
        $actions = [
            ['Send Email', 'send_email'],
            ['Send SMS', 'send_sms'],
        ];

        foreach ($actions as $action) {
            Action::create([
                'name' => $action[0],
                'method' => $action[1],
            ]);
        }

        /* ---------------------------------- message ---------------------------------- */
        $messages = [
            ['Pemberitahuan Status Ticket', 'Lorem ipsum dolor sit amet #subject# consectetur adipiscing elit metus', 'subject'],
            ['Lorem ipsum dolor', 'Lorem ipsum dolor sit amet #subject# consectetur adipiscing elit metus', 'subject'],
        ];

        foreach ($messages as $message) {
            Message::create([
                'subject' => $message[0],
                'message' => $message[1],
                'formula' => $message[1],
            ]);
        }

        $this->call(ProvincesTableSeeder::class);
        $this->call(CitiesTableSeeder::class);
        $this->call(DistrictsTableSeeder::class);
        $this->call(SubdistrictsTableSeeder::class);
    }
}
