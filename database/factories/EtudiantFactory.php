<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Groupe;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Etudiant>
 */
class EtudiantFactory extends Factory
{
    protected $model = \App\Models\Etudiant::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'date_naissance' => $this->faker->date,
            'cin' => $this->faker->unique()->word,
            'email' => $this->faker->unique()->safeEmail,
            'date_ins' => $this->faker->date,
            'tel' => $this->faker->phoneNumber,
            'groupe_id' => Groupe::factory(),
        ];
    }
}
