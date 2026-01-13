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
        Schema::create('prescription_lines', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('medicine_id');
            $table->string('medicine_name')->nullable();
            $table->unsignedInteger('qty');
            $table->string('dose', 255);
            $table->string('frequency', 255)->nullable();
            $table->unsignedSmallInteger('duration_days')->nullable();
            $table->text('note')->nullable();
            
            $table->timestamps();
            
            $table->unique(['prescription_id', 'medicine_id']);
            $table->foreignUuid('prescription_id')->constrained('prescriptions')->cascadeOnDelete();
            $table->index('medicine_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescription_lines');
    }
};
