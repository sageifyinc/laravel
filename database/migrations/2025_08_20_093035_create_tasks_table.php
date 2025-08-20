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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('master_data')->nullOnDelete();
            $table->integer('duration');
            $table->foreignId('urgency_id')->nullable()->constrained('master_data')->nullOnDelete();
            $table->foreignId('importance_id')->nullable()->constrained('master_data')->nullOnDelete();
            $table->boolean('is_repeating')->default(false);
            $table->date('date_due')->nullable();
            $table->integer('maximum_chunk_duration')->nullable();
            $table->boolean('is_done')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
