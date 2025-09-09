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
        Commands\SendPropertyAlert::class,
        Commands\SendCRMLogImovelAlert::class,
        Commands\SendCRMWebhookTalklead::class,
        Commands\CreateLeadConvertedToFac::class
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('property:send-alerts')->dailyAt('07:00');
        $schedule->command('token:generate')->weeklyOn(1, '08:00')->runInBackground();
        $schedule->command('crmlogimovel:send-alerts')->dailyAt('08:00');
        $schedule->command('crmwebhooktalklead:facs')->hourly();
        $schedule->command('createlead:converted-to-fac')->everyTenMinutes();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
