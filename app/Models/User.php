<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Database\Factories\UserFactory;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telephone',
    ];

    /**
     * Les attributs qui doivent être cachés.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Réservations effectuées par le client
     */
    public function reservationsEffectuees()
    {
        return $this->hasMany(Reservation::class, 'client_id');
    }

    /**
     * Réservations validées par l'utilisateur (employé/admin)
     */
    public function reservationsValidees()
    {
        return $this->hasMany(Reservation::class, 'utilisateur_id');
    }
}
