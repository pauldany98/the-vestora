<?php

namespace Database\Seeders;

use App\Models\Commission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Commission::create([
            'user_id' => 1,
            'type' => 'invest',
            'amount' => 6500,
            'date' => now()->toDateString(),
        ]);

        Commission::create([
            'user_id' => 1,
            'type' => 'referral',
            'amount' => 2100,
            'date' => now()->toDateString(),
        ]);
    }
}
