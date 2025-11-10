<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Services\PaymentService;

class PaymentController extends Controller
{
    /**
     * Process payment untuk booking
     *
     * @group Payment
     * @authenticated
     *
     * @response 201 {
     *  "id": 1,
     *  "status": "success",
     *  "amount": "200.00"
     * }
     */
    public function pay(Request $request, $bookingId, PaymentService $paymentService)
    {
        $booking = Booking::with("ticket")->findOrFail($bookingId);

        if ($booking->user_id !== $request->user()->id)
            return response()->json(["message" => "Forbidden"], 403);

        $amount = $booking->ticket->price * $booking->quantity;
        $status = $paymentService->charge($booking, $amount);

        $payment = Payment::create([
            "booking_id" => $booking->id,
            "amount" => $amount,
            "status" => $status,
        ]);

        return response()->json($payment, 201);
    }

    /**
     * Get payment detail
     *
     * @group Payment
     * @authenticated
     */
    public function show($id)
    {
        return Payment::with("booking")->findOrFail($id);
    }
}
