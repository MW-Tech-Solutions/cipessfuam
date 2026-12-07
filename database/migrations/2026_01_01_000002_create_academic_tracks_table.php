<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_tracks', function (Blueprint $table) {
            $table->id();
            $table->string('track_code', 32)->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['executive_short', 'academic_degree'])->default('executive_short');
            $table->string('duration', 100);
            $table->string('delivery_mode', 120);
            $table->text('target_audience');
            $table->text('entry_requirements');
            $table->decimal('fee_amount', 12, 2)->default(0);
            $table->enum('funding_type', ['world_bank_sponsored', 'subsidized', 'self_sponsored'])->default('subsidized');
            $table->enum('admission_status', ['open', 'upcoming', 'closed'])->default('open');
            $table->date('application_deadline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_tracks');
    }
};
