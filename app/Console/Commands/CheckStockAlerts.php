<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Item;
use App\Models\User;
use App\Notifications\CriticalStockAlert;
use App\Models\EmailLog;

class CheckStockAlerts extends Command
{
    protected $signature = 'check:stock-alerts';
    protected $description = 'Check for items with critical stock levels and notify admins';

    public function handle()
    {
        $criticalItems = Item::whereColumn('item_per_unit', '<', 'stock_alert')->get();
        $admin = User::where('role_id', 1)->first(); // Adjust as needed

        EmailLog::create([
            'to_email' => $admin->email,
            'subject' => 'Stock Alert Notification',
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        if ($criticalItems->isEmpty()) {
            $this->info('No critical items found.');
            return;
        }

        foreach ($criticalItems as $item) {
            $admin->notify(new CriticalStockAlert($item));
        }

        $this->info('Critical stock notifications sent.');
    }
}

