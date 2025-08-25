<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('event_date')->get();

        $bookedEventIds = auth()->user()
            ->bookings()
            ->pluck('event_id')
            ->toArray();

        return view('dashboard', compact('events', 'bookedEventIds'));
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }
}
