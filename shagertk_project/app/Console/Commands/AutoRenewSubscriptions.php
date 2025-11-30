<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AutoRenewSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:auto-renew-subscriptions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $subscriptions = \App\Models\Subscription::where('auto_renew', true)
            ->whereDate('end_date', '<=', now())
            ->where('status', 'active')
            ->get();

        foreach ($subscriptions as $subscription) {
            app(\App\Http\Controllers\SubscriptionController::class)->renewSubscription($subscription);
        }

        $this->info("تم تجديد {$subscriptions->count()} اشتراكات.");
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
    }
}
