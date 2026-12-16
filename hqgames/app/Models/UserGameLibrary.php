<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserGameLibrary extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'video_game_id',
        'hours_played',
        'is_favorite',
    ];

    protected function casts(): array
    {
        return [
            'hours_played' => 'integer',
            'is_favorite' => 'boolean',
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
}
