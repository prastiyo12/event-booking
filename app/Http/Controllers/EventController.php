<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EventController extends Controller
{
    /**
     * Get list event (search, filter, pagination)
     *
     * @group Events
     * @queryParam q string Cari berdasarkan title
     * @queryParam from string Filter start date. Example: 2025-01-01
     * @queryParam to string Filter end date. Example: 2025-12-31
     * @queryParam location string Filter berdasarkan lokasi
     *
     * @response 200 {
     *   "data": [{
     *     "id": 1,
     *     "title": "Awesome Concert",
     *     "location": "Bandung",
     *     "date": "2025-03-10"
     *   }]
     * }
     */
    public function index(Request $request)
    {
        $query = Event::query()
            ->with("tickets")
            ->searchByTitle($request->q)
            ->filterByDate($request->from, $request->to)
            ->when($request->location, fn ($q, $location) =>
                $q->where("location", "like", "%$location%"))
            ->orderBy("date", "asc");

        $cacheKey = "events_" . md5(json_encode($request->all()));
        return Cache::remember($cacheKey, 300, fn () => $query->paginate(10));
    }

    /**
     * Get detail event
     *
     * @group Events
     * @url /api/events/{id}
     * @response 200 {
     *   "id": 1,
     *   "title": "Music Festival",
     *   "tickets": []
     * }
     */
    public function show($id)
    {
        return Event::with("tickets")->findOrFail($id);
    }

    /**
     * Create event (Organizer/Admin)
     *
     * @group Events
     * @authenticated
     * @bodyParam title string required
     * @bodyParam description string
     * @bodyParam date string required Example: 2025-03-15
     * @bodyParam location string required
     *
     * @response 201 {
     *   "id": 10,
     *   "title": "New Event"
     * }
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            "title" => "required",
            "description" => "nullable",
            "date" => "required|date",
            "location" => "required",
        ]);

        $data["created_by"] = $request->user()->id;
        return response()->json(Event::create($data), 201);
    }

    /**
     * Update event
     *
     * @group Events
     * @authenticated
     */
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        if (!$request->user()->isAdmin() && $event->created_by !== $request->user()->id)
            return response()->json(["message" => "Forbidden"], 403);

        $data = $request->validate([
            "title" => "sometimes|required",
            "description" => "nullable",
            "date" => "sometimes|date",
            "location" => "sometimes|required",
        ]);

        $event->update($data);
        return response()->json($event);
    }

    /**
     * Delete event
     *
     * @group Events
     * @authenticated
     */
    public function destroy(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        if (!$request->user()->isAdmin() && $event->created_by !== $request->user()->id)
            return response()->json(["message" => "Forbidden"], 403);

        $event->delete();
        return response()->json(["message" => "Deleted"]);
    }
}
