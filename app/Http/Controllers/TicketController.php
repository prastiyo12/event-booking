<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Create ticket untuk event
     *
     * @group Tickets
     * @authenticated
     *
     * @bodyParam type string required Example: VIP
     * @bodyParam price numeric required
     * @bodyParam quantity integer required
     *
     * @response 201 {
     *   "id": 5,
     *   "type": "VIP",
     *   "price": 500000
     * }
     */
    public function store(Request $request, Event $event)
    {
        if (!$request->user()->isAdmin() && $event->created_by !== $request->user()->id)
            return response()->json(["message" => "Forbidden"], 403);

        $data = $request->validate([
            "type" => "required",
            "price" => "required|numeric|min:0",
            "quantity" => "required|integer|min:1",
        ]);

        return response()->json($event->tickets()->create($data), 201);
    }

    /**
     * Update ticket
     * @group Tickets
     * @authenticated
     */
    public function update(Request $request, Ticket $ticket)
    {
        if (!$request->user()->isAdmin() && $ticket->event->created_by !== $request->user()->id)
            return response()->json(["message" => "Forbidden"], 403);

        $data = $request->validate([
            "type" => "sometimes|required",
            "price" => "sometimes|numeric|min:0",
            "quantity" => "sometimes|integer|min:1",
        ]);

        $ticket->update($data);
        return response()->json($ticket);
    }

    /**
     * Delete ticket
     * @group Tickets
     * @authenticated
     */
    public function destroy(Request $request, Ticket $ticket)
    {
        if (!$request->user()->isAdmin() && $ticket->event->created_by !== $request->user()->id)
            return response()->json(["message" => "Forbidden"], 403);

        $ticket->delete();
        return response()->json(["message" => "Deleted"]);
    }
}
