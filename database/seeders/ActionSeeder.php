<?php

namespace Database\Seeders;

use App\Models\Action;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
    }
}
