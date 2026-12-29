<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to create the gym_services table.
     */
    public function up(): void
    {
        Schema::create('gym_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['class', 'personal_trainer', 'facility']);
            $table->string('instructor');
            $table->text('description');
            $table->integer('price');
            $table->integer('capacity');
            $table->integer('duration_minutes');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations by dropping the gym_services table.
     */
    public function down(): void
    {
        Schema::dropIfExists('gym_services');
    }
};
