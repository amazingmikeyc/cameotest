<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Factories\CallFactory;
use Database\Factories\ResolutionTypeFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ResolutionTypeSeeder::class,
            CallSeeder::class,
            WorkTaskSeeder::class,
        ]);
    }
}
