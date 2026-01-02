<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prod', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->double('price', 10, 2);
            $table->foreignId('category_id')->constrained('cat');
            $table->enum('stock_status', ['in_stock', 'out_of_stock', 'pre_order']);
            $table->dateTime('sale_ends_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prod');
    }
};
