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
        Schema::create('active_products', function (Blueprint $table) {
            $table->id();
            $table->string('product_id');
            $table->string('user_id');
            $table->string('name');
            $table->string('daily')->nullable();
            $table->string('duration')->nullable();
            $table->string('total')->nullable();
            $table->string('commission')->nullable();
            $table->string('status')->nullable();
            $table->string('image')->nullable();
            $table->string('expires')->nullable();
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('active_products');
    }
};
