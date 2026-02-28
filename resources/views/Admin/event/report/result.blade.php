@extends('Admin.master')
@section('title')Event Reports@endsection

@section('content')
<div class="page-header flex items-center justify-between">
    <h1 class="page-title">Event Report Results</h1>
    <div class="flex gap-2">
        <a href="{{ route('event.create') }}" class="btn-primary btn-sm">+ Create Event</a>
        <a target="_blank" href="{{ route('event.report.print', [request()->getQueryString()]) }}"
            class="btn-warning btn-sm">&#128438; Print / PDF</a>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body overflow-x-auto p-0">
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Batch</th>
                    <th>Size</th>
                    <th>Pick-Up Point</th>
                    <th>Member ID</th>
                    <th>Event Name</th>
                    <th>Phone</th>
                    <th>Reg. Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $key => $event)
                <tr>
                    <td>{{ $key + $events->firstItem() }}</td>
                    <td class="font-medium text-gray-800">{{ $event->FullName }}</td>
                    <td>{{ $event->Batch }}</td>
                    <td><span class="badge-blue">{{ $event->size }}</span></td>
                    <td>{{ $event->remark }}</td>
                    <td class="text-xs text-gray-500">{{ $event->UserId }}</td>
                    <td class="font-medium text-blue-700">{{ $event->title }}</td>
                    <td>{{ $event->PhoneNumber }}</td>
                    <td class="text-sm text-gray-500">{{ date('M d, Y h:ia', strtotime($event->created_at)) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-8 text-gray-500">No data found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-200 flex justify-center">
        {{ $events->links() }}
    </div>
</div>
@endsection
