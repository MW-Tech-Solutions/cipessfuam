<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number', 64)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('academic_track_id')->constrained('academic_tracks')->restrictOnDelete();
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();
            $table->string('surname', 100);
            $table->string('first_name', 100);
            $table->string('other_names', 100)->nullable();
            $table->enum('gender', ['Male', 'Female']);
            $table->date('date_of_birth');
            $table->string('nationality', 100)->default('Nigerian');
            $table->string('state_of_origin', 100);
            $table->string('lga', 100);
            $table->enum('sector_background', [
                'Federal Civil Service',
                'State Civil Service',
                'Private Sector',
                'NGO / Civil Society',
                'Academia',
                'Fresh Graduate',
            ]);
            $table->string('organization_name')->nullable();
            $table->string('current_rank')->nullable();
            $table->string('highest_qualification');
            $table->string('institution_attended');
            $table->string('graduation_year', 16);
            $table->string('cgpa_or_grade', 64);
            $table->string('nysc_status', 64);
            $table->enum('status', [
                'draft',
                'submitted',
                'under_review',
                'queried',
                'recommended',
                'admitted',
                'rejected',
            ])->default('draft');
            $table->text('admin_remark')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
