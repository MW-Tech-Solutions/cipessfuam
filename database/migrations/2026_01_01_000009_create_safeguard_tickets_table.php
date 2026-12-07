<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safeguard_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_token', 64)->unique();
            $table->enum('category', [
                'Grievance Redress',
                'Sexual Harassment & Misconduct',
                'Journey Management Advisory',
            ]);
            $table->boolean('is_anonymous')->default(false);
            $table->string('reporter_name')->nullable();
            $table->string('reporter_email')->nullable();
            $table->string('reporter_phone', 32)->nullable();
            $table->date('incident_date')->nullable();
            $table->string('location')->nullable();
            $table->string('subject');
            $table->text('description');
            $table->string('evidence_path')->nullable();
            $table->enum('priority', ['standard', 'high', 'urgent'])->default('standard');
            $table->enum('status', ['open', 'investigating', 'escalated', 'resolved', 'closed'])->default('open');
            $table->text('resolution_notes')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safeguard_tickets');
    }
};
