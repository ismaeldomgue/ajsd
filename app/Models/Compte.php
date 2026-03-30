<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Compte extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ncp',
        'sde',
        'user_id',
        'type_id',
        'lib',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(histories::class, 'compte_id');
    }

    public function prets(): HasMany
    {
        return $this->hasMany(Pret::class, 'compte_id');
    }
}
