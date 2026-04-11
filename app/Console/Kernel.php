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
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $env = config('oauth.env');
        if (!empty($env) && $env === 'sandbox') {
            $schedule->command("cloneBusinessServices:start")->everyTenMinutes();
            $schedule->command("podImportContents:start")->everyFiveMinutes();
            $schedule->command("issueOfflineInvoices:start")->everyFiveMinutes();
            $schedule->command("issueOfflineTickets:start")->everyFiveMinutes();
            $schedule->command("payOfflineInvoices:start")->everyFiveMinutes();
            $schedule->command("podImportContentsStatus:start")->everyFiveMinutes();
            $schedule->command("deleteTempFile:start")->everyMinute();
            $schedule->command("businessNameUpdate:start")->daily();
            $schedule->command("closeInvoices:start")->everyTenMinutes();
            $schedule->command('UpdateTemporaryBusinessData:start')->cron('0 3 * * *');
            $schedule->command("tempBusinessUpdate:start")->everySixHours();
            $schedule->command("tempBusinesses:updateName")->cron('0 4 * * *');
            $schedule->command("sub:name")->cron('0 4 * * *');
            $schedule->command("PosSyncRetry:start")->everyMinute();
            $schedule->command("sendWebhook:start")->everyMinute();
            $schedule->command("checkWithdraw:start")->everySixHours();
            $schedule->command("reduceInvoices:start")->everyMinute();
            $schedule->command("cancelTickets:start")->everyMinute();
            $schedule->command("cancelInvoices:start")->everyMinute();
            $schedule->command("expireUnusedTickets:start")->everyFiveMinutes();
            $schedule->command("pivotCustom:start")->hourly();
            $schedule->command("parentCustom:start")->hourly();
            $schedule->command("subCustom:start")->hourly();
            $schedule->command("schedule:start")->everyMinute();
            $schedule->command("expireTickets:start")->hourly();
            $schedule->command("deleteExpiredSabteAhvalInquiries:start")->everyMinute();
            $schedule->command("deleteExpiredShahkarInquiries:start")->everyMinute();
            $schedule->command("notification:process")->everyMinute();
            $schedule->command("notification:clean")->cron('0 3 * * *');
        }
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */


    protected function loadCommandsFromServices(): void
    {
        $servicesPath = app_path('Services');

        foreach (glob($servicesPath . '/*/Commands') as $commandsPath) {
            $this->load($commandsPath);
        }
    }

    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');
        $this->loadCommandsFromServices();

        require base_path('routes/console.php');
    }
}
