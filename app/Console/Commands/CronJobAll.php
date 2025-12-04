<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Setting;

class CronJobAll extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:cron-job-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run all the Cron Jobs at ones';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $cronjobArtisanstatus = Setting::orderBy('id', 'desc')->value('cronjobartisancommand');

        if ($cronjobArtisanstatus === 'YES') {
            \Artisan::call('run:artisancommands');
            \Artisan::call('run:updatecleanup');            
            \Artisan::call('check:stock-alerts');

            $this->info('-------------------------------------');
            $this->info(now() . ' - All Cron executed...');
            $this->info('-------------------------------------');
        }else{
            \Artisan::call('run:updatecleanup');            
            \Artisan::call('check:stock-alerts');

            $this->info('-------------------------------------');
            $this->info(now() . ' - All Cron executed - No Artisan Commands...');
            $this->info('-------------------------------------');
        }
    }
}
