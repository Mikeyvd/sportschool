<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\lessen>
 */
class LessenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition()
{
    $start = $this->faker->dateTimeBetween('now', '+1 month');
    $end = (clone $start)->modify('+1 hour'); // eindtijd 1 uur later

    return [
        'naam' => $this->faker->randomElement(['Yoga', 'Kickboksen', 'Crossfit', 'Zumba', 'Spinning']),
        'omschrijving' => $this->faker->sentence(8),
        'datum' => $start->format('Y-m-d'),
        'starttijd' => $start->format('H:i:s'),
        'eindtijd' => $end->format('H:i:s'),
        'instructeur' => $this->faker->name(),
    ];
}


}
