<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ResolutionTypeGetTest extends TestCase
{
    use RefreshDatabase;

    const array EXPECTED_JSON_STRUCTURE = [
        'data' => [
            'resolution_types' => [
                '*' => [
                    'id',
                    'name',
                    'count'
                ]
            ]
        ]
    ];

    /**
     * Basic test, see if the Json is valid.
     */
    public function test_json_is_valid(): void
    {
        $this->seed();

        $response = $this->get('/api/reports/work-tasks/resolutions');

        $response->assertStatus(200)->assertJsonStructure(self::EXPECTED_JSON_STRUCTURE);
    }

    /**
     * We should get an error if the From date is after the To Date
     */
    public function test_for_from_date_before_to_date(): void
    {
        $this->seed();

        $dateTo = now()->format('Y-m-d');
        $dateFrom = now()->addDays(10)->format('Y-m-d');

        $response = $this->getJson('/api/reports/work-tasks/resolutions?from='.$dateFrom.'&to='.$dateTo.'');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['to']);
    }

    public function test_for_from_and_to_date_being_invalid(): void
    {
        $this->seed();

        $dateTo = 'NOT A DATE';
        $dateFrom = 'ALSO NOT A DATE';

        $response = $this->getJson('/api/reports/work-tasks/resolutions?from='.$dateFrom.'&to='.$dateTo.'');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['to', 'from']);
    }

    public function test_for_to_date_being_invalid(): void
    {
        $this->seed();

        $dateTo = $dateTo = now()->format('Y-m-d');
        $dateFrom = 'NOT A DATE';

        $response = $this->getJson('/api/reports/work-tasks/resolutions?from='.$dateFrom.'&to='.$dateTo.'');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['from']);
    }

    public function test_for_from_date_being_invalid(): void
    {
        $this->seed();

        $dateFrom = now()->format('Y-m-d');
        $dateTo = 'NOT A DATE';

        $response = $this->getJson('/api/reports/work-tasks/resolutions?from='.$dateFrom.'&to='.$dateTo.'');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['to']);
    }

    public function test_for_valid_dates(): void
    {
        $this->seed();

        $dateTo = now()->format('Y-m-d');
        $dateFrom = now()->subDays(10)->format('Y-m-d');

        $response = $this->getJson('/api/reports/work-tasks/resolutions?from='.$dateFrom.'&to='.$dateTo.'');

        $response->assertStatus(200)->assertJsonStructure(self::EXPECTED_JSON_STRUCTURE);
    }


}
