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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->string('grade_code')->unique();
            $table->string('grade_name')->unique();
            $table->integer('grade_order');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            // Indexes
            $table->index('is_active');
            $table->index('grade_order');
            $table->index('grade_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
