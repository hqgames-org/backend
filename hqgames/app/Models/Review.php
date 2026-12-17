<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['score', 'comment','requests_review','video_game_id'])]
#[Hidden(['useful_votes','status','admin_review_date','scheduled_deletion_date','requests_review','user_id','administrator_id','review_bombing_id',])]
class Review extends Model
{
    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'useful_votes' => 'integer',
            'admin_review_date' => 'datetime',
            'scheduled_deletion_date' => 'datetime',
            'requests_review' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function videoGame(): BelongsTo
    {
        return $this->belongsTo(VideoGame::class);
    }

    public function administrator(): BelongsTo
    {
        return $this->belongsTo(Administrator::class);
    }

    public function reviewBombing(): BelongsTo
    {
        return $this->belongsTo(ReviewBombing::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
