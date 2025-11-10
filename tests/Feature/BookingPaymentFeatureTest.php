<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookingPaymentFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_book_and_pay()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $organizer->id]);
        $ticket = Ticket::factory()->create([
            'event_id' => $event->id,
            'price' => 100,
            'quantity' => 5
        ]);

        $customer = User::factory()->create(['role' => 'customer']);
        $token = $customer->createToken('api')->plainTextToken;

        $booking = $this->withToken($token)->postJson("/api/tickets/{$ticket->id}/bookings", [
            'quantity' => 1
        ])->assertStatus(201);

        $bookingId = $booking->json('id');

        $this->withToken($token)
            ->postJson("/api/bookings/{$bookingId}/payment")
            ->assertStatus(201)
            ->assertJsonStructure(['id', 'amount', 'status']);
    }
}
