<?php

namespace Database\Factories;

use App\Models\Call;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Call>
 */
class CallFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'notes' => fake()->text(),
            //not sure what 'stage' is meant to represent... I have assumed Status.
            'stage' => fake()->randomElement(['New', 'In Progress', 'Completed', 'Draft', 'Archived']),
        ];
    }
}
