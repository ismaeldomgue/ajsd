<?php

namespace Database\Factories;

use App\Models\Operation;
use App\Models\Type;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class OperationFactory extends Factory
{
    protected $model = Operation::class;

    public function definition(): array
    {
        return [
            'ope' => $this->faker->word(),
            'lib' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'type_id' => Type::factory(),
        ];
    }
}
