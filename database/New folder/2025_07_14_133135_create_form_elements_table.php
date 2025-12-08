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
        Schema::create('form_elements', function (Blueprint $table) {
            Schema::create('form_elements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('type');
                $table->string('label')->nullable();
                $table->string('placeholder')->nullable();
                $table->boolean('required')->default(false);
                $table->string('color')->nullable();
                $table->string('background_color')->nullable();
                $table->string('width')->default('100%');
                $table->json('workflow')->nullable(); // Store steps here
                $table->timestamps();
            });
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_elements');
    }
};
