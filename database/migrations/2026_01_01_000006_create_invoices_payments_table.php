<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices_payments', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 64)->unique();
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('amount', 12, 2)->default(0);
            $table->enum('waiver_type', ['none', 'world_bank_full_grant', 'jostum_staff_waiver'])->default('none');
            $table->decimal('net_payable', 12, 2)->default(0);
            $table->string('remita_rrr', 64)->nullable();
            $table->string('payment_proof_path')->nullable();
            $table->enum('status', ['unpaid', 'pending_verification', 'verified', 'waived'])->default('unpaid');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices_payments');
    }
};
