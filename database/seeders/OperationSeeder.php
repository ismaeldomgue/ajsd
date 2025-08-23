<?php

namespace Database\Seeders;

use App\Models\Operation;
use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OperationSeeder extends Seeder
{
    protected $codes = [
        'C-Cotisé' => 'BA,BS,MA,PR,TT',
        'V-Vendu' => 'BA,BS,PI,PS',
        'R-Remboursé' => 'BA,BS,PI,PS,SA,FD',
        'AV-Avance' => 'BA,BS,PI,PS,SA,FD',
        'B-Beneficiaire' => 'MA,PR,TT',
        ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->codes as $code => $name) {
            $ope = Str::before($code, '-');
            $lib = Str::after($code, '-');
            $types = explode(',', $name);

            foreach ($types as $type) {
                Operation::factory()->create([
                    'ope' => $type . '-' . $ope,
                    'lib' => $type . '-' . $lib,
                    'type_id' => Type::firstWhere('name', $type)->id,
                ]);
            }
        }
    }
}
