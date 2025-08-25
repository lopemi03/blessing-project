<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Book Event') }}
        </h2>
    </x-slot>

    <style>
        /* Force flex layout on larger screens */
        @media (min-width: 768px) {
            .event-container {
                display: flex !important;
                flex-direction: row !important;
                gap: 2rem;
            }
            .event-image, .event-details {
                width: 50% !important;
            }
            .event-image img {
                height: 100%;
                max-height: 500px;
                object-fit: cover;
                border-radius: 0.5rem;
            }
        }
    </style>

    <div class="py-12 bg-gray-50 dark:bg-[#161615]">
        <div class="w-[80%] max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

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

            {{-- Event Details --}}
            <div class="event-container bg-white dark:bg-[#1f1f1c] border border-gray-200 dark:border-[#2E2E2A] rounded-lg shadow-lg p-6 flex flex-col md:flex-row gap-8">

                {{-- LEFT: Image --}}
                <div class="event-image w-full md:w-1/2">
                    <img
                        src="{{ $event->image_url ?? 'https://tse1.mm.bing.net/th/id/OIP.1raGN9S2cS5_6HmnukkpHQAAAA?rs=1&pid=ImgDetMain&o=7&rm=3' }}"
                        alt="{{ $event->title }}"
                        class="w-full h-72 md:h-[450px] object-cover rounded-lg shadow-md"
                    >
                </div>

                {{-- RIGHT: Details --}}
                <div class="event-details w-full md:w-1/2 flex flex-col justify-between">
                    <div>
                        <h1 style="font-size: 30px;" class="font-bold text-gray-900 dark:text-white mb-3">
                            {{ $event->title }}
                        </h1>
                        <p class="text-base text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                            {{ $event->description }}
                        </p>

                        <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-2 mb-4">
                            <li>
                                <strong class="text-gray-900 dark:text-gray-200">Date:</strong>
                                {{ \Carbon\Carbon::parse($event->event_date)->format('F j, Y') }}
                            </li>
                            <li>
                                <strong class="text-gray-900 dark:text-gray-200">Seats Left:</strong>
                                {{ $event->available_seats }}
                            </li>
                        </ul>
                    </div>

                    <form method="POST" action="{{ route('book.event', $event) }}">
                        @csrf
                        <x-primary-button class="w-full md:w-auto md:px-8 py-3 text-lg">
                            Book Now
                        </x-primary-button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
