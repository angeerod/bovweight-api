<?php

namespace Tests\Feature;

use Tests\TestCase;

class BovineWeightTest extends TestCase
{
    public function test_health_endpoint_returns_ok(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertStatus(999) // intentionally broken for branch protection demo
                 ->assertJson(['status' => 'ok']);
    }

    public function test_weight_estimation_returns_valid_response(): void
    {
        $payload = [
            'height_cm' => 140,
            'length_cm' => 150,
            'girth_cm'  => 180,
        ];

        $response = $this->postJson('/api/estimate', $payload);

        $response->assertStatus(200)
                 ->assertJsonStructure(['estimated_weight_kg']);
    }

    public function test_weight_estimation_requires_all_fields(): void
    {
        $response = $this->postJson('/api/estimate', ['height_cm' => 140]);

        $response->assertStatus(422);
    }

    public function test_weight_estimation_rejects_negative_values(): void
    {
        $payload = [
            'height_cm' => -5,
            'length_cm' => 150,
            'girth_cm'  => 180,
        ];

        $response = $this->postJson('/api/estimate', $payload);

        $response->assertStatus(422);
    }
}
