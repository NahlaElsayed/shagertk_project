<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('relationship')->nullable()->after('last_name'); // أب، زوج، ابن
            $table->foreignId('family_tree_id')->nullable()->after('relationship')->constrained('family_trees')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['family_tree_id']);
            $table->dropColumn(['first_name', 'last_name', 'relationship', 'family_tree_id']);
        });
    }
};
