<?php

namespace App\Console\Commands;

use App\Models\Active_product;
use App\Models\Balance;
use App\Models\Commission;
use App\Models\User;
use Illuminate\Console\Command;

class ProcessDailyReturns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'returns:process-daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process daily returns for active products and add to user balances';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $allActive = Active_product::all();
        $this->info("Total active products: {$allActive->count()}");

        foreach ($allActive as $p) {
            $this->info("ID: {$p->id}, Status: {$p->status}, Expires: {$p->expires}, Daily: {$p->daily}");
        }

        $activeProducts = Active_product::where('status', 'on')
            // ->where('expires', '>', now())  // Temporarily comment out for testing
            // ->whereNotNull('daily')
            // ->where('daily', '>', 0)
            ->get();

        $this->info("Found {$activeProducts->count()} qualifying active products.");

        $count = 0;
        foreach ($activeProducts as $activeProduct) {
            // For testing, set daily to 100 if not set
            if (!$activeProduct->daily || $activeProduct->daily <= 0) {
                $activeProduct->daily = 100;
            }
            $user = User::find($activeProduct->user_id);
            
            // add to user balance 
            $user->balance += $activeProduct->daily;
            $user->save();

            // Add to balance
            Balance::create([
                'user_id' => $activeProduct->user_id,
                'type' => 'daily_return',
                'amount' => $activeProduct->daily,
            ]);

            // Record commission
            Commission::create([
                'user_id' => $activeProduct->user_id,
                'type' => 'invest',
                'amount' => $activeProduct->daily,
                'date' => now()->toDateString(),
            ]);

            $count++;
        }

        $this->info("Processed daily returns for {$count} active products.");
    }
}