<?php

namespace Database\Factories;

use App\Models\ResolutionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ResolutionType>
 */
class ResolutionTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nameExamples = [
            'Fix Complete – Parts Collection Required',
            'Further Diagnosis – Internal – 3rd Party Repair',
            'Awaiting Purchase Order from Customer',
        ];

       return [
            'name' => fake()->randomElement($nameExamples),
            'description' => fake()->text(),
        ];

    }
}
