@extends('Admin.master')

@section('title')
    Event | {{ $event->title }}
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Event | {{ $event->title }}</h4>
            <div class="text-end">
                <a href="{{ route('event.view') }}" class="btn btn-icon btn btn-primary">
                    <i class="fas fa-list"></i>
                    <span>Events</span>
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-striped">
                    <tbody>
                        <tr>
                            <td width="20%">Title</td>
                            <td width="80%">{{ $event->title }}</td>
                        </tr>
                        <tr>
                            <td>Place</td>
                            <td>{{ $event->place }}</td>
                        </tr>
                        <tr>
                            <td>From Date</td>
                            <td>{{ $event->from_date->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                            <td>To Date</td>
                            <td>{{ $event->to_date->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                            <td>Registration Fee</td>
                            <td>{{ $event->registration_fee }}</td>
                        </tr>
                        <tr>
                            <td>Is View On Size</td>
                            <td>
                                @if ($event->is_view_on_size)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-danger">No</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Size Name</td>
                            <td>{{ $event->size_name }}</td>
                        </tr>
                        <tr>
                            <td>Is View On Web</td>
                            <td>
                                @if ($event->is_view_on_web)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-danger">No</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Sequence</td>
                            <td>{{ $event->sequence }}</td>
                        </tr>
                        <tr>
                            <td>Is Active</td>
                            <td>
                                @if ($event->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">InActive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Created By</td>
                            <td>{{ $event->created_by ? $event->creator->name : '' }}</td>
                        </tr>
                        <tr>
                            <td>image</td>
                            <td>
                                @if ($event->image)
                                    <img src="{{ asset('/storage/event/' . $event->image) }}" class="img-fluid" alt="...">
                                @else
                                    <img src="{{ asset('idcard/no-image.png') }}" class="img-fluid" alt="...">
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Description</td>
                            <td>{!! $event->description !!}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
