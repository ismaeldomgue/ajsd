<?php

namespace Database\Seeders;

use App\Models\Type;
use Database\Factories\TypeFactory;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    protected $type = [
        'MA' => 'Massango',
        'PI' => 'Pret Individuel',
        'PS' => 'Pret Spécial',
        'BS' => 'Banque Scolaire',
        'BA' => 'Banque Annuelle',
        'PR' => 'Présence',
        'SA' => 'Sanction',
        'TT' => 'Tontine',
        'FD' => 'Fond' // fond du membre
    ];
    public function run(): void
    {
        foreach ($this->type as $k => $type) {
            Type::factory()->create([
                'name' => $k,
                'lib' => $type
            ]);
        }
    }
}
