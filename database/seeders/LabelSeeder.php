<?php

namespace Database\Seeders;

use App\Models\Label;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LabelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
    }
}
