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
        Schema::create('competencies', function (Blueprint $table) {
            $table->id();
            // Foreign Key - CASCADE from grade_subjects
            $table->foreignId('grade_subject_id')
                ->constrained('grade_subjects')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            // Core Fields
            $table->integer('competency_code');
            $table->text('competency_english');
            $table->text('competency_tamil')->nullable();
            $table->text('competency_tamil_unicode')->nullable();
            $table->text('competency_sinhala')->nullable();
            $table->text('competency_sinhala_unicode')->nullable();

            // Content Format
            $table->enum('content_format', ['html', 'latex', 'mixed', 'plaintext'])
                ->default('plaintext');

            // Status
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            // Indexes for performance
            $table->index('grade_subject_id');
            $table->index('competency_code');
            $table->index('is_active');
            $table->index('content_format');

            // Unique Constraint - No duplicate competency codes per grade-subject
            $table->unique(['grade_subject_id', 'competency_code'], 'uk_competencies_grade_subject_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competencies');
    }
};
