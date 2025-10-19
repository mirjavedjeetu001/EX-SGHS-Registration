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
            </div>
        </div>
        <form action="{{ route('event.report.result') }}" method="GET" enctype="multipart/form-data" target="_blank">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-2 mb-1">
                        <label class="form-label" for="event_id">Event</label>
                        <div class="input-group">
                            <select class="form-control @error('event_id') is-invalid @enderror" id="event_id" name="event_id">
                                <option value="">Select One</option>
                                @foreach ($events as $event)
                                    <option value="{{ $event->id }}">{{ $event->title }}</option>
                                @endforeach
                            </select>
                            @error('event_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-2 mb-1">
                        <label class="form-label" for="batch">Batch</label>
                        <div class="input-group">
                            <select class="form-control @error('batch') is-invalid @enderror" id="batch" name="batch">
                                <option value="">Select One</option>
                                @foreach ($batchs as $batch)
                                    <option value="{{ $batch->Batch }}">{{ $batch->Batch }}</option>
                                @endforeach
                            </select>
                            @error('batch')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-2 mb-1">
                        <label class="form-label" for="size">Size</label>
                        <div class="input-group">
                            <select class="form-control @error('size') is-invalid @enderror" id="size" name="size">
                                <option value="">Select One</option>
                                @foreach ($sizes as $size)
                                    <option value="{{ $size }}">{{ $size }}</option>
                                @endforeach
                            </select>
                            @error('size')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-2 mb-1">
                        <label class="form-label" for="remark">Quantity</label>
                        <div class="input-group">
                            <select class="form-control @error('remark') is-invalid @enderror" id="remark" name="remark">
                                <option value="">Select One</option>
                                @foreach ($remarks as $remark)
                                    <option value="{{ $remark }}">{{ $remark }}</option>
                                @endforeach
                            </select>
                            @error('remark')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!--<div class="col-12 col-sm-2 mb-1">-->
                    <!--    <label class="form-label" for="size">Pick-up Point</label>-->
                    <!--    <div class="input-group">-->
                    <!--        <select class="form-control @error('size') is-invalid @enderror" id="size" name="size">-->
                    <!--            <option value="">Select One</option>-->
                    <!--            @foreach ($sizes as $size)-->
                    <!--                <option value="{{ $size }}">{{ $size }}</option>-->
                    <!--            @endforeach-->
                    <!--        </select>-->
                    <!--        @error('size')-->
                    <!--            <span class="invalid-feedback" role="alert">-->
                    <!--                <strong>{{ $message }}</strong>-->
                    <!--            </span>-->
                    <!--        @enderror-->
                    <!--    </div>-->
                    <!--</div>-->
                    <div class="col-12 col-sm-2 mb-1">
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
                    <div class="col-12 col-sm-2 mb-1">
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
                    <div class="col-12 col-sm-2 mb-1">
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
            <div class="card-footer d-flex justify-content-center">
                <button type="button" class="btn btn-danger me-1">Reset</button>
                <button type="submit" class="btn btn-primary">
                    <span>Submit</span>
                </button>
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
                from = $("#from_date")
                .datepicker({
                    defaultDate: "+1w",
                    changeMonth: true,
                    numberOfMonths: 2,
                    dateFormat: 'yy-mm-dd',
                })
                .on("change", function() {
                    to.datepicker("option", "minDate", getDate(this));
                }),
                to = $("#to_date").datepicker({
                    defaultDate: "+1w",
                    changeMonth: true,
                    numberOfMonths: 2,
                    dateFormat: 'yy-mm-dd',
                })
                .on("change", function() {
                    from.datepicker("option", "maxDate", getDate(this));
                });

            function getDate(element) {
                var date;
                try {
                    date = $.datepicker.parseDate(dateFormat, element.value);
                } catch (error) {
                    date = null;
                }

                return date;
            }
        });
    </script>
@endpush
