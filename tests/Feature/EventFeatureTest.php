<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EventFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizer_can_create_event()
    {
        $user = User::factory()->create(['role' => 'organizer']);
        $token = $user->createToken('api')->plainTextToken;

        $response = $this->withToken($token)->postJson('/api/events', [
            'title' => 'Concert',
            'date' => now()->addDays(10),
            'location' => 'Bandung'
        ]);

        $response->assertStatus(201);
    }
}
