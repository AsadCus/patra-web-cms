<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Icon;
use App\Models\Role;
use App\Models\User;
use App\Models\Action;
use App\Models\Message;
use App\Models\Activity;
use App\Models\Division;
use App\Models\Category;
use App\Models\Priority;
use App\Models\Permission;
use App\Models\Label;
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
            'dashboard-ticket',
            'dashboard-call',
            'dashboard-omni',
            'dashboard-admin',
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
            'ticket-call-index',
            'ticket-omni-index',
            'activity-index',
            'activity-create',
            'activity-show',
            'activity-edit',
            'activity-delete',
            'call-index',
            'omni-index',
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
        $permissionsToAttach = Permission::whereNotIn('name', ['dashboard-ticket', 'dashboard-call', 'dashboard-omni', 'division-index', 'division-create', 'division-show', 'division-edit', 'division-delete', 'vehicle-index', 'vehicle-create', 'vehicle-show', 'vehicle-edit', 'vehicle-delete', 'source-index', 'source-create', 'source-show', 'source-edit', 'source-delete', 'category-index', 'category-create', 'category-show', 'category-edit', 'category-delete', 'ticket-index', 'ticket-create', 'ticket-show', 'ticket-edit', 'ticket-delete', 'ticket-open', 'ticket-forwarding', 'ticket-process', 'ticket-done', 'ticket-closed', 'ticket-reopen', 'ticket-call-index', 'ticket-omni-index', 'activity-index', 'activity-create', 'activity-show', 'activity-edit', 'activity-delete', 'call-index', 'omni-index'])->get();
        $admin->permissions()->attach($permissionsToAttach);

        $admin = Role::where('id', 3)->first();
        $permissionsToAttach = Permission::whereNotIn('name', ['dashboard-admin', 'role-index', 'role-create', 'role-show', 'role-edit', 'role-delete', 'admin-index', 'admin-create', 'admin-show', 'admin-edit', 'admin-delete', 'operator-index', 'operator-create', 'operator-show', 'operator-edit', 'operator-delete', 'process-owner-index', 'process-owner-create', 'process-owner-show', 'process-owner-edit', 'process-owner-delete', 'driver-index', 'driver-create', 'driver-show', 'driver-edit', 'driver-delete', 'manager-index', 'manager-create', 'manager-show', 'manager-edit', 'manager-delete'])->get();
        $admin->permissions()->attach($permissionsToAttach);

        $admin = Role::where('id', 4)->first();
        $permissionsToAttach = Permission::whereNotIn('name', ['dashboard-call', 'dashboard-omni', 'dashboard-admin', 'division-index', 'division-create', 'division-show', 'division-edit', 'division-delete', 'vehicle-index', 'vehicle-create', 'vehicle-show', 'vehicle-edit', 'vehicle-delete', 'source-index', 'source-create', 'source-show', 'source-edit', 'source-delete', 'category-index', 'category-create', 'category-show', 'category-edit', 'category-delete', 'role-index', 'role-create', 'role-show', 'role-edit', 'role-delete', 'admin-index', 'admin-create', 'admin-show', 'admin-edit', 'admin-delete', 'operator-index', 'operator-create', 'operator-show', 'operator-edit', 'operator-delete', 'process-owner-index', 'process-owner-create', 'process-owner-show', 'process-owner-edit', 'process-owner-delete', 'driver-index', 'driver-create', 'driver-show', 'driver-edit', 'driver-delete', 'manager-index', 'manager-create', 'manager-show', 'manager-edit', 'manager-delete'])->get();
        $admin->permissions()->attach($permissionsToAttach);

        /* ------------------------------- superadmin ------------------------------- */
        User::create([
            'name' => 'Mulyono Najmudin',
            'email' => 'superadmin@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 1,
        ]);

        /* ---------------------------------- admin --------------------------------- */
        User::create([
            'name' => 'Mahesa Wacana',
            'email' => 'admin@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 2,
        ]);

        /* -------------------------------- operator 1 -------------------------------- */
        User::create([
            'name' => 'Zulaikha Purnawati',
            'email' => 'operator1@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2000'
        ]);

        /* -------------------------------- operator 2 -------------------------------- */
        User::create([
            'name' => 'Cemeti Megantara',
            'email' => 'operator2@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2001'
        ]);

        /* -------------------------------- operator 3 -------------------------------- */
        User::create([
            'name' => 'Salman Sitorus',
            'email' => 'operator3@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2002'
        ]);

        User::create([
            'name' => 'Anindita Kristiyanthi',
            'email' => 'anin.dita@par.co.id',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2006'
        ]);

        User::create([
            'name' => 'Dwiyana Oktafia',
            'email' => 'dwiyana.oktafia@par.co.id',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2005'
        ]);

        User::create([
            'name' => 'Ribka Yuni Supatri',
            'email' => 'ribka.yuni@par.co.id',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2004'
        ]);

        User::create([
            'name' => 'Mohhamd Fadli R',
            'email' => 'M.fadli@par.co.id',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2003'
        ]);

        User::create([
            'name' => 'Sahrul',
            'email' => 'Sah.rul@par.co.id',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2002'
        ]);

        User::create([
            'name' => 'Mochamad Ramdan Akbar',
            'email' => 'm.ramdan@par.co.id',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2001'
        ]);
        User::create([
            'name' => 'Arya Akmal Firdaus',
            'email' => 'arya.firdaus@par.co.id',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2000'
        ]);

        /* ----------------------------- process owner 1 ---------------------------- */
        User::create([
            'name' => 'Kusuma Maheswara',
            'email' => 'processowner1@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 4,
            'division_id' => 1,
        ]);

        /* ----------------------------- process owner 2 ---------------------------- */
        User::create([
            'name' => 'Gandewa Napitupulu',
            'email' => 'processowner2@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 4,
            'division_id' => 2,
        ]);

        /* --------------------------------- manager -------------------------------- */
        User::create([
            'name' => 'Oskar Thamrin',
            'email' => 'manager1@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 6,
        ]);

        /* --------------------------------- manager -------------------------------- */
        User::create([
            'name' => 'Candra Saputra',
            'email' => 'manager2@prima.com',
            'password' => bcrypt('Prima@123456'),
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
            ['Customer Service Division', 'CSD', 'Divisi ini bertanggung jawab untuk menangani pertanyaan umum, permintaan bantuan, dan masalah pelanggan.'],
            ['Technical Support Division', 'TSD', 'Divisi ini memiliki agen yang memiliki pengetahuan teknis yang mendalam tentang produk atau layanan perusahaan.'],
            ['Human Resources Division', 'HRD', 'Divisi ini mengurus rekrutmen, pelatihan, penilaian kinerja, dan semua masalah SDM yang terkait.'],
        ];

        foreach ($divisions as $division) {
            Division::create([
                'name' => $division[0],
                'acronym' => $division[1],
                'desc' => $division[2],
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

        /* ---------------------------------- icon ---------------------------------- */
        $icons = [
            ['Star', '<svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 576 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg>'],
            ['Heart', '<svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M47.6 300.4L228.3 469.1c7.5 7 17.4 10.9 27.7 10.9s20.2-3.9 27.7-10.9L464.4 300.4c30.4-28.3 47.6-68 47.6-109.5v-5.8c0-69.9-50.5-129.5-119.4-141C347 36.5 300.6 51.4 268 84L256 96 244 84c-32.6-32.6-79-47.5-124.6-39.9C50.5 55.6 0 115.2 0 185.1v5.8c0 41.5 17.2 81.2 47.6 109.5z"/></svg>'],
            ['Car', '<svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M135.2 117.4L109.1 192H402.9l-26.1-74.6C372.3 104.6 360.2 96 346.6 96H165.4c-13.6 0-25.7 8.6-30.2 21.4zM39.6 196.8L74.8 96.3C88.3 57.8 124.6 32 165.4 32H346.6c40.8 0 77.1 25.8 90.6 64.3l35.2 100.5c23.2 9.6 39.6 32.5 39.6 59.2V400v48c0 17.7-14.3 32-32 32H448c-17.7 0-32-14.3-32-32V400H96v48c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V400 256c0-26.7 16.4-49.6 39.6-59.2zM128 288a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm288 32a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/></svg>'],
            ['Truck', '<svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 640 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M48 0C21.5 0 0 21.5 0 48V368c0 26.5 21.5 48 48 48H64c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 114.7c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H48zM416 160h50.7L544 237.3V256H416V160zM112 416a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm368-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/></svg>'],
            ['Phone', '<svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/></svg>'],
        ];

        foreach ($icons as $icon) {
            Icon::create([
                'name' => $icon[0],
                'svg' => $icon[1],
            ]);
        }

        /* ---------------------------------- label ---------------------------------- */
        $labels = [
            ['Available', 'online', 'avail', 'success'],
            ['Away', 'away', 'away', 'warning'],
            ['Do not disturb', 'busy', 'oof', 'dark'],
            ['Lunch', 'away', 'custom1', 'info'],
            ['Business Trip', 'busy', 'custom2', 'danger'],
            ['Offline', 'offline', 'oof', 'dark'],
        ];

        foreach ($labels as $label) {
            Label::create([
                'label' => $label[0],
                'status_label' => $label[1],
                'default_label' => $label[2],
                'color' => $label[3],
            ]);
        }

        $this->call(ProvincesTableSeeder::class);
        $this->call(CitiesTableSeeder::class);
        $this->call(DistrictsTableSeeder::class);
        $this->call(SubdistrictsTableSeeder::class);
    }
}
