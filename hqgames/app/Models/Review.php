<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Review extends Model
{
    protected $fillable = [
        'score',
        'comment',
        'useful_votes',
        'status',
        'admin_review_date',
        'scheduled_deletion_date',
        'requests_review',
        'user_id',
        'video_game_id',
        'administrator_id',
        'review_bombing_id',
    ];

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
