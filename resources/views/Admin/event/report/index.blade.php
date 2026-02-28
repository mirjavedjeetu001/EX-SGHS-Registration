@extends('Admin.master')
@section('title')Event Reports@endsection

@section('content')
<div class="page-header flex items-center justify-between">
    <h1 class="page-title">Event Reports</h1>
    <a href="{{ route('event.create') }}" class="btn-primary">+ Create Event</a>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h2 class="text-lg font-semibold text-gray-800">Filter Reports</h2>
    </div>
    <form action="{{ route('event.report.result') }}" method="GET" enctype="multipart/form-data" target="_blank">
        @csrf
        <div class="card-body">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <div>
                    <label class="form-label">Event</label>
                    <select class="form-select @error('event_id') border-red-500 @enderror" name="event_id" id="event_id">
                        <option value="">All Events</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}">{{ $event->title }}</option>
                        @endforeach
                    </select>
                    @error('event_id')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Batch</label>
                    <select class="form-select @error('batch') border-red-500 @enderror" name="batch" id="batch">
                        <option value="">All Batches</option>
                        @foreach ($batchs as $batch)
                            <option value="{{ $batch->Batch }}">{{ $batch->Batch }}</option>
                        @endforeach
                    </select>
                    @error('batch')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Size</label>
                    <select class="form-select" name="size" id="size">
                        <option value="">All Sizes</option>
                        @foreach ($sizes as $size)
                            <option value="{{ $size }}">{{ $size }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Quantity</label>
                    <select class="form-select" name="remark" id="remark">
                        <option value="">All</option>
                        @foreach ($remarks as $remark)
                            <option value="{{ $remark }}">{{ $remark }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">From Date</label>
                    <input type="text" class="form-input" id="from_date" name="from_date"
                        value="{{ old('from_date') }}" placeholder="YYYY-MM-DD">
                </div>

                <div>
                    <label class="form-label">To Date</label>
                    <input type="text" class="form-input" id="to_date" name="to_date"
                        value="{{ old('to_date') }}" placeholder="YYYY-MM-DD">
                </div>

                <div>
                    <label class="form-label">Keyword</label>
                    <input type="text" class="form-input" name="keyword"
                        value="{{ old('keyword') }}" placeholder="Search keyword">
                </div>

            </div>
        </div>
        <div class="border-t border-gray-200 px-6 py-4 flex justify-center gap-3">
            <button type="submit" class="btn-primary">Generate Report</button>
            <button type="reset" class="btn-danger">Reset</button>
        </div>
    </form>
</div>
@endsection

@push('footer')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
$(function() {
    var dateFormat = "yy-mm-dd",
        from = $("#from_date").datepicker({ changeMonth: true, numberOfMonths: 2, dateFormat: 'yy-mm-dd' })
            .on("change", function() { to.datepicker("option", "minDate", getDate(this)); }),
        to = $("#to_date").datepicker({ changeMonth: true, numberOfMonths: 2, dateFormat: 'yy-mm-dd' })
            .on("change", function() { from.datepicker("option", "maxDate", getDate(this)); });
    function getDate(el) {
        var d; try { d = $.datepicker.parseDate(dateFormat, el.value); } catch(e) { d = null; } return d;
    }
});
</script>
@endpush
