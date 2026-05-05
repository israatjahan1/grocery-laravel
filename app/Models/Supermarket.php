<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supermarket extends Model
{
    protected $fillable = ['name', 'logo', 'color'];

    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
