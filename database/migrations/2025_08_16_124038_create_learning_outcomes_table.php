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
        Schema::create('learning_outcomes', function (Blueprint $table) {
            $table->id();

            // Foreign Key - CASCADE from competency_levels
            $table->foreignId('competency_level_id')
                  ->constrained('competency_levels')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Core Fields
            $table->integer('learning_outcome_code');
            $table->text('learning_outcome_english');
            $table->text('learning_outcome_tamil')->nullable();
            $table->text('learning_outcome_tamil_unicode')->nullable();
            $table->text('learning_outcome_sinhala')->nullable();
            $table->text('learning_outcome_sinhala_unicode')->nullable();

            // Content and Details
            $table->text('content');
            $table->integer('required_periods')->nullable();
            $table->text('reference')->nullable();
            $table->text('quality_inputs')->nullable(); // Teaching Aids

            // Academic Planning
            $table->enum('term', ['1', '2', '3', 'annual'])->default('1');
            $table->text('teaching_methodology')->nullable();
            $table->integer('order_of_implementation')->nullable();

            // Content Format
            $table->enum('content_format', ['html', 'latex', 'mixed', 'plaintext'])
                  ->default('plaintext');

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Indexes for performance
            $table->index('competency_level_id');
            $table->index('learning_outcome_code');
            $table->index('is_active');
            $table->index('term');
            $table->index('order_of_implementation');
            $table->index('content_format');
            $table->index('required_periods');

            // Unique Constraint - No duplicate outcome codes per competency level
            $table->unique(['competency_level_id', 'learning_outcome_code'], 'uk_learning_outcomes_level_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_outcomes');
    }
};
