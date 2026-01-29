<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Active_product;
use App\Models\User;
use App\Models\Balance;

class ProcessActiveProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'active-products:process';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Process active products and update daily returns';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            $this->info('Processing active products...');

            // Get all active products
            $activeProducts = Active_product::where('status', 'active')->get();

            foreach ($activeProducts as $product) {
                // Get the product details
                $productData = $product->product;
                
                if ($productData && $productData->daily) {
                    // Update the user's daily return
                    $user = $product->user;
                    
                    if ($user) {
                        // Add daily return to balance
                        $dailyReturn = $productData->daily;
                        
                        // Update or create balance record
                        $balance = Balance::where('user_id', $user->id)
                                         ->where('type', 'daily_return')
                                         ->first();
                        
                        if ($balance) {
                            $balance->increment('amount', $dailyReturn);
                        } else {
                            Balance::create([
                                'user_id' => $user->id,
                                'type' => 'daily_return',
                                'amount' => $dailyReturn,
                                'product_id' => $product->product_id
                            ]);
                        }

                        // Check if product duration has expired
                        $daysElapsed = $product->created_at->diffInDays(now());
                        
                        if ($daysElapsed >= $productData->duration) {
                            // Mark product as completed
                            $product->update(['status' => 'completed']);
                            $this->info("Product {$product->id} for user {$user->username} completed");
                        }
                    }
                }
            }

            $this->info('Active products processed successfully!');
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('Error processing active products: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
