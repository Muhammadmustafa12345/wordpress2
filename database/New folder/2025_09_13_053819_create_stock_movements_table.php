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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('payment_item_id')->nullable();
            $table->enum('movement_type', ['in', 'out']); // in = add stock, out = reduce stock
            $table->integer('quantity');
            $table->string('reason')->nullable(); // sale, restock, refund, etc.
            $table->timestamps();
        
            $table->foreign('product_id')->references('id')->on('form_datas')->onDelete('cascade');
            $table->foreign('payment_item_id')->references('id')->on('payment_items')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
