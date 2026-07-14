<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'salle_id', 'pack_id', 'utilisateur_id',
        'theme_evenement', 'nb_places_demandees', 'statut',
        'montant_total', 'montant_verse', 'date_paiement', 'mode_paiement',
    ];

    protected $casts = [
        'date_paiement' => 'date',
    ];

    // Le client qui a fait la demande (users.role = 'client')
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    public function pack(): BelongsTo
    {
        return $this->belongsTo(Pack::class);
    }

    // L'admin qui a validé la réservation (users.role = 'admin')
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    public function creneaux(): HasMany
    {
        return $this->hasMany(Creneau::class);
    }

    // Calculé, jamais stocké : évite toute désynchronisation
    public function getMontantRestantAttribute(): float
    {
        return (float) ($this->montant_total ?? 0) - (float) $this->montant_verse;
    }

    public function getNbJoursAttribute(): int
    {
        return $this->creneaux()->count();
    }
}
