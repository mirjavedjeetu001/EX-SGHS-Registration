@extends('Admin.master')
@section('title')Search ID Card@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Search ID Card Generator</h1>
    <p class="page-subtitle">Filter members to generate individual or bulk ID cards.</p>
</div>

<div class="max-w-3xl mx-auto mt-4">
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-gray-800">Search Filters</h2>
        </div>
        <form action="{{ route('idcard.search.result') }}" method="GET" enctype="multipart/form-data" target="_blank">
            @csrf
            <div class="card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label class="form-label">From Date</label>
                        <input type="text" class="form-input" id="from_date" name="from_date"
                            value="{{ old('from_date') }}" placeholder="YYYY-MM-DD">
                        @error('from_date')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label">To Date</label>
                        <input type="text" class="form-input" id="to_date" name="to_date"
                            value="{{ old('to_date') }}" placeholder="YYYY-MM-DD">
                        @error('to_date')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label">Batch</label>
                        <select class="form-select @error('batch') border-red-500 @enderror" name="batch" id="batch">
                            <option value="">All Batches</option>
                            @foreach ($batchs as $item)
                                <option value="{{ $item->Batch }}">{{ $item->Batch }}</option>
                            @endforeach
                        </select>
                        @error('batch')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label">Keyword</label>
                        <input type="text" class="form-input" name="keyword"
                            value="{{ old('keyword') }}" placeholder="Name, phone, email...">
                        @error('keyword')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                </div>
            </div>
            <div class="border-t border-gray-200 px-6 py-4 flex gap-3">
                <button type="submit" class="btn-primary">Search</button>
                <button type="reset" class="btn-danger">Reset</button>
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
    $("#from_date, #to_date").datepicker({ dateFormat: 'yy-mm-dd', changeMonth: true, changeYear: true });
});
</script>
@endpush
