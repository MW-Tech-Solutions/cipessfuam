<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts_bulletins', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['news', 'event', 'bulletin', 'announcement'])->default('news');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary');
            $table->longText('body');
            $table->string('cover_image_path')->nullable();
            $table->string('attachment_pdf_path')->nullable();
            $table->date('event_date')->nullable();
            $table->date('expires_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['draft', 'pending_approval', 'published', 'archived'])->default('draft');
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts_bulletins');
    }
};
