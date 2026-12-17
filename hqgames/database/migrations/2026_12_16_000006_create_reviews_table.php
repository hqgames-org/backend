<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('score');
            $table->text('comment');
            $table->unsignedInteger('useful_votes')->default(0);
            $table->enum('status', ['published', 'blocked_review_bombing', 'denied'])->default('published');
            $table->timestamps();
            $table->dateTime('admin_review_date')->nullable();
            $table->dateTime('scheduled_deletion_date')->nullable();
            $table->boolean('requests_review')->default(false);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('video_game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('administrator_id')->constrained()->restrictOnDelete();
            $table->foreignId('review_bombing_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
