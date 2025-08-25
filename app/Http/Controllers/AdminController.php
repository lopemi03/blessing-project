<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Booking;

class AdminController extends Controller
{
    public function index() {
        $eventsCount = Event::count();
        $bookedEventsCount = Booking::count();
        
        return view('admin.dashboard', compact('eventsCount', 'bookedEventsCount'));
    }

    // Store new event
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'available_seats' => 'required|integer|min:1',
        ]);

        Event::create($validated);

        return redirect()->back()->with('success', 'Event added successfully.');
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'available_seats' => 'required|integer|min:1',
        ]);

        $event->update($request->all());

        return redirect()->back()->with('success', 'Event updated successfully.');
    }

    // Delete event
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->back()->with('success', 'Event deleted successfully.');
    }

    public function events() {
        $events = Event::with(['bookings.user'])->get();

        return view('admin.events', compact('events'));
    }
}
