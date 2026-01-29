<?php

namespace Database\Seeders;

use App\Models\Balance;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BalanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Balance::create([
            'user_id' => 1,
            'type' => 'invest',
            'amount' => 600500,
        ]);

        Balance::create([
            'user_id' => 1,
            'type' => 'referral',
            'amount' => 209100,
        ]);

        Balance::create([
            'user_id' => 1,
            'type' => 'withdraw',
            'amount' => 600500,
        ]);

        Balance::create([
            'user_id' => 1,
            'type' => 'recharge',
            'amount' => 209100,
        ]);
    }
}
