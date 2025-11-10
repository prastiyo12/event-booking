<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\Event;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Event::all() as $event) {
            Ticket::factory(3)->create([
                'event_id' => $event->id,
            ]);
        }
    }
}
