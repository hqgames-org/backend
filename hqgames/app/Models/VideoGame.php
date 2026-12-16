<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VideoGame extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'igdb_id',
    ];

    public function reviewBombings(): HasMany
    {
        return $this->hasMany(ReviewBombing::class);
    }

    public function clips(): HasMany
    {
        return $this->hasMany(Clip::class);
    }

    public function userLibraries(): HasMany
    {
        return $this->hasMany(UserGameLibrary::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
