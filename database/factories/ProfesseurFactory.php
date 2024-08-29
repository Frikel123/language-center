<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Professeur>
 */
class ProfesseurFactory extends Factory
{
    protected $model = \App\Models\Professeur::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'cin' => $this->faker->unique()->word,
            'tel' => $this->faker->phoneNumber,
            'email' => $this->faker->unique()->safeEmail,        ];
    }
}
