<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('table_relations', function (Blueprint $table) {
            $table->id('relation_id');
            $table->foreignId('table_one_id')->constrained('tables', 'table_id');
            $table->string('relation_type');
            $table->foreignId('table_two_id')->constrained('tables', 'table_id');
            $table->timestamps();
        });

        // database/migrations/2024_01_01_000001_create_projects_table.php
Schema::create('projects', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('type');
    $table->boolean('is_published')->default(false);
    $table->timestamps();
});

// database/migrations/2024_01_01_000002_create_components_table.php
Schema::create('components', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('icon')->nullable();
    $table->json('default_config')->nullable();
    $table->timestamps();
});

// database/migrations/2024_01_01_000003_create_project_components_table.php
Schema::create('project_components', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->onDelete('cascade');
    $table->foreignId('component_id')->constrained()->onDelete('cascade');
    $table->json('config')->nullable();
    $table->integer('order')->default(0);
    $table->unsignedBigInteger('parent_id')->nullable();
    $table->timestamps();
});
    }

    

    public function down()
    {
        Schema::dropIfExists('table_relations');
    }
};
