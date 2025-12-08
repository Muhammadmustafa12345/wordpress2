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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Foreign key (user_id)
            $table->unsignedBigInteger('user_id')->nullable(); // if you want to allow null
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    
            // Payment details
            $table->json('payment_user');      // store JSON {Name, Location, City}
            $table->string('payment_price');   // store price "Rs 109.00"
            $table->json('payment_products');  // store product IDs [87]
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
