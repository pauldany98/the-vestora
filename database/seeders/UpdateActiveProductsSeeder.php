<?php

namespace Database\Seeders;

use App\Models\Active_product;
use Illuminate\Database\Seeder;

class UpdateActiveProductsSeeder extends Seeder
{
    public function run()
    {
        Active_product::whereNull('daily')->orWhere('daily', '')->update(['daily' => 100]);
    }
}