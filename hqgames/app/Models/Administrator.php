<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password'])]
#[Table(timestamps: false)]
class Administrator extends Model
{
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
