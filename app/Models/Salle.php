<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Salle extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description', 'disponible', 'capacite'];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
