@extends('Admin.master')

@section('title')
    Events
@endsection

@section('content')
    <div class="card" style="max-width: 50%; margin: 0 auto;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Total Info</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <td width="50%">Total Registration</td>
                            <td width="50%">{{ $total }}</td>
                        </tr>
                        <tr>
                            <td>Total Amount</td>
                            <td>{{ $total_amount }}</td>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    @if (Session::has('success'))
        <div class="alert alert-info">{{ Session::get('success') }}</div>
    @endif
    <div class="card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Events</h4>
            <div class="text-end">
                <a href="{{ route('event.create') }}" class="btn btn-icon btn btn-primary">
                    <i class="fas fa-plus-square"></i>
                    <span>Create Event</span>
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr>
                            <th scope="col" width="5%">#</th>
                            <th scope="col" width="40%">Event</th>
                            <th scope="col" width="10%">Event From</th>
                            <th scope="col" width="10%">Event To</th>
                            <th scope="col" width="10%">Is View Web</th>
                            <th scope="col" width="8%">Sequence</th>
                            <th scope="col" width="7%">Status</th>
                            <th scope="col" width="10%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($events as $key => $event)
                            <tr>
                                <th scope="row">{{ $key + $events->firstItem() }}</th>
                                <td>
                                    <div class="d-flex">
                                        @if ($event->image)
                                            <img src="{{ asset('/storage/event/' . $event->image) }}" class="mr-3" width="60" alt="...">
                                        @else
                                            <img src="{{ asset('idcard/no-image.png') }}" class="mr-3" width="60" alt="...">
                                        @endif

                                        <div class="mx-1">
                                            <h5 class="m-0 text-primary">{{ $event->title }}</h5>
                                            <h6 class="m-0 text-mute">{{ $event->place }}</h6>
                                            <small>{{ $event->registration_fee }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $event->from_date->format('M d, Y') }}</td>
                                <td>{{ $event->to_date->format('M d, Y') }}</td>
                                <td>
                                    @if ($event->is_view_on_web)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-danger">No</span>
                                    @endif
                                </td>
                                <td>{{ $event->sequence }}</td>
                                <td>
                                    @if ($event->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">InActive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end flex-sm-row action-btn">
                                        <a href="{{ route('event.view__one', [$event->id]) }}" title="View" class="btn btn-sm btn-icon btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('event.edit', [$event->id]) }}" title="Edit" class="btn btn-sm btn-icon btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('event.delete', [$event->id]) }}" title="Delete" class="btn btn-sm btn-icon btn-danger">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-primary fw-bold">
                                    Sorry! No data found...
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            {{ $events->onEachSide(1)->links() }}
        </div>
    </div>
@endsection

@push('header')
    <!-- include summernote css/js -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@endpush

@push('footer')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <!-- include summernote css/js -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#from_date, #to_date").datepicker({
                dateFormat: 'yy-mm-dd',
                changeMonth: true,
                changeYear: true
            });

            $('#description').summernote({
                placeholder: 'Description',
                tabsize: 2,
                height: 230,
                width: "100%"
            });
        });
    </script>
@endpush
