@extends('Admin.master')
@section('title')Edit Event@endsection

@section('content')
@if (Session::has('success'))
<div class="alert-success mb-4">{{ Session::get('success') }}</div>
@endif

<div class="page-header flex items-center justify-between">
    <h1 class="page-title">Edit Event</h1>
    <a href="{{ route('event.view') }}" class="btn-secondary">&#8592; All Events</a>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h2 class="text-lg font-semibold text-gray-800">{{ $event->title }}</h2>
    </div>
    <form action="{{ route('event.edit', [$event->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                <div class="lg:col-span-2">
                    <label class="form-label">Title <span class="text-red-500">*</span></label>
                    <input type="text" class="form-input @error('title') border-red-500 @enderror"
                        name="title" value="{{ $event->title ?? old('title') }}" placeholder="Event title">
                    @error('title')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Sequence</label>
                    <input type="number" min="0" class="form-input"
                        name="sequence" value="{{ $event->sequence ?? old('sequence') }}" placeholder="Sequence">
                </div>

                <div>
                    <label class="form-label">Event Place <span class="text-red-500">*</span></label>
                    <input type="text" class="form-input @error('place') border-red-500 @enderror"
                        name="place" value="{{ $event->place ?? old('place') }}" placeholder="Event place">
                    @error('place')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">From Date <span class="text-red-500">*</span></label>
                    <input type="text" class="form-input" id="from_date" name="from_date"
                        value="{{ $event->from_date ? $event->from_date->format('Y-m-d') : old('from_date') }}" placeholder="YYYY-MM-DD">
                    @error('from_date')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">To Date <span class="text-red-500">*</span></label>
                    <input type="text" class="form-input" id="to_date" name="to_date"
                        value="{{ $event->to_date ? $event->to_date->format('Y-m-d') : old('to_date') }}" placeholder="YYYY-MM-DD">
                    @error('to_date')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Registration Fee</label>
                    <input type="number" min="0" class="form-input"
                        name="registration_fee" value="{{ $event->registration_fee ?? old('registration_fee') }}" placeholder="Fee amount">
                </div>

                <div>
                    <label class="form-label">Event Image</label>
                    <input type="file" class="form-input" name="image">
                    @if($event->image)
                    <p class="form-hint mt-1">Current: {{ $event->image }}</p>
                    @endif
                </div>

                <div>
                    <label class="form-label">Size Name</label>
                    <input type="text" class="form-input" name="size_name"
                        value="{{ $event->size_name ?? old('size_name') }}" placeholder="e.g. T-Shirt Size">
                </div>

                <div>
                    <label class="form-label">Show Size on Form</label>
                    <select class="form-select" name="is_view_on_size">
                        <option value="1" {{ $event->is_view_on_size == 1 ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ $event->is_view_on_size == 0 ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Show on Website</label>
                    <select class="form-select" name="is_view_on_web">
                        <option value="1" {{ $event->is_view_on_web == 1 ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ $event->is_view_on_web == 0 ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Is Active <span class="text-red-500">*</span></label>
                    <select class="form-select" name="is_active">
                        <option value="1" {{ $event->is_active == 1 ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ $event->is_active == 0 ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="form-label">Description <span class="text-red-500">*</span></label>
                    <textarea class="form-textarea @error('description') border-red-500 @enderror"
                        id="description" name="description" rows="6">{{ $event->description ?? old('description') }}</textarea>
                    @error('description')<p class="form-error">{{ $message }}</p>@enderror
                </div>

            </div>
        </div>
        <div class="border-t border-gray-200 px-6 py-4 flex gap-3">
            <button type="submit" class="btn-primary">Update Event</button>
            <button type="reset" class="btn-danger">Reset</button>
        </div>
    </form>
</div>
@endsection

@push('header')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@endpush

@push('footer')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $("#from_date, #to_date").datepicker({ dateFormat: 'yy-mm-dd', changeMonth: true, changeYear: true });
        $('#description').summernote({ placeholder: 'Description', tabsize: 2, height: 230, width: "100%" });
    });
</script>
@endpush
