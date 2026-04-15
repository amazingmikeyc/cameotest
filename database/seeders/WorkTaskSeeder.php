<?php

namespace Database\Seeders;

use App\Models\WorkTask;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkTaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $resolutionTypes = \App\Models\ResolutionType::all();

        WorkTask::factory()->count(50)
            ->hasCall()
            ->recycle($resolutionTypes)
            ->afterCreating(function (WorkTask $task) {
                //got to retroactively reset the created at date
                $task->updateQuietly([
                    'created_at' => fake()->dateTimeBetween('-1 year', 'now')
                ]);
            })
            ->create();
    }
}
