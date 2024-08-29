<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Professeur;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Groupe>
 */
class GroupeFactory extends Factory
{    protected $model = \App\Models\Groupe::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->word,
            'capacite' => $this->faker->numberBetween(1, 50),
            'date_d' => $this->faker->date,
            'date_f' => $this->faker->date,
            'professeur_id' => Professeur::factory(),        ];
    }
}
