<?php

namespace Database\Seeders;

use App\Models\ResolutionType;
use Illuminate\Database\Seeder;

class ResolutionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds. Create 10 Resolution types.
     */
    public function run(): void
    {
        ResolutionType::factory()
            ->count(3)
            ->create();
    }
}
