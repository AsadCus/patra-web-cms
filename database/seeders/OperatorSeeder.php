<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OperatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Operator 1',
            'email' => 'operator1@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2000'
        ]);

        User::create([
            'name' => 'Operator 2',
            'email' => 'operator2@prima.com',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2001'
        ]);

        User::create([
            'name' => 'Operator 3',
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
            'email' => 'm.fadli@par.co.id',
            'password' => bcrypt('Prima@123456'),
            'role_id' => 3,
            'extension' => '2003'
        ]);

        User::create([
            'name' => 'Sahrul',
            'email' => 'sah.rul@par.co.id',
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
    }
}
