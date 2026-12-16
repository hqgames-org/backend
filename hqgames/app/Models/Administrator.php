<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Administrator extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function reviewBombings(): HasMany
    {
        return $this->hasMany(ReviewBombing::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
