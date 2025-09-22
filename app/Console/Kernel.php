<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\AlertOfApplyWorkGC::class,
        Commands\Dispatching::class,
        Commands\SummaryTask::class,
        Commands\Task::class,
        Commands\Weekly::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
         $schedule->command('alert:work')->cron('30 7 * * 1-5');
         $schedule->command('create:task')->cron('*/5 5-22 * * 1-5');
         $schedule->command('summary:task')->cron('30 7 * * *');
         $schedule->command('week:relaunch')->cron('30 8 * * 1');
         $schedule->command('dispatch:relaunch')->cron('30 8 * * 1-5');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
