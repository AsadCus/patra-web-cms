<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
    }
}
