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
        Schema::create('competency_levels', function (Blueprint $table) {
            $table->id();
            // Foreign Key - CASCADE from competencies
            $table->foreignId('competency_id')
                  ->constrained('competencies')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Core Fields
            $table->integer('competency_level_code');
            $table->integer('period_allocated')->nullable();
            $table->text('competency_level_english');
            $table->text('competency_level_tamil')->nullable();
            $table->text('competency_level_tamil_unicode')->nullable();
            $table->text('competency_level_sinhala')->nullable();
            $table->text('competency_level_sinhala_unicode')->nullable();

            // Content Format
            $table->enum('content_format', ['html', 'latex', 'mixed', 'plaintext'])
                  ->default('plaintext');

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Indexes for performance
            $table->index('competency_id');
            $table->index('competency_level_code');
            $table->index('is_active');
            $table->index('content_format');
            $table->index('period_allocated');

            // Unique Constraint - No duplicate level codes per competency
            $table->unique(['competency_id', 'competency_level_code'], 'uk_competency_levels_competency_code');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competency_levels');
    }
};
