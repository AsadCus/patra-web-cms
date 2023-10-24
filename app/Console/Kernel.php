<?php

namespace App\Console;

use App\Models\Ticket;
use App\Models\TicketHistory;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            $threeHoursAgo = now()->subSeconds(5);
            $ticketHistories = TicketHistory::where('activity_id', 1)
                ->where('status', 1)
                ->where('updated_at', '<=', $threeHoursAgo)
                ->get();
        
            foreach ($ticketHistories as $ticketHistory) {
                $ticketHistory->update([
                    'status' => 0,
                    'time_out' => now(),
                ]);
        
                TicketHistory::create([
                    'ticket_id' => $ticketHistory->id,
                    'status' => 1,
                    'activity_id' => 5,
                    'time_in' => now(),
                    'time_out' => null,
                ]);
            }
        })->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
