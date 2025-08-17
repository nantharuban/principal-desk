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
        Schema::create('grade_subjects', function (Blueprint $table) {
            $table->id(); // Primary key (auto increment)

            $table->foreignId('grade_id')                    // FK to grades table
                ->constrained('grades')
                ->onDelete('cascade');

            $table->foreignId('subject_id')                  // FK to subjects table
                ->constrained('subjects')
                ->onDelete('cascade');

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Composite unique constraint (prevents duplicates)
            $table->unique(['grade_id', 'subject_id'], 'grade_subject_unique');

            // Performance indexes
            $table->index(['grade_id', 'is_active'], 'idx_grade_active');
            $table->index(['subject_id', 'is_active'], 'idx_subject_active');
            $table->index('is_active', 'idx_is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_subjects');
    }
};
