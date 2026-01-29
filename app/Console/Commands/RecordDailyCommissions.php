<?php

namespace App\Console\Commands;

use App\Models\Active_product;
use App\Models\Commission;
use App\Models\Product;
use Illuminate\Console\Command;

class RecordDailyCommissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'commissions:record-daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Record daily commissions for active investments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $activeProducts = Active_product::where('status', 'on')->get();

        foreach ($activeProducts as $activeProduct) {
            $product = Product::find($activeProduct->product_id);
            if ($product) {
                Commission::create([
                    'user_id' => $activeProduct->user_id,
                    'type' => 'invest',
                    'amount' => $product->daily,
                    'date' => now()->toDateString(),
                ]);
            }
        }

        $this->info('Daily commissions recorded for ' . $activeProducts->count() . ' active products.');
    }
}
