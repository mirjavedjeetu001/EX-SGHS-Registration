@extends('Admin.master')
@section('title', 'Events')

@section('content')
<div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="page-title">Events Management</h1>
        <p class="text-sm text-gray-500 mt-1">Create and manage organization events</p>
    </div>
    <a href="{{ route('event.create') }}" class="btn-primary inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Create Event
    </a>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase font-semibold tracking-wide">Event Registrations</p>
                <p class="text-xl font-bold text-gray-900 mt-0.5">{{ number_format($total) }}</p>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-r from-emerald-600 to-green-600 rounded-xl shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-emerald-200 uppercase font-semibold tracking-wide">Total Revenue</p>
                <p class="text-xl font-bold text-white mt-0.5">৳{{ number_format($total_amount) }}</p>
            </div>
        </div>
    </div>
</div>

@if (Session::has('success'))
<div class="alert-success mb-4">{{ Session::get('success') }}</div>
@endif

<div class="card">
    <div class="card-body overflow-x-auto p-0">
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Event</th>
                    <th>Duration</th>
                    <th>Web</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $key => $event)
                <tr>
                    <td>{{ $key + $events->firstItem() }}</td>
                    <td>
                        <div class="flex items-center gap-3">
                            @if ($event->image)
                                <img src="{{ asset('/storage/event/' . $event->image) }}" class="w-12 h-12 rounded-lg object-cover border border-gray-200" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                            @else
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-semibold text-gray-900 truncate">{{ $event->title }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $event->place }}</p>
                                <p class="text-xs font-semibold text-emerald-600">৳{{ number_format($event->registration_fee) }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="text-xs">
                            <p class="text-gray-600">{{ $event->from_date->format('M d, Y') }}</p>
                            <p class="text-gray-400">to {{ $event->to_date->format('M d, Y') }}</p>
                        </div>
                    </td>
                    <td>
                        @if ($event->is_view_on_web)
                            <span class="badge-green">Yes</span>
                        @else
                            <span class="badge-gray">No</span>
                        @endif
                    </td>
                    <td>
                        @if ($event->is_active)
                            <span class="badge-green">Active</span>
                        @else
                            <span class="badge-red">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-1">
                            <a href="{{ route('event.view__one', [$event->id]) }}" title="View"
                                class="btn-secondary btn-sm">View</a>
                            <a href="{{ route('event.edit', [$event->id]) }}" title="Edit"
                                class="btn-primary btn-sm">Edit</a>
                            <a href="{{ route('event.delete', [$event->id]) }}" title="Delete"
                                class="btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this event?')">Del</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-gray-500 py-12">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="font-medium text-gray-600">No events found</p>
                            <a href="{{ route('event.create') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Create your first event &rarr;</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($events->hasPages())
    <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
        {{ $events->onEachSide(1)->links() }}
    </div>
    @endif
</div>
@endsection
