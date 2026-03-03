@extends('Home.app')
@section('title', $event->title . ' — EX-SGHS')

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
    padding: 0.35rem 0.6rem;
    min-width: 48px;
}
.event-countdown-counter .single-cont {
    font-size: 1.125rem;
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
    margin-top: 2px;
}
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ url('/') }}" class="hover:text-blue-600 transition-colors">Home</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('events') }}" class="hover:text-blue-600 transition-colors">Events</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-800 font-medium truncate">{{ $event->title }}</span>
    </nav>

    <div class="card overflow-hidden">

        {{-- Event hero image --}}
        <div class="relative h-72 sm:h-96 bg-gray-100 overflow-hidden">
            @if ($event->image)
                <img loading="lazy" class="w-full h-full object-cover"
                     src="{{ asset('storage/event/' . $event->image) }}"
                     alt="{{ $event->title }}" />
            @else
                <img loading="lazy" class="w-full h-full object-cover"
                     src="{{ asset('event/events.jpg') }}"
                     alt="{{ $event->title }}" />
            @endif
            {{-- Overlay with title --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex flex-col justify-end p-6">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-2">{{ $event->title }}</h1>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 text-sm text-white/90">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $event->place }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-sm text-white/90">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $event->from_date->format('d M, Y') }}@if($event->from_time), {{ \Carbon\Carbon::parse($event->from_time)->format('h:i A') }}@endif
                    </span>
                </div>
            </div>
        </div>

        <div class="card-body">

            {{-- Countdown & join button row --}}
            @php
                $now = now();
                $fromDateTime = $event->from_date->format('Y-m-d') . ' ' . ($event->from_time ?? '00:00:00');
                $toDateTime = $event->to_date->format('Y-m-d') . ' ' . ($event->to_time ?? '23:59:59');
                $eventStart = \Carbon\Carbon::parse($fromDateTime);
                $eventEnd = \Carbon\Carbon::parse($toDateTime);
                $eventStarted = $eventStart <= $now;
                $eventPassed = $eventEnd < $now;
            @endphp
            
            @if (!$eventStarted)
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 p-4 bg-blue-50 border border-blue-100 rounded-xl">
                <div class="flex items-center gap-2 text-blue-700">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm">Registration opens in:</span>
                    <span class="font-semibold event-countdown-counter" data-date="{{ $eventStart->format('Y/m/d H:i:s') }}"></span>
                </div>
                <span class="text-xs text-blue-600 bg-blue-100 px-3 py-2 rounded-lg">
                    Opens {{ $event->from_time ? \Carbon\Carbon::parse($event->from_time)->format('h:i A') : 'soon' }}
                </span>
            </div>
            @elseif ($event->is_active && !$eventPassed)
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 p-4 bg-orange-50 border border-orange-100 rounded-xl">
                <div class="flex items-center gap-2 text-orange-700">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm">Registration ends in:</span>
                    <span class="font-semibold event-countdown-counter" data-date="{{ $eventEnd->format('Y/m/d H:i:s') }}"></span>
                </div>
                <a href="{{ route('event.register', [$event->id]) }}" class="btn-primary inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    {{ $event->category == 2 ? 'Submit' : 'Join this Event' }}
                </a>
            </div>
            @else
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 p-4 bg-red-50 border border-red-100 rounded-xl">
                <div class="flex items-center gap-2 text-red-700">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium">Registration has ended</span>
                </div>
                <span class="badge-red px-4 py-1.5 text-sm">Registration Closed</span>
            </div>
            @endif

            {{-- Description --}}
            <div class="prose prose-blue max-w-none text-gray-700 leading-relaxed">
                {!! $event->description !!}
            </div>

            {{-- Back button --}}
            <div class="mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('events') }}" class="btn-secondary inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Events
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('footer')
    <script src="{{ asset('event/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('event/js/custom.js') }}"></script>
@endpush
