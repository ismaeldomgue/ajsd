<?php

namespace Database\Factories;

use App\Models\Compte;
use App\Models\Type;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CompteFactory extends Factory
{
    protected $model = Compte::class;

    public function definition(): array
    {
        return [
            'ncp' => fake()->unique()->randomNumber(4),
            'lib' => $this->faker->word(),
            'sde' => $this->faker->randomNumber(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'user_id' => User::factory(),
            'type_id' => Type::factory(),
        ];
    }
}
