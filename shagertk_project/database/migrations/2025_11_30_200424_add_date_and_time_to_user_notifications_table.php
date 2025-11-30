<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('user_notifications', 'date')) {
                $table->date('date')->default(DB::raw('CURRENT_DATE'))->after('message');
            }
            if (!Schema::hasColumn('user_notifications', 'time')) {
                $table->time('time')->default(DB::raw('CURRENT_TIME'))->after('date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_notifications', function (Blueprint $table) {
            if (Schema::hasColumn('user_notifications', 'date')) {
                $table->dropColumn('date');
            }
            if (Schema::hasColumn('user_notifications', 'time')) {
                $table->dropColumn('time');
            }
        });
    }
};
