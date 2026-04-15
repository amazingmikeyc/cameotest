<?php

namespace Database\Factories;

use App\Models\Call;
use App\Models\ResolutionType;
use App\Models\WorkTask;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkTask>
 */
class WorkTaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'work_started_at' => fake()->dateTime(),
            'work_completed_at' => fake()->dateTime(),
            'resolution_type_id' => ResolutionType::factory(),
            'call_id' => Call::factory(),
        ];
    }
}
