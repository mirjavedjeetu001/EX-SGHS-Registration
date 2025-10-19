@extends('Admin.master')

@section('title')
    Event Reports
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Event Reports</h4>
            <div class="text-end">
                <a href="{{ route('event.create') }}" class="btn btn-icon btn btn-primary">
                    <i class="fas fa-plus-square"></i>
                    <span>Create Event</span>
                </a>
                <a target="_blank" href="{{ route('event.report.print', [request()->getQueryString()]) }}" class="btn btn-icon btn btn-warning">
                    <i class="fas fa-print"></i>
                    <span>Print/PDF</span>
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr>
                            <th scope="col" width="5%">#</th>
                            <th scope="col" width="25%">Name</th>
                            <th scope="col" width="10%">Batch</th>
                            <th scope="col" width="10%">Size</th>
                            <th scope="col" width="10%">Pick-Up Point</th>
                            <th scope="col" width="10%">Member ID</th>
                            <th scope="col" width="20%">Event Name</th>
                            <th scope="col" width="15%">Phone Number</th>
                            <th scope="col" width="15%">Registration Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($events as $key => $event)
                            <tr>
                                <th scope="row">{{ $key + $events->firstItem() }}</th>
                                <td>{{ $event->FullName }}</td>
                                <td>{{ $event->Batch }}</td>
                                <td>{{ $event->size }}</td>
                                <td>{{ $event->remark }}</td>
                                <td>{{ $event->UserId }}</td>
                                <td>{{ $event->title }}</td>
                                <td>{{ $event->PhoneNumber }}</td>
                                <td>{{ date('M d, Y h:ia', strtotime($event->created_at)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-primary fw-bold">
                                    Sorry! No data found...
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-center">
            {{ $events->links() }}
        </div>
    </div>
@endsection
