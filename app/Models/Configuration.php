<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Configuration extends Model
{
    protected $fillable = ['cle', 'valeur', 'lib'];

    /**
     * Récupère une valeur de config par sa clé (avec cache 60 min).
     */
    public static function get(string $cle, mixed $default = null): mixed
    {
        return Cache::remember("config_{$cle}", 3600, function () use ($cle, $default) {
            return static::where('cle', $cle)->value('valeur') ?? $default;
        });
    }
}
