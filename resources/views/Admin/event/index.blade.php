@extends('Admin.master')
@section('title', 'Events')

@push('header')
<style>
    .event-card {
        background: #fff;
        border-radius: 1rem;
        border: 1px solid #f3f4f6;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .event-card:hover {
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.06), 0 4px 10px -5px rgba(0,0,0,0.04);
        border-color: #e5e7eb;
        transform: translateY(-2px);
    }
    .stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-2px);
    }
    .stat-pattern {
        position: absolute;
        inset: 0;
        opacity: 0.06;
        background-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='1' cy='1' r='1' fill='white'/%3E%3C/svg%3E");
    }
    .event-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.625rem;
        border-radius: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .action-btn {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }
    .action-btn:hover {
        transform: scale(1.1);
    }
    .event-img-placeholder {
        min-height: 120px;
    }
</style>
@endpush

@section('content')
{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span>Events Management</span>
        </div>
        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">All Events</h1>
        <p class="text-gray-500 text-sm mt-1">Create, manage, and track all organisation events</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('event.report.view') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl font-medium text-sm hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Report
        </a>
        <a href="{{ route('event.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-xl font-semibold text-sm hover:from-indigo-700 hover:to-indigo-800 transition-all duration-200 shadow-lg shadow-indigo-200 hover:shadow-xl hover:shadow-indigo-200 hover:-translate-y-0.5 active:translate-y-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Event
        </a>
    </div>
</div>

{{-- Statistics Row --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    {{-- Total Events --}}
    <div class="stat-card bg-white border border-gray-100 shadow-sm">
        <div class="relative z-10 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-100 to-blue-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Events</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $totalEvents }}</p>
            </div>
        </div>
    </div>

    {{-- Active Events --}}
    <div class="stat-card bg-white border border-gray-100 shadow-sm">
        <div class="relative z-10 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-100 to-green-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Active</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $activeCount }}</p>
            </div>
        </div>
    </div>

    {{-- Total Registrations --}}
    <div class="stat-card bg-white border border-gray-100 shadow-sm">
        <div class="relative z-10 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-100 to-cyan-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Registrations</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ number_format($total) }}</p>
            </div>
        </div>
    </div>

    {{-- Total Revenue --}}
    <div class="stat-card bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-700 shadow-lg shadow-indigo-200">
        <div class="stat-pattern"></div>
        <div style="position:absolute;top:-2.5rem;right:-2.5rem;width:8rem;height:8rem;background:rgba(255,255,255,0.1);border-radius:9999px;filter:blur(2rem);"></div>
        <div class="relative z-10 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-indigo-200 uppercase tracking-wider">Revenue</p>
                <p class="text-2xl font-extrabold text-white mt-0.5">৳{{ number_format($total_amount) }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Alert --}}
@if (Session::has('success'))
<div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3">
    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    </div>
    <span class="text-sm font-medium text-emerald-800">{{ Session::get('success') }}</span>
</div>
@endif

{{-- Status Toggle --}}
<div class="flex items-center gap-2 mb-6">
    <a href="{{ route('event.view', ['status' => 'active']) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200
              {{ $status === 'active' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-200' : 'bg-gradient-to-r from-gray-50 to-gray-100 text-gray-700 border-2 border-gray-200 hover:border-gray-300' }}">
        <span class="w-2 h-2 rounded-full {{ $status === 'active' ? 'bg-emerald-300' : 'bg-emerald-500' }}"></span>
        Active
        <span class="ml-0.5 px-1.5 py-0.5 rounded-md text-xs {{ $status === 'active' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-700 border border-emerald-200' }}">{{ $activeCount }}</span>
    </a>
    <a href="{{ route('event.view', ['status' => 'inactive']) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200
              {{ $status === 'inactive' ? 'bg-red-600 text-white shadow-lg shadow-red-200' : 'bg-gradient-to-r from-gray-50 to-gray-100 text-gray-700 border-2 border-gray-200 hover:border-gray-300' }}">
        <span class="w-2 h-2 rounded-full {{ $status === 'inactive' ? 'bg-red-300' : 'bg-red-500' }}"></span>
        Inactive
        <span class="ml-0.5 px-1.5 py-0.5 rounded-md text-xs {{ $status === 'inactive' ? 'bg-white/20 text-white' : 'bg-red-100 text-red-700 border border-red-200' }}">{{ $inactiveCount }}</span>
    </a>
    <a href="{{ route('event.view', ['status' => 'all']) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200
              {{ $status === 'all' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-gradient-to-r from-gray-50 to-gray-100 text-gray-700 border-2 border-gray-200 hover:border-gray-300' }}">
        All
        <span class="ml-0.5 px-1.5 py-0.5 rounded-md text-xs {{ $status === 'all' ? 'bg-white/20 text-white' : 'bg-indigo-100 text-indigo-700 border border-indigo-200' }}">{{ $totalEvents }}</span>
    </a>
</div>

{{-- Events List --}}
@if($events->count() > 0)
<div class="space-y-4">
    @foreach ($events as $key => $event)
    <div class="event-card">
        <div class="flex flex-col sm:flex-row">
            {{-- Event Image --}}
            <div class="sm:w-48 lg:w-56 flex-shrink-0">
                @if ($event->image)
                    <img loading="lazy" src="{{ asset('storage/event/' . $event->image) }}"
                         class="w-full h-40 sm:h-full object-cover"
                         alt="{{ $event->title }}"
                         onerror="this.parentElement.innerHTML='<div class=\'w-full h-40 sm:h-full bg-gradient-to-br from-indigo-100 via-blue-50 to-purple-100 flex items-center justify-center event-img-placeholder\'><svg class=\'w-12 h-12 text-indigo-300\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z\'/></svg></div>'">
                @else
                    <div class="w-full h-40 sm:h-full bg-gradient-to-br from-indigo-100 via-blue-50 to-purple-100 flex items-center justify-center event-img-placeholder">
                        <svg class="w-12 h-12 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
            </div>

            {{-- Event Content --}}
            <div class="flex-1 p-5 sm:p-6 flex flex-col justify-between">
                <div>
                    {{-- Badges --}}
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        @if ($event->is_active)
                            <span class="event-badge bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>
                                Active
                            </span>
                        @else
                            <span class="event-badge bg-red-50 text-red-600 border border-red-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-400 inline-block"></span>
                                Inactive
                            </span>
                        @endif
                        @if ($event->is_view_on_web)
                            <span class="event-badge bg-blue-50 text-blue-600 border border-blue-200">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                Public
                            </span>
                        @else
                            <span class="event-badge bg-gray-50 text-gray-500 border border-gray-200">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                Hidden
                            </span>
                        @endif
                        <span class="event-badge bg-amber-50 text-amber-700 border border-amber-200">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            Seq #{{ $event->sequence ?? 0 }}
                        </span>
                    </div>

                    {{-- Title & Place --}}
                    <h3 class="text-lg font-bold text-gray-900 mb-1 truncate">{{ $event->title }}</h3>
                    <div class="flex items-center gap-1.5 text-sm text-gray-500 mb-3">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $event->place }}
                    </div>

                    {{-- Info chips --}}
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                        {{-- Date --}}
                        <div class="flex items-center gap-2 text-sm">
                            <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <span class="text-gray-700 font-medium">{{ $event->from_date->format('M d') }}</span>
                                <span class="text-gray-400 mx-1">&mdash;</span>
                                <span class="text-gray-700 font-medium">{{ $event->to_date->format('M d, Y') }}</span>
                            </div>
                        </div>
                        {{-- Fee --}}
                        <div class="flex items-center gap-2 text-sm">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                                <span class="text-emerald-600 font-bold text-sm">৳</span>
                            </div>
                            <span class="text-gray-900 font-bold">{{ number_format($event->registration_fee) }}</span>
                            <span class="text-gray-400 text-xs">/ person</span>
                        </div>
                    </div>
                </div>

                {{-- Action buttons --}}
                <div class="flex items-center justify-between mt-5 pt-4 border-t border-gray-100">
                    <div class="text-xs text-gray-400">
                        Created {{ $event->created_at->diffForHumans() }}
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('event.view__one', [$event->id]) }}" title="View Details"
                           class="action-btn bg-blue-50 text-blue-600 hover:bg-blue-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                        <a href="{{ route('event.edit', [$event->id]) }}" title="Edit Event"
                           class="action-btn bg-amber-50 text-amber-600 hover:bg-amber-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <a href="{{ route('event.delete', [$event->id]) }}" title="Delete Event"
                           class="action-btn bg-red-50 text-red-500 hover:bg-red-100"
                           onclick="return confirm('Are you sure you want to delete this event? This action cannot be undone.')">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
@if($events->hasPages())
<div class="mt-6 flex justify-center">
    {{ $events->onEachSide(1)->links() }}
</div>
@endif

@else
{{-- Empty State --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
    <div class="max-w-sm mx-auto">
        <div class="w-24 h-24 mx-auto mb-6 rounded-3xl bg-gradient-to-br from-indigo-100 via-blue-50 to-purple-100 flex items-center justify-center">
            <svg class="w-12 h-12 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">No events yet</h3>
        <p class="text-sm text-gray-500 mb-6">Get started by creating your first event for the organisation.</p>
        <a href="{{ route('event.create') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-xl font-semibold text-sm hover:from-indigo-700 hover:to-indigo-800 transition-all duration-200 shadow-lg shadow-indigo-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Your First Event
        </a>
    </div>
</div>
@endif
@endsection
