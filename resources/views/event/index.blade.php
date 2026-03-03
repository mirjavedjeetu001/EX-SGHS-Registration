@extends('Home.app')
@section('title', 'EX-SGHS Events')

@push('header')
<style>
/* Countdown Timer Styles */
.event-countdown-counter { display: inline-flex; gap: 0.5rem; }
.event-countdown-counter .counter-item {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    background: linear-gradient(135deg, #fff7ed, #ffedd5);
    border: 1px solid #fed7aa;
    border-radius: 0.5rem;
    padding: 0.25rem 0.5rem;
    min-width: 40px;
}
.event-countdown-counter .single-cont {
    font-size: 1rem;
    font-weight: 700;
    color: #c2410c;
    line-height: 1;
}
.event-countdown-counter .counter-label {
    font-size: 0.625rem;
    font-weight: 500;
    color: #9a3412;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Page header --}}
    <div class="mb-8">
        <h1 class="page-title">Events</h1>
        <p class="page-subtitle">Stay updated with EX-SGHS gatherings and celebrations</p>
    </div>

    @forelse ($events as $event)
    <div class="card mb-6 overflow-hidden">
        <div class="flex flex-col md:flex-row">
            {{-- Event image --}}
            <div class="md:w-80 flex-shrink-0">
                @if ($event->image)
                    <img loading="lazy" class="w-full h-56 md:h-full object-cover"
                         src="{{ asset('storage/event/' . $event->image) }}"
                         alt="{{ $event->title }}" />
                @else
                    <img loading="lazy" class="w-full h-56 md:h-full object-cover"
                         src="{{ asset('event/events.jpg') }}"
                         alt="{{ $event->title }}" />
                @endif
            </div>

            {{-- Event content --}}
            <div class="flex-1 p-6 flex flex-col justify-between">
                <div>
                    {{-- Date badge --}}
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100 rounded-full px-3 py-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $event->to_date->format('d F, Y') }}
                        </span>
                        @if ($event->is_active)
                            <span class="badge-green">Active</span>
                        @else
                            <span class="badge-gray">Closed</span>
                        @endif
                    </div>

                    {{-- Countdown Timer --}}
                    @php
                        $now = now();
                        $eventStarted = $event->from_date <= $now;
                        $eventPassed = $event->to_date < $now;
                    @endphp
                    
                    @if (!$eventStarted)
                    {{-- Event hasn't started yet - show countdown to start --}}
                    <div class="flex items-center gap-2 text-sm text-blue-600 font-medium mb-3">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-xs">Starts in:</span>
                        <span class="event-countdown-counter" data-date="{{ $event->from_date->format('Y/m/d H:i:s') }}"></span>
                    </div>
                    @elseif ($event->is_active && !$eventPassed)
                    {{-- Event is ongoing - show countdown to end --}}
                    <div class="flex items-center gap-2 text-sm text-orange-600 font-medium mb-3">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-xs">Registration ends in:</span>
                        <span class="event-countdown-counter" data-date="{{ $event->to_date->format('Y/m/d H:i:s') }}"></span>
                    </div>
                    @endif

                    <h2 class="text-xl font-bold text-gray-900 mb-2">
                        <a href="{{ route('event', [$event->id]) }}" class="hover:text-blue-700 transition-colors">{{ $event->title }}</a>
                    </h2>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {!! Str::words($event->description, 30, '...') !!}
                    </p>
                </div>

                <div class="flex items-center gap-3 mt-5">
                    <a href="{{ route('event', [$event->id]) }}" class="btn-secondary btn-sm">
                        View Details
                    </a>
                    @if ($event->is_active && $eventStarted && !$eventPassed)
                        <a href="{{ route('event.register', [$event->id]) }}" class="btn-primary btn-sm">
                            <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            {{ $event->category == 2 ? 'Submit' : 'Join Event' }}
                        </a>
                    @elseif (!$eventStarted)
                        <span class="text-xs text-blue-600 bg-blue-50 px-3 py-2 rounded-lg border border-blue-200">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Registration opens soon
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center py-16">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="text-gray-500 text-lg font-medium">No events found</p>
            <p class="text-gray-400 text-sm mt-1">Check back soon for upcoming events.</p>
        </div>
    </div>
    @endforelse

    {{-- Pagination --}}
    @if ($events->hasPages())
    <div class="flex justify-center mt-8">
        {{ $events->links() }}
    </div>
    @endif

</div>
@endsection

@push('footer')
    <script src="{{ asset('event/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('event/js/custom.js') }}"></script>
@endpush
