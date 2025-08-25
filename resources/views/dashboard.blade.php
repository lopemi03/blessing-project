<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-16 bg-gray-50 dark:bg-[#161615]">
        
        {{-- Flash Messages --}}
     <style>
    /* Bootstrap-like Alerts */
    .alert {
        position: relative;
        padding: 0.75rem 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid transparent;
        border-radius: 0.25rem;
        font-size: 0.95rem;
        font-weight: 500;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }

    .alert-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }

    /* Optional: mimic Bootstrap's left border highlight */
    .alert::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        border-top-left-radius: inherit;
        border-bottom-left-radius: inherit;
    }

    .alert-success::before {
        background-color: #28a745;
    }

    .alert-danger::before {
        background-color: #dc3545;
    }
    /* Container */
.events-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 24px; /* same as gap-6 */
    margin-top: 5px;
}

/* Card */
.event-card {
    width: 300px;
    height: 380px;
    background: #ffffff;
    border: 1px solid #ddd;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    transition: box-shadow 0.3s ease;
}
.event-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Image */
.event-image {
    position: relative;
    width: 300px;
    height: 200px;
}
.event-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
}
.badge {
    position: absolute;
    top: 8px;
    left: 8px;
    background: #16a34a; /* green */
    color: white;
    font-size: 12px;
    font-weight: bold;
    padding: 4px 8px;
    border-radius: 6px;
}

/* Content */
.event-content {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 16px;
}

/* Rating */
.rating {
    margin-bottom: 8px;
}
.stars {
    color: #facc15; /* yellow */
    font-size: 14px;
}

/* Title */
.event-title {
    font-size: 18px;
    font-weight: 600;
    color: #111;
    margin-bottom: 4px;
    line-height: 1.3;
}

/* Location */
.event-location {
    font-size: 14px;
    color: #666;
    margin-bottom: 12px;
}

/* Seats */
.event-seats {
    font-size: 12px;
    color: #999;
}

/* Button */
.event-btn {
    display: block;
    width: 100%;
    text-align: center;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    color: #333;
    font-weight: 500;
    text-decoration: none;
    transition: background 0.2s ease;
}
.event-btn:hover {
    background: #f5f5f5;
}

/* Empty State */
.no-events {
    text-align: center;
    color: #777;
    width: 100%;
}

</style>

@if (session('success'))
    <div class="alert alert-success max-w-4xl mx-auto">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger max-w-4xl mx-auto">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger max-w-4xl mx-auto">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
        </div>
@endif

{{-- Title Section --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-14 text-center mb-4 mt-3">
    <!-- <h1 class="text-5xl sm:text-6xl font-extrabold tracking-tight text-gray-900 dark:text-white leading-tight">
        Upcoming Events
    </h1>
    <p class="mt-4 text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto leading-relaxed">
        Reserve your seat for the next exciting experience — don’t miss out on the best events happening near you.
    </p> -->

    <div class="alert alert-danger max-w-4xl mx-auto">
    <strong> Upcoming Events</strong>    <br>
    Reserve your seat for the next exciting experience — don’t miss out on the best events happening near you.
    </div>
<div class="events-container">
    @forelse ($events as $event)
        <div class="event-card">
            <!-- Image -->
            <div class="event-image">
                <img src="{{ $event->image_url ?? 'https://tse1.mm.bing.net/th/id/OIP.1raGN9S2cS5_6HmnukkpHQAAAA?rs=1&pid=ImgDetMain&o=7&rm=3' }}" 
                     alt="{{ $event->title }}">
                <span class="badge">Exclusive</span>
            </div>

            <!-- Content -->
            <div class="event-content">
                <div class="rating">
                    <span class="stars">★★★★★</span>
                </div>
                <h3 class="event-title">{{ $event->title }}</h3>
                <p class="event-location">{{ $event->location }}</p>
                <p class="event-seats">({{ $event->available_seats }} ppl)</p>

                <!-- Button -->
                <a href="{{ route('events.show', $event) }}" class="event-btn">View details</a>
            </div>
        </div>
    @empty
        <div class="no-events">
            No events available at the moment.
        </div>
    @endforelse
</div>


    </div>
</x-app-layout>
