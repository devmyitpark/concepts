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
        Schema::create('products2', function (Blueprint $table) {
            $table->id();
            $table->string('description');
                 $table->double('price',10,2);
$table->enum('stock_status', ['in_stock', 'out_of_stock', 'pre_order']);
    $table->dateTime('sale_ends_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products2');
    }
};
