<?php

namespace Database\Factories;

use App\Models\Compte;
use App\Models\histories;
use App\Models\Operation;
use App\Models\Seance;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class historiesFactory extends Factory
{
    protected $model = histories::class;

    public function definition(): array
    {
        return [
            'lib' => $this->faker->word(),
            'montant' => $this->faker->randomNumber(),
            'pie' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'compte_id' => Compte::factory(),
            'operation_id' => Operation::factory(),
            'seance_id' => Seance::factory(),
        ];
    }
}
