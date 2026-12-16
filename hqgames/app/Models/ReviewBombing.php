<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReviewBombing extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'start_date',
        'end_date',
        'locked_max_score',
        'is_active',
        'description',
        'administrator_id',
        'video_game_id',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'locked_max_score' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function administrator(): BelongsTo
    {
        return $this->belongsTo(Administrator::class);
    }

    public function videoGame(): BelongsTo
    {
        return $this->belongsTo(VideoGame::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
