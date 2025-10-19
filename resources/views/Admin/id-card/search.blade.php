@extends('Admin.master')

@section('title')
    Search
@endsection

@section('content')
    <div class="card" style="max-width: 70%; margin: 0 auto;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Search ID Card Generator</h4>
        </div>
        <form action="{{ route('idcard.search.result') }}" method="GET" enctype="multipart/form-data" target="_blank">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-3 mb-1">
                        <label class="form-label" for="from_date">From Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('from_date') is-invalid @enderror" id="from_date" name="from_date" value="{{ old('from_date') }}" placeholder="From date" />
                            @error('from_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-3 mb-1">
                        <label class="form-label" for="to_date">To Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('to_date') is-invalid @enderror" id="to_date" name="to_date" value="{{ old('to_date') }}" placeholder="To date" />
                            @error('to_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-3 mb-1">
                        <label class="form-label" for="batch">Batch</label>
                        <div class="input-group">
                            <select class="form-select @error('batch') is-invalid @enderror" name="batch" id="batch">
                                <option value="" selected>Select Batch</option>
                                @foreach ($batchs as $item)
                                    <option value="{{ $item->Batch }}">{{ $item->Batch }}</option>
                                @endforeach
                            </select>
                            @error('batch')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-3 mb-1">
                        <label class="form-label" for="keyword">Keyword</label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('keyword') is-invalid @enderror" id="keyword" name="keyword" value="{{ old('keyword') }}" placeholder="Keyword" />
                            @error('keyword')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="button" class="btn btn-danger me-1">Reset</button>
                <button type="submit" class="btn btn-primary">
                    <span>Submit</span>
                </button>
            </div>
        </form>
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
