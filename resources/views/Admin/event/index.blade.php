@extends('Admin.master')
@section('title')Events@endsection

@section('content')
<div class="page-header flex items-center justify-between">
    <h1 class="page-title">Events</h1>
    <a href="{{ route('event.create') }}" class="btn-primary">
        + Create Event
    </a>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 max-w-md">
    <div class="stat-card">
        <p class="text-sm text-gray-500 uppercase tracking-wide">Total Registrations</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $total }}</p>
    </div>
    <div class="stat-card">
        <p class="text-sm text-gray-500 uppercase tracking-wide">Total Amount</p>
        <p class="text-2xl font-bold text-green-700 mt-1">{{ $total_amount }}</p>
    </div>
</div>

@if (Session::has('success'))
<div class="alert-success mt-4">{{ Session::get('success') }}</div>
@endif

<div class="card mt-4">
    <div class="card-body overflow-x-auto p-0">
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Event</th>
                    <th>From</th>
                    <th>To</th>
                    <th>On Web</th>
                    <th>Seq.</th>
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
                                <img src="{{ asset('/storage/event/' . $event->image) }}" class="w-12 h-12 rounded-lg object-cover" alt="">
                            @else
                                <img src="{{ asset('idcard/no-image.png') }}" class="w-12 h-12 rounded-lg object-cover" alt="">
                            @endif
                            <div>
                                <p class="font-semibold text-blue-700">{{ $event->title }}</p>
                                <p class="text-xs text-gray-500">{{ $event->place }}</p>
                                <p class="text-xs text-gray-400">Fee: {{ $event->registration_fee }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="text-sm">{{ $event->from_date->format('M d, Y') }}</td>
                    <td class="text-sm">{{ $event->to_date->format('M d, Y') }}</td>
                    <td>
                        @if ($event->is_view_on_web)
                            <span class="badge-green">Yes</span>
                        @else
                            <span class="badge-red">No</span>
                        @endif
                    </td>
                    <td>{{ $event->sequence }}</td>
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
                                onclick="return confirm('Are you sure?')">Del</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-gray-500 py-8">No events found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
        {{ $events->onEachSide(1)->links() }}
    </div>
</div>
@endsection
