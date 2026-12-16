<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_bombings', function (Blueprint $table) {
            $table->id();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->unsignedTinyInteger('locked_max_score');
            $table->boolean('is_active')->default(true);
            $table->text('description');
            $table->foreignId('administrator_id')->constrained()->restrictOnDelete();
            $table->foreignId('video_game_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_bombings');
    }
};
