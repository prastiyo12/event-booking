<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->pluck('id')->toArray();
        $tickets = Ticket::pluck('id')->toArray();
        $statuses = ['pending', 'confirmed', 'cancelled'];

        $uniqueCombinations = collect([]);

        while ($uniqueCombinations->count() < 20) {
            $combo = [
                'user_id'   => collect($customers)->random(),
                'ticket_id' => collect($tickets)->random(),
                'status'    => collect($statuses)->random(),
                'quantity'  => rand(1, 3),
            ];

            // hanya tambahkan jika belum ada kombinasi yang sama
            if (!$uniqueCombinations->contains(fn ($item) =>
                $item['user_id'] === $combo['user_id'] &&
                $item['ticket_id'] === $combo['ticket_id'] &&
                $item['status'] === $combo['status']
            )) {
                $uniqueCombinations->push($combo);
            }
        }

        // Insert ke database
        foreach ($uniqueCombinations as $booking) {
            Booking::create($booking);
        }
    }
}
