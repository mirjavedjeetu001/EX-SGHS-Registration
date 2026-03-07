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
                            {{ $event->from_date->format('d M, Y') }}@if($event->from_time), {{ \Carbon\Carbon::parse($event->from_time)->format('h:i A') }}@endif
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
                        // Combine date + time for accurate comparison
                        $fromDateTime = $event->from_date->format('Y-m-d') . ' ' . ($event->from_time ?? '00:00:00');
                        $toDateTime = $event->to_date->format('Y-m-d') . ' ' . ($event->to_time ?? '23:59:59');
                        $eventStart = \Carbon\Carbon::parse($fromDateTime);
                        $eventEnd = \Carbon\Carbon::parse($toDateTime);
                        $eventStarted = $eventStart <= $now;
                        $eventPassed = $eventEnd < $now;
                    @endphp
                    
                    @if (!$eventStarted)
                    {{-- Event hasn't started yet - show countdown to start --}}
                    <div class="flex items-center gap-2 text-sm text-blue-600 font-medium mb-3">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-xs">Starts in:</span>
                        <span class="event-countdown-counter" data-date="{{ $eventStart->format('Y/m/d H:i:s') }}"></span>
                    </div>
                    @elseif ($event->is_active && !$eventPassed)
                    {{-- Event is ongoing - show countdown to end --}}
                    <div class="flex items-center gap-2 text-sm text-orange-600 font-medium mb-3">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-xs">Registration ends in:</span>
                        <span class="event-countdown-counter" data-date="{{ $eventEnd->format('Y/m/d H:i:s') }}"></span>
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
                            Opens {{ $event->from_time ? \Carbon\Carbon::parse($event->from_time)->format('h:i A') : 'soon' }}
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

    {{-- Verify Registration Section - After Events --}}
    @if(isset($activeViewEvents) && $activeViewEvents->where('category', 1)->count() > 0)
    
    {{-- If user is logged in --}}
    @if(isset($loggedInUser) && $loggedInUser)
        @php 
            $hasAnyRegistration = isset($userEventRegistrations) && $userEventRegistrations->count() > 0;
        @endphp
        
        @if($hasAnyRegistration)
        {{-- User is logged in AND has registrations --}}
        <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-2xl shadow-lg border-2 border-emerald-200 overflow-hidden mt-8">
            <div class="p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row items-start gap-6">
                    {{-- User Info --}}
                    <div class="flex-shrink-0 flex items-center gap-4">
                        @if($loggedInUser->FilePath)
                        <img src="{{ asset('Uploads/' . $loggedInUser->FilePath) }}" alt="{{ $loggedInUser->FullName }}" class="w-16 h-16 rounded-xl object-cover border-2 border-white shadow-md">
                        @else
                        <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        @endif
                        <div>
                            <p class="font-bold text-gray-900">{{ $loggedInUser->FullName }}</p>
                            <p class="text-xs text-gray-500">Batch {{ $loggedInUser->Batch }} • {{ $loggedInUser->UserId }}</p>
                        </div>
                    </div>

                    {{-- Registrations List --}}
                    <div class="flex-1 w-full">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-emerald-800 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Your Event Registrations
                            </h3>
                            <a href="{{ route('verify.registration') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-medium rounded-lg hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                Verify Other
                            </a>
                        </div>
                        
                        <div class="space-y-3">
                            @foreach($activeViewEvents->where('category', 1) as $eventItem)
                            @php $registration = $userEventRegistrations->get($eventItem->id); @endphp
                            <div class="bg-white/80 rounded-xl p-4 border border-emerald-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800">{{ $eventItem->title }}</p>
                                    @if($registration)
                                    <div class="flex flex-wrap items-center gap-3 mt-2">
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            Registered
                                        </span>
                                        <span class="text-lg font-mono font-bold text-indigo-600 tracking-wide">{{ $registration->token }}</span>
                                        @if($registration->guest_count > 0)
                                        <span class="text-xs text-gray-500">+{{ $registration->guest_count }} guests</span>
                                        @endif
                                    </div>
                                    @else
                                    <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold mt-2">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        Not Registered
                                    </span>
                                    @endif
                                </div>
                                <div class="flex gap-2">
                                    @if($registration)
                                    <a href="{{ route('verify.registration') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-xs transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        View Token
                                    </a>
                                    @if($eventItem->guest_enabled || $eventItem->donation_enabled)
                                    <a href="{{ route('event.register', [$eventItem->id]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg text-xs transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                        Add Guest/Donate
                                    </a>
                                    @endif
                                    @else
                                    <a href="{{ route('event.register', [$eventItem->id]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg text-xs transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                        Join Now
                                    </a>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        {{-- User is logged in but has NO registrations --}}
        <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl shadow-lg border-2 border-amber-200 overflow-hidden mt-8">
            <div class="p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    {{-- User Info --}}
                    <div class="flex-shrink-0 flex items-center gap-4">
                        @if($loggedInUser->FilePath)
                        <img src="{{ asset('Uploads/' . $loggedInUser->FilePath) }}" alt="{{ $loggedInUser->FullName }}" class="w-16 h-16 rounded-xl object-cover border-2 border-white shadow-md">
                        @else
                        <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        @endif
                        <div>
                            <p class="font-bold text-gray-900">{{ $loggedInUser->FullName }}</p>
                            <p class="text-xs text-gray-500">Batch {{ $loggedInUser->Batch }} • {{ $loggedInUser->UserId }}</p>
                        </div>
                    </div>

                    {{-- Message --}}
                    <div class="flex-1 text-center sm:text-left">
                        <h3 class="text-lg font-bold text-amber-800 mb-2 flex items-center gap-2 justify-center sm:justify-start">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            You're Not Registered Yet!
                        </h3>
                        <p class="text-amber-700 text-sm mb-4">Register now to join the following active events:</p>
                        
                        <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
                            @foreach($activeViewEvents->where('category', 1) as $eventItem)
                            <a href="{{ route('event.register', [$eventItem->id]) }}" class="inline-flex items-center gap-1.5 bg-amber-100 hover:bg-amber-200 text-amber-800 px-4 py-2 rounded-lg text-sm font-semibold transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                {{ $eventItem->title }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Verify Other Button --}}
                    <div class="flex-shrink-0">
                        <a href="{{ route('verify.registration') }}" class="inline-flex items-center justify-center gap-2 bg-white border-2 border-amber-300 hover:bg-amber-50 text-amber-700 font-semibold py-3 px-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            Verify Other
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    
    @else
    {{-- Original Verify Section for non-logged-in users --}}
    <div class="bg-white rounded-2xl shadow-lg shadow-gray-200/50 border border-gray-100 overflow-hidden mt-8">
        <div class="p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
                {{-- Icon --}}
                <div class="flex-shrink-0">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>

                {{-- Content --}}
                <div class="flex-1 text-center sm:text-left">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Already Registered for an Event?</h3>
                    <p class="text-gray-600 text-sm mb-4">Enter your phone number to verify your registration, view your unique token number, and download your receipt.</p>
                    
                    <div class="flex flex-wrap gap-2 justify-center sm:justify-start mb-4">
                        @foreach($activeViewEvents->where('category', 1) as $eventItem)
                        <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            {{ $eventItem->title }}
                        </span>
                        @endforeach
                    </div>
                </div>

                {{-- Button --}}
                <div class="flex-shrink-0">
                    <a href="{{ route('verify.registration') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-3 px-6 rounded-xl shadow-md shadow-blue-600/25 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Verify Now
                    </a>
                </div>
            </div>
        </div>

        {{-- Footer info --}}
        <div class="bg-gray-50 border-t border-gray-100 px-6 py-4">
            <div class="flex flex-wrap items-center justify-center gap-4 text-xs text-gray-500">
                <span class="inline-flex items-center gap-1">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Secure OTP Verification
                </span>
                <span class="inline-flex items-center gap-1">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    QR Code Token
                </span>
                <span class="inline-flex items-center gap-1">
                    <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    Download Receipt
                </span>
            </div>
        </div>
    </div>
    @endif
    @endif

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
