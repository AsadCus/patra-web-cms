<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
    }
}
