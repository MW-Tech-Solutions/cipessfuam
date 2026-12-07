<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('session', 32)->default('2026/2027');
            $table->enum('status', ['registered', 'approved', 'completed'])->default('registered');
            $table->decimal('score', 5, 2)->nullable();
            $table->string('grade', 8)->nullable();
            $table->timestamps();

            $table->unique(['enrollment_id', 'course_id', 'session']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_registrations');
    }
};
