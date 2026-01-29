<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE balances MODIFY COLUMN type ENUM('invest', 'referral', 'withdraw', 'recharge', 'daily_return')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE balances MODIFY COLUMN type ENUM('invest', 'referral', 'withdraw', 'recharge')");
    }
};
