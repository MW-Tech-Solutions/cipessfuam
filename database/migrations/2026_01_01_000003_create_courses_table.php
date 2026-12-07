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
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('academic_track_id')->constrained('academic_tracks')->cascadeOnDelete();
            $table->string('course_code', 32)->unique();
            $table->string('course_title');
            $table->unsignedInteger('credit_units')->default(2);
            $table->enum('semester', ['First', 'Second', 'Module'])->default('First');
            $table->string('facilitator_name')->nullable();
            $table->text('synopsis');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
