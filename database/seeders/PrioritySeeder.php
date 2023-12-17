<?php

namespace Database\Seeders;

use App\Models\Priority;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PrioritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
    }
}
