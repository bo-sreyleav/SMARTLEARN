<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            // Course information
            $table->string('title');
            $table->string('description', 1000)->nullable();
            $table->string('thumbnail')->nullable();

            // Teacher who created this course
            $table->foreignId('teacher_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Course publication status
            $table->boolean('is_published')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
