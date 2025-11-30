<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * تعريف المهام المجدولة.
     */
    protected function schedule(Schedule $schedule): void
    {
        // مثال: تجديد الاشتراكات يوميًا
        $schedule->command('app:auto-renew-subscriptions')->daily();
    }

    /**
     * تسجيل الأوامر Artisan.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
    }
}
