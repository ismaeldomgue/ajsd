<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Type extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'lib',
    ];

    public function comptes(): HasMany
    {
        return $this->hasMany(Compte::class, 'type_id');
    }

    public function operations(): HasMany
    {
        return $this->hasMany(Operation::class, 'type_id');
    }
}
