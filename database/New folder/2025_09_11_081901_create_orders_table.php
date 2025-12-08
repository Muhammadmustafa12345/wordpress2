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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');   // use snake_case and unsignedBigInteger for user relation
            $table->unsignedBigInteger('business_id')->nullable(); // if linked to business
            $table->string('title')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->json('elements'); // JSON field to store elements array
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
