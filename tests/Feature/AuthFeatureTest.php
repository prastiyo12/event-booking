<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_login()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => 'secret123',
            'role' => 'customer'
        ]);

        $response->assertStatus(201)->assertJsonStructure(['token']);

        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'secret123'
        ])
        ->assertStatus(200)
        ->assertJsonStructure(['token']);
    }
}
