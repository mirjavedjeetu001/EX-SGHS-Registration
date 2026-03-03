@extends('Admin.master')
@section('title', 'Event | ' . $event->title)

@section('content')
<div class="page-header flex items-center justify-between">
    <h1 class="page-title">{{ $event->title }}</h1>
    <div class="flex gap-2">
        <a href="{{ route('event.edit', [$event->id]) }}" class="btn-primary btn-sm">Edit</a>
        <a href="{{ route('event.view') }}" class="btn-secondary btn-sm">&#8592; All Events</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-4">
    <div class="lg:col-span-2 card">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-gray-800">Event Details</h2>
        </div>
        <div class="card-body">
            <dl class="divide-y divide-gray-100">
                <div class="py-3 flex gap-4">
                    <dt class="w-40 text-sm font-medium text-gray-500 shrink-0">Title</dt>
                    <dd class="text-sm text-gray-800 font-semibold">{{ $event->title }}</dd>
                </div>
                <div class="py-3 flex gap-4">
                    <dt class="w-40 text-sm font-medium text-gray-500 shrink-0">Place</dt>
                    <dd class="text-sm text-gray-800">{{ $event->place }}</dd>
                </div>
                <div class="py-3 flex gap-4">
                    <dt class="w-40 text-sm font-medium text-gray-500 shrink-0">From Date</dt>
                    <dd class="text-sm text-gray-800">{{ $event->from_date->format('M d, Y') }}</dd>
                </div>
                <div class="py-3 flex gap-4">
                    <dt class="w-40 text-sm font-medium text-gray-500 shrink-0">To Date</dt>
                    <dd class="text-sm text-gray-800">{{ $event->to_date->format('M d, Y') }}</dd>
                </div>
                <div class="py-3 flex gap-4">
                    <dt class="w-40 text-sm font-medium text-gray-500 shrink-0">Registration Fee</dt>
                    <dd class="text-sm text-gray-800 font-semibold text-green-700">{{ $event->registration_fee }}</dd>
                </div>
                <div class="py-3 flex gap-4">
                    <dt class="w-40 text-sm font-medium text-gray-500 shrink-0">Show on Web</dt>
                    <dd>
                        @if ($event->is_view_on_web)
                            <span class="badge-green">Yes</span>
                        @else
                            <span class="badge-red">No</span>
                        @endif
                    </dd>
                </div>
                <div class="py-3 flex gap-4">
                    <dt class="w-40 text-sm font-medium text-gray-500 shrink-0">Sequence</dt>
                    <dd class="text-sm text-gray-800">{{ $event->sequence }}</dd>
                </div>
                <div class="py-3 flex gap-4">
                    <dt class="w-40 text-sm font-medium text-gray-500 shrink-0">Status</dt>
                    <dd>
                        @if ($event->is_active)
                            <span class="badge-green">Active</span>
                        @else
                            <span class="badge-red">Inactive</span>
                        @endif
                    </dd>
                </div>
                <div class="py-3 flex gap-4">
                    <dt class="w-40 text-sm font-medium text-gray-500 shrink-0">Created By</dt>
                    <dd class="text-sm text-gray-800">{{ $event->created_by ? $event->creator->name : '—' }}</dd>
                </div>
                <div class="py-3">
                    <dt class="text-sm font-medium text-gray-500 mb-2">Description</dt>
                    <dd class="prose prose-sm max-w-none text-gray-700">{!! $event->description !!}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="card h-fit">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-gray-800">Event Image</h2>
        </div>
        <div class="card-body flex justify-center">
            @if ($event->image)
                <img loading="lazy" src="{{ asset('storage/event/' . $event->image) }}" class="rounded-xl w-full object-cover" alt="{{ $event->title }}">
            @else
                <img loading="lazy" src="{{ asset('idcard/no-image.png') }}" class="rounded-xl w-full object-cover" alt="No Image">
            @endif
        </div>
    </div>

    @if($event->fields->count() > 0)
    <div class="card h-fit lg:col-span-3">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-gray-800">Custom Registration Fields ({{ $event->fields->count() }})</h2>
        </div>
        <div class="card-body">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-2 px-3 text-gray-500 font-medium">#</th>
                            <th class="text-left py-2 px-3 text-gray-500 font-medium">Label</th>
                            <th class="text-left py-2 px-3 text-gray-500 font-medium">Type</th>
                            <th class="text-left py-2 px-3 text-gray-500 font-medium">Options</th>
                            <th class="text-left py-2 px-3 text-gray-500 font-medium">Required</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($event->fields as $i => $field)
                        <tr class="border-b border-gray-100">
                            <td class="py-2 px-3 text-gray-400">{{ $i + 1 }}</td>
                            <td class="py-2 px-3 font-medium text-gray-800">{{ $field->label }}</td>
                            <td class="py-2 px-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-indigo-100 text-indigo-700">{{ ucfirst($field->type) }}</span>
                            </td>
                            <td class="py-2 px-3 text-gray-600">
                                @if($field->options)
                                    {{ implode(', ', $field->options) }}
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="py-2 px-3">
                                @if($field->is_required)
                                    <span class="badge-green">Yes</span>
                                @else
                                    <span class="text-gray-400">No</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
