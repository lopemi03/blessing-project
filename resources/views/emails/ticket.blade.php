<div style="border: 2px dashed #ccc; padding: 20px; max-width: 500px; margin: auto; background-color: #f9f9f9; font-family: sans-serif;">
    <h2 style="text-align: center; color: #2c3e50;">🎟️ Event Ticket</h2>
    <hr>
    <p><strong>Event:</strong> {{ $event->title }}</p>
    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->date)->format('F j, Y') }}</p>
    <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}</p>
    <p><strong>Location:</strong> {{ $event->location }}</p>
    <p><strong>Attendee:</strong> {{ $user->name }} ({{ $user->email }})</p>
    <hr>
    <p style="text-align: center; color: #888;">Please show this ticket at the entrance.</p>
</div>