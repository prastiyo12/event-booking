<?php

namespace App\Services;

use App\Models\Booking;

class PaymentService
{
    /**
     * Simulate payment gateway charge logic
     */
    public function charge(Booking $booking, float $amount): string
    {
        // simulate payment outcome (success/fail) based on booking ID
        return $booking->id % 3 === 0
            ? 'failed'
            : 'success';
    }
}
