<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\IconSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\AdminSeeder;
use Database\Seeders\LabelSeeder;
use Database\Seeders\ActionSeeder;
use Database\Seeders\ManagerSeeder;
use Database\Seeders\MessageSeeder;
use Database\Seeders\ActivitySeeder;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\OperatorSeeder;
use Database\Seeders\PrioritySeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\CitiesTableSeeder;
use Database\Seeders\ProcessOwnerSeeder;
use Database\Seeders\DistrictsTableSeeder;
use Database\Seeders\ProvincesTableSeeder;
use Database\Seeders\SubdistrictsTableSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(ActionSeeder::class);
        $this->call(ActivitySeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(CitiesTableSeeder::class);
        $this->call(DistrictsTableSeeder::class);
        $this->call(DivisionSeeder::class);
        $this->call(IconSeeder::class);
        $this->call(LabelSeeder::class);
        $this->call(ManagerSeeder::class);
        $this->call(MessageSeeder::class);
        $this->call(OperatorSeeder::class);
        $this->call(PrioritySeeder::class);
        $this->call(ProcessOwnerSeeder::class);
        $this->call(ProvincesTableSeeder::class);
        $this->call(SubdistrictsTableSeeder::class);
        $this->call(SuperadminSeeder::class);
    }
}
