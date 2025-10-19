@extends('Admin.master')

@section('title')
    Search Result
@endsection

@section('content')
    <div class="card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>ID Card Search Results</h4>
            @if (isset($students) && $students->count() > 1)
                <div class="text-end">
                    <a href="{{ route('idcard.search.bulk', [
                        'from_date' => request()->get('from_date'),
                        'to_date' => request()->get('to_date'),
                        'to_date' => request()->get('to_date'),
                        'batch' => request()->get('batch'),
                        'keyword' => request()->get('keyword'),
                    ]) }}" class="btn btn-icon btn btn-primary">
                        <i class="fas fa-id-card"></i>
                        <span>Bulk ID Card Generator</span>
                    </a>
                </div>
            @endif
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr>
                            <th scope="col" width="5%">#</th>
                            <th scope="col" width="10%">Photo</th>
                            <th scope="col" width="25%">FullName</th>
                            <th scope="col" width="10%">Batch</th>
                            <th scope="col" width="10%">PhoneNumber</th>
                            <th scope="col" width="15%">Email</th>
                            <th scope="col" width="15%">Created</th>
                            <th scope="col" width="10%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $key => $student)
                            <tr>
                                <th scope="row">{{ $key + $students->firstItem() }}</th>
                                <td>
                                    <div class="d-flex">
                                        @if ($student->FilePath)
                                            <img src="{{ asset('Uploads/' . $student->FilePath) }}" class="mr-3" width="60" alt="...">
                                        @else
                                            <img src="{{ asset('idcard/no-image.png') }}" class="mr-3" width="60" alt="...">
                                        @endif
                                        <div class="mx-1">
                                            <h6 class="m-0 text-mute">{{ $student->UserId }}</h6>
                                            <small>{{ $student->Profession }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $student->FullName }}</td>
                                <td>{{ $student->Batch }}</td>
                                <td>{{ $student->PhoneNumber }}</td>
                                <td>{{ $student->Email }}</td>
                                <td>{{ $student->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="d-flex justify-content-end flex-sm-row action-btn">
                                        <a target="_blank" href="{{ route('idcard.search.single_generator', [$student->id]) }}" title="Generator" class="btn btn-sm btn-icon btn-info">
                                            <i class="fas fa-id-card"></i>
                                        </a>
                                    </div>
                                </td>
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
        <div class="card-footer d-flex justify-content-between">
            <span>
                <b>Total: </b> {{ $students->total() }}
            </span>
            <span>
                {{ $students->withQueryString()->onEachSide(1)->links() }}
            </span>
        </div>
    </div>
@endsection

@push('footer')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <script>
        $(document).ready(function() {
            $("#from_date, #to_date").datepicker({
                dateFormat: 'yy-mm-dd',
                changeMonth: true,
                changeYear: true
            });
        });
    </script>
@endpush
