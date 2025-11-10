<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Notifications\BookingConfirmed;

class BookingController extends Controller
{
    /**
     * Get booking milik user
     *
     * @group Bookings
     * @authenticated
     *
     * @response 200 {
     *   "data": [{
     *     "id": 1,
     *     "ticket_id": 5,
     *     "status": "confirmed"
     *   }]
     * }
     */
    public function index(Request $request)
    {
        return Booking::with('ticket.event', 'payment')
            ->where('user_id', $request->user()->id)
            ->paginate(10);
    }

    /**
     * Book ticket
     *
     * @group Bookings
     * @authenticated
     *
     * @bodyParam quantity integer required Minimal 1
     *
     * @response 201 {
     *   "id": 1,
     *   "status": "confirmed"
     * }
     */
    public function store(Request $request, $ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);

        $data = $request->validate([
            "quantity" => "required|integer|min:1",
        ]);

        if ($ticket->remaining() < $data["quantity"])
            return response()->json(["message" => "Not enough tickets"], 422);

        $booking = DB::transaction(function () use ($request, $ticket, $data) {
            $booking = Booking::create([
                "user_id" => $request->user()->id,
                "ticket_id" => $ticket->id,
                "quantity" => $data["quantity"],
                "status" => "confirmed"
            ]);

            $request->user()->notify(new BookingConfirmed($booking));
            return $booking;
        });

        return response()->json($booking, 201);
    }

    /**
     * Cancel booking
     *
     * @group Bookings
     * @authenticated
     */
    public function cancel(Request $request, $id)
    {
        $booking = Booking::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $booking->update(["status" => "cancelled"]);

        return response()->json($booking);
    }
}
