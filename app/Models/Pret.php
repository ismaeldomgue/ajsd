<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pret extends Model
{
    
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'seance_id', 'compte_id', 'pret_origine_id',
        'montant', 'interets', 'montant_du',
        'montant_rembourse', 'solde_restant',
        'taux', 'date_octroi', 'date_echeance',
        'garanties', 'observations', 'statut',
        'derogation', 'motif_derogation',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function seance(): BelongsTo
    {
        return $this->belongsTo(Seance::class);
    }

    public function compte(): BelongsTo
    {
        return $this->belongsTo(Compte::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(histories::class, 'pret_id');
    }

    public function scopeEnCours($query)
    {
        return $query->whereIn('statut', ['en_cours', 'en_retard']);
    }

    // ── Scopes utiles ──

    public function scopeEnRetard($query)
    {
        return $query->where('statut', 'en_retard')
            ->where('date_echeance', '<', now());
    }

    protected function casts(): array
    {
        return [
            'date_octroi'   => 'date',
            'date_echeance' => 'date',
            'derogation'    => 'boolean',
            'montant' => 'decimal:2',
            'interets' => 'decimal:2',
            'montant_du' => 'decimal:2',
            'montant_rembourse' => 'decimal:2',
            'solde_restant' => 'decimal:2',
        ];
    }
}
