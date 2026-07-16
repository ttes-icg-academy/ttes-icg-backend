<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pack extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'nb_places', 'prix_total_indicatif'];

    public function reservations(): HasMany
    {
        return $this->hasMany(\App\Models\Reservation::class);
    }
}
