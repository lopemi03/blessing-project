<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;
use App\Mail\EventBookingTicket;

class BookingController extends Controller
{
    public function store(Event $event)
    {
        $user = auth()->user();

        // prevent double booking
        if ($event->available_seats <= 0 || $event->bookings()->where('user_id', $user->id)->exists()) {
            return redirect()->back()->with('error', 'Already booked or no seats available.');
        }

        $event->available_seats -= 1;
        $event->save();

        $booking = Booking::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
        ]);

        // Send ticket-style confirmation email
        // Mail::to($user->email ?? 'student@example.com')->send(new EventBookingTicket($event, $user));

        return redirect()->route('dashboard')->with('success', 'Booking successful!');
    }
}
