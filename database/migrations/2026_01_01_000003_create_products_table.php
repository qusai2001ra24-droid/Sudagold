<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique();
            $table->decimal('purity', 5, 2);
            $table->decimal('price_per_gram', 14, 2);
            $table->decimal('stock_weight_grams', 14, 3)->default(0);
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->decimal('low_stock_threshold_grams', 14, 3)->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
