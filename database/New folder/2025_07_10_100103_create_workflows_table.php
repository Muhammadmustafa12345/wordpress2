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
        Schema::create('workflows', function (Blueprint $table) {
            Schema::create('workflows', function (Blueprint $table) {
                $table->id();
                $table->string('workflow');           // Description like "Button A is clicked"
                $table->foreignId('user_id');         // Authenticated user
                $table->foreignId('business_id');     // Related business
                $table->string('button_id');          // DOM ID or element UUID
                $table->string('work_action');
                $table->json('fields');       // Action (redirect, alert, etc.)
                $table->timestamps();
            });
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflows');
    }
};
