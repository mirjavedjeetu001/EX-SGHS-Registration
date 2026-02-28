@extends('Admin.master')
@section('title')Create Event@endsection

@section('content')
@if (Session::has('success'))
<div class="alert-success mb-4">{{ Session::get('success') }}</div>
@endif

<div class="page-header flex items-center justify-between">
    <h1 class="page-title">Create Event</h1>
    <a href="{{ route('event.view') }}" class="btn-secondary">
        &#8592; All Events
    </a>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h2 class="text-lg font-semibold text-gray-800">Event Details</h2>
    </div>
    <form action="{{ route('event.create') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                <div class="lg:col-span-2">
                    <label class="form-label" for="title">Title <span class="text-red-500">*</span></label>
                    <input type="text" class="form-input @error('title') border-red-500 @enderror"
                        id="title" name="title" value="{{ old('title') }}" placeholder="Event title">
                    @error('title')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="sequence">Sequence</label>
                    <input type="number" min="0" class="form-input @error('sequence') border-red-500 @enderror"
                        id="sequence" name="sequence" value="{{ old('sequence') }}" placeholder="Sequence">
                    @error('sequence')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="place">Event Place <span class="text-red-500">*</span></label>
                    <input type="text" class="form-input @error('place') border-red-500 @enderror"
                        id="place" name="place" value="{{ old('place') }}" placeholder="Event place">
                    @error('place')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="from_date">From Date <span class="text-red-500">*</span></label>
                    <input type="text" class="form-input @error('from_date') border-red-500 @enderror"
                        id="from_date" name="from_date" value="{{ old('from_date') }}" placeholder="YYYY-MM-DD">
                    @error('from_date')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="to_date">To Date <span class="text-red-500">*</span></label>
                    <input type="text" class="form-input @error('to_date') border-red-500 @enderror"
                        id="to_date" name="to_date" value="{{ old('to_date') }}" placeholder="YYYY-MM-DD">
                    @error('to_date')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="registration_fee">Registration Fee</label>
                    <input type="number" min="0" class="form-input @error('registration_fee') border-red-500 @enderror"
                        id="registration_fee" name="registration_fee" value="{{ old('registration_fee') }}" placeholder="Fee amount">
                    @error('registration_fee')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="image">Event Image</label>
                    <input type="file" class="form-input @error('image') border-red-500 @enderror"
                        id="image" name="image">
                    @error('image')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="size_name">Size Name</label>
                    <input type="text" class="form-input @error('size_name') border-red-500 @enderror"
                        id="size_name" name="size_name" value="{{ old('size_name') }}" placeholder="e.g. T-Shirt Size">
                    @error('size_name')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="is_view_on_size">Show Size on Form</label>
                    <select class="form-select @error('is_view_on_size') border-red-500 @enderror"
                        id="is_view_on_size" name="is_view_on_size">
                        <option value="1" {{ old('is_view_on_size') == 1 ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ old('is_view_on_size') == 0 ? 'selected' : '' }}>No</option>
                    </select>
                    @error('is_view_on_size')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="is_view_on_web">Show on Website</label>
                    <select class="form-select @error('is_view_on_web') border-red-500 @enderror"
                        id="is_view_on_web" name="is_view_on_web">
                        <option value="1" {{ old('is_view_on_web') == 1 ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ old('is_view_on_web') == 0 ? 'selected' : '' }}>No</option>
                    </select>
                    @error('is_view_on_web')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="is_active">Is Active <span class="text-red-500">*</span></label>
                    <select class="form-select @error('is_active') border-red-500 @enderror"
                        id="is_active" name="is_active">
                        <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>No</option>
                    </select>
                    @error('is_active')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="form-label" for="description">Description <span class="text-red-500">*</span></label>
                    <textarea class="form-textarea @error('description') border-red-500 @enderror"
                        id="description" name="description" rows="6">{{ old('description') }}</textarea>
                    @error('description')<p class="form-error">{{ $message }}</p>@enderror
                </div>

            </div>
        </div>
        <div class="border-t border-gray-200 px-6 py-4 flex gap-3">
            <button type="submit" class="btn-primary">Create Event</button>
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
