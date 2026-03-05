@extends('Admin.master')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">

    {{-- Welcome Header --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-700 rounded-2xl p-6 sm:p-8 shadow-xl">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-10 -right-10 w-56 h-56 bg-white/5 rounded-full blur-2xl"></div>
            <div class="absolute bottom-0 left-0 w-40 h-40 bg-blue-400/10 rounded-full blur-2xl"></div>
            <svg class="absolute right-6 bottom-6 w-28 h-28 text-white/5" fill="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        </div>
        <div class="relative">
            <p class="text-indigo-200 text-sm font-medium mb-1">Welcome back,</p>
            <h1 class="text-2xl sm:text-3xl font-bold text-white mb-2">{{ auth()->user()->name ?? 'Admin' }}</h1>
            <p class="text-blue-200 text-sm max-w-lg">Here's an overview of your organization's activity. Manage members, track registrations, and keep everything running smoothly.</p>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" x-data="{
        animateNum(target, end){
            let start=null;
            const step=(ts)=>{if(!start)start=ts;const p=Math.min((ts-start)/1200,1);document.getElementById(target).textContent=Math.floor(p*end).toLocaleString();if(p<1)requestAnimationFrame(step)};
            requestAnimationFrame(step);
        }
    }" x-init="animateNum('stat-total',{{ $total_registration }});animateNum('stat-today',{{ $todayRegCount }})">
        <div class="group relative bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-blue-500/10 to-blue-600/5 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Registrations</p>
                    <p id="stat-total" class="mt-2 text-3xl font-extrabold text-gray-900">0</p>
                    <div class="mt-3"><span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>All Time</span></div>
                </div>
                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="group relative bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-emerald-500/10 to-emerald-600/5 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Today's Registrations</p>
                    <p id="stat-today" class="mt-2 text-3xl font-extrabold text-gray-900">0</p>
                    <div class="mt-3"><span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>Today</span></div>
                </div>
                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
            </div>
        </div>
        <a href="{{ route('registration_report') }}" class="group relative bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden block">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-purple-500/10 to-purple-600/5 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            <div class="relative">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">View Reports</p>
                <p class="mt-2 text-lg font-bold text-gray-900">Registration Report</p>
                <p class="mt-1 text-xs text-gray-500">View all member data &rarr;</p>
            </div>
        </a>
        <a href="{{ route('event.view') }}" class="group relative bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden block">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-amber-500/10 to-amber-600/5 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            <div class="relative">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Manage</p>
                <p class="mt-2 text-lg font-bold text-gray-900">Events</p>
                <p class="mt-1 text-xs text-gray-500">Create & manage &rarr;</p>
            </div>
        </a>
    </div>

    {{-- Active Events --}}
    @if(isset($activeEvents) && $activeEvents->count() > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-white">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                Active Events
                <span class="ml-2 text-sm font-semibold text-amber-600 bg-amber-100 px-2.5 py-1 rounded-full">{{ $activeEvents->count() }}</span>
                <a href="{{ route('event.view') }}" class="ml-auto text-xs font-medium text-amber-600 hover:text-amber-800">Manage &rarr;</a>
            </h2>
        </div>
        <div class="divide-y divide-gray-50">
            @foreach($activeEvents as $event)
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-gray-50/50 transition-colors">
                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-amber-100 to-orange-100 flex items-center justify-center">
                    @if($event->category == '1')
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @else
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $event->title }}</p>
                    <p class="text-xs text-gray-500">
                        @if($event->category == '1')
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-amber-100 text-amber-700 text-xs font-medium">Event</span>
                        @else
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-purple-100 text-purple-700 text-xs font-medium">ID Card</span>
                        @endif
                        &middot; ৳{{ number_format($event->price) }}
                    </p>
                </div>
                <div class="text-right">
                    <a href="{{ route('event.report.view') }}?event_id={{ $event->id }}" class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 hover:text-blue-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Report
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Event Registrations & Today's Donations --}}
    @if(isset($activeEvents) && $activeEvents->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Today's Event Registrations --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-orange-50 to-white">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-500 to-amber-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    Today's Event Registrations
                    <span class="ml-auto text-sm font-semibold text-orange-600 bg-orange-100 px-2.5 py-1 rounded-full">{{ $todayEventRegCount }}</span>
                </h2>
            </div>
            <div class="divide-y divide-gray-50 max-h-80 overflow-y-auto">
                @forelse($todayEventRegistrations as $reg)
                <div class="px-6 py-4 flex items-center gap-4 hover:bg-gray-50/50 transition-colors">
                    <img src="{{ asset('Uploads/' . ($reg->student->FilePath ?? '')) }}" 
                         onerror="this.src='{{ asset('idcard/no-image.png') }}'" 
                         class="w-11 h-11 rounded-xl object-cover border border-gray-100" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $reg->student->FullName ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">{{ $reg->event->title ?? 'Event' }} &middot; {{ $reg->token }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-medium text-gray-500">{{ date('h:i A', strtotime($reg->created_at)) }}</p>
                        <p class="text-xs text-orange-600 font-semibold">৳{{ number_format($reg->total_amount) }}</p>
                    </div>
                </div>
                @empty
                <div class="px-6 py-10 text-center">
                    <div class="w-16 h-16 mx-auto bg-gray-100 rounded-2xl flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-sm text-gray-400">No event registrations today</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Event Registrations (Last 7) --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-white">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    Recent Event Registrations
                    <a href="{{ route('event.report.view') }}" class="ml-auto text-xs font-medium text-amber-600 hover:text-amber-800">View All &rarr;</a>
                </h2>
            </div>
            <div class="divide-y divide-gray-50 max-h-80 overflow-y-auto">
                @forelse($recentEventRegistrations as $reg)
                <div class="px-6 py-4 flex items-center gap-4 hover:bg-gray-50/50 transition-colors">
                    <img src="{{ asset('Uploads/' . ($reg->student->FilePath ?? '')) }}" 
                         onerror="this.src='{{ asset('idcard/no-image.png') }}'" 
                         class="w-11 h-11 rounded-xl object-cover border border-gray-100" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $reg->student->FullName ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">{{ $reg->event->title ?? 'Event' }} &middot; {{ $reg->token }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-medium text-gray-500">{{ date('d M Y', strtotime($reg->created_at)) }}</p>
                        <p class="text-xs text-amber-600 font-semibold">৳{{ number_format($reg->total_amount) }}</p>
                    </div>
                </div>
                @empty
                <div class="px-6 py-10 text-center">
                    <p class="text-sm text-gray-400">No event registrations yet</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    {{-- Today's Donations --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-rose-50 to-white">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-rose-500 to-pink-600 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                Today's Donations
                <span class="ml-2 text-sm font-semibold text-rose-600 bg-rose-100 px-2.5 py-1 rounded-full">{{ $todayDonationsCount }}</span>
                <span class="text-sm font-semibold text-emerald-600 bg-emerald-100 px-2.5 py-1 rounded-full">৳{{ number_format($todayDonationsAmount) }}</span>
                <a href="{{ route('donation_report') }}" class="ml-auto text-xs font-medium text-rose-600 hover:text-rose-800">View All &rarr;</a>
            </h2>
        </div>
        <div class="divide-y divide-gray-50 max-h-72 overflow-y-auto">
            @forelse($todayDonations as $donation)
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-gray-50/50 transition-colors">
                <div class="flex-shrink-0 w-11 h-11 rounded-xl bg-gradient-to-br from-rose-100 to-pink-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $donation->name }}</p>
                    <p class="text-xs text-gray-500">
                        @if($donation->batch)Batch {{ $donation->batch }} &middot; @endif
                        {{ $donation->category }}
                        @if($donation->purpose) &middot; {{ $donation->purpose }}@endif
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-medium text-gray-500">{{ date('h:i A', strtotime($donation->created_at)) }}</p>
                    <p class="text-xs text-rose-600 font-semibold">৳{{ number_format($donation->donation_amount) }}</p>
                </div>
            </div>
            @empty
            <div class="px-6 py-10 text-center">
                <div class="w-16 h-16 mx-auto bg-gray-100 rounded-2xl flex items-center justify-center mb-3">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <p class="text-sm text-gray-400">No donations today</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Quick Links Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
                    Organization Overview
                </h2>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-blue-50 to-blue-50/30 rounded-xl border border-blue-100/50">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-md shadow-blue-500/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-blue-700">Total Members</p>
                        <p class="text-2xl font-extrabold text-blue-900">{{ $total_registration }}</p>
                    </div>
                    <a href="{{ route('registration_report') }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium">View &rarr;</a>
                </div>
                <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-emerald-50 to-emerald-50/30 rounded-xl border border-emerald-100/50">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-md shadow-emerald-500/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-emerald-700">Registered Today</p>
                        <p class="text-2xl font-extrabold text-emerald-900">{{ $todayRegCount }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg></div>
                    Quick Navigation
                </h2>
            </div>
            <div class="p-6 grid grid-cols-2 gap-3">
                <a href="{{ route('registration_report') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors group"><div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div><span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Members</span></a>
                <a href="{{ route('donation_report') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors group"><div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center group-hover:bg-green-200 transition-colors"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Donations</span></a>
                <a href="{{ route('idcard.view') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors group"><div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center group-hover:bg-purple-200 transition-colors"><svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg></div><span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">ID Cards</span></a>
                <a href="{{ route('event.view') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors group"><div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center group-hover:bg-amber-200 transition-colors"><svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div><span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Events</span></a>
                <a href="{{ route('teachers_info') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors group"><div class="w-10 h-10 rounded-lg bg-cyan-100 flex items-center justify-center group-hover:bg-cyan-200 transition-colors"><svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4"/></svg></div><span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Teachers</span></a>
                <a href="{{ route('user_info') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors group"><div class="w-10 h-10 rounded-lg bg-rose-100 flex items-center justify-center group-hover:bg-rose-200 transition-colors"><svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Users</span></a>
            </div>
        </div>
    </div>

    {{-- Today's Registrations & Recent Members --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Today's Registrations --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-white">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    Today's Registrations
                    <span class="ml-auto text-sm font-semibold text-emerald-600 bg-emerald-100 px-2.5 py-1 rounded-full">{{ $todayRegCount }}</span>
                </h2>
            </div>
            <div class="divide-y divide-gray-50 max-h-96 overflow-y-auto">
                @forelse($todayRegistrations as $member)
                <div class="px-6 py-4 flex items-center gap-4 hover:bg-gray-50/50 transition-colors">
                    <img src="{{ asset('Uploads/'.$member->FilePath) }}" 
                         onerror="this.src='{{ asset('idcard/no-image.png') }}'" 
                         class="w-11 h-11 rounded-xl object-cover border border-gray-100" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $member->FullName }}</p>
                        <p class="text-xs text-gray-500">Batch {{ $member->Batch }} &middot; {{ $member->UserId }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-medium text-gray-500">{{ date('h:i A', strtotime($member->created_at)) }}</p>
                        <p class="text-xs text-emerald-600 font-semibold">৳{{ number_format($member->Amount) }}</p>
                    </div>
                </div>
                @empty
                <div class="px-6 py-10 text-center">
                    <div class="w-16 h-16 mx-auto bg-gray-100 rounded-2xl flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <p class="text-sm text-gray-400">No registrations today</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Registrations --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    Recent Registrations
                    <a href="{{ route('registration_report') }}" class="ml-auto text-xs font-medium text-blue-600 hover:text-blue-800">View All &rarr;</a>
                </h2>
            </div>
            <div class="divide-y divide-gray-50 max-h-96 overflow-y-auto">
                @forelse($recentRegistrations as $member)
                <div class="px-6 py-4 flex items-center gap-4 hover:bg-gray-50/50 transition-colors">
                    <img src="{{ asset('Uploads/'.$member->FilePath) }}" 
                         onerror="this.src='{{ asset('idcard/no-image.png') }}'" 
                         class="w-11 h-11 rounded-xl object-cover border border-gray-100" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $member->FullName }}</p>
                        <p class="text-xs text-gray-500">Batch {{ $member->Batch }} &middot; {{ $member->UserId }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-medium text-gray-500">{{ date('d M Y', strtotime($member->created_at)) }}</p>
                        <p class="text-xs text-blue-600 font-semibold">৳{{ number_format($member->Amount) }}</p>
                    </div>
                </div>
                @empty
                <div class="px-6 py-10 text-center">
                    <p class="text-sm text-gray-400">No registrations yet</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
