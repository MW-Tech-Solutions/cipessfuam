<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leadership_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('titles_credentials');
            $table->string('designation');
            $table->enum('category', [
                'principal_officer',
                'centre_leadership',
                'deputy_leader',
                'management_committee',
            ])->default('management_committee');
            $table->string('unit_name')->nullable();
            $table->text('bio');
            $table->string('photo_path')->nullable();
            $table->unsignedInteger('display_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leadership_profiles');
    }
};
