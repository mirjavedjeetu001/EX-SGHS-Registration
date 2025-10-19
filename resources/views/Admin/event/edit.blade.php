@extends('Admin.master')

@section('title')
    Edit Event
@endsection

@section('content')
    @if (Session::has('success'))
        <div class="alert alert-info">{{ Session::get('success') }}</div>
    @endif
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Edit Event</h4>
            <div class="text-end">
                <a href="{{ route('event.view') }}" class="btn btn-icon btn btn-primary">
                    <i class="fas fa-list"></i>
                    <span>Events</span>
                </a>
            </div>
        </div>
        <form action="{{ route('event.edit', [$event->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-5 mb-1">
                        <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ $event->title ?? old('title') }}" placeholder="Event title" />
                            @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-5 mb-1">
                        <label class="form-label" for="place">Event Place <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('place') is-invalid @enderror" id="place" name="place" value="{{ $event->place ?? old('place') }}" placeholder="Event place" />
                            @error('place')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-2 mb-1">
                        <label class="form-label" for="sequence">Sequence</label>
                        <div class="input-group">
                            <input type="number" min="0" class="form-control @error('sequence') is-invalid @enderror" id="sequence" name="sequence" value="{{ $event->sequence ?? old('sequence') }}" placeholder="Sequence" />
                            @error('sequence')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 mb-1">
                        <label class="form-label" for="from_date">From Date <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('from_date') is-invalid @enderror" id="from_date" name="from_date" value="{{ $event->from_date ? $event->from_date->format('Y-m-d') : old('from_date') }}" placeholder="From date" />
                            @error('from_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 mb-1">
                        <label class="form-label" for="to_date">To Date <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('to_date') is-invalid @enderror" id="to_date" name="to_date" value="{{ $event->to_date ? $event->to_date->format('Y-m-d') : old('to_date') }}" placeholder="To date" />
                            @error('to_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 mb-1">
                        <label class="form-label" for="image">Image</label>
                        <div class="input-group">
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" />
                            @error('image')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-3 mb-1">
                        <label class="form-label" for="registration_fee">Registration Fee</label>
                        <div class="input-group">
                            <input type="number" min="0" class="form-control @error('registration_fee') is-invalid @enderror" id="registration_fee" name="registration_fee" value="{{ $event->registration_fee ?? old('registration_fee') }}" placeholder="Registration Fee" />
                            @error('registration_fee')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-2 mb-1">
                        <label class="form-label" for="is_view_on_size">Is View On Size</label>
                        <div class="input-group">
                            <select class="form-control @error('is_view_on_size') is-invalid @enderror" id="is_view_on_size" name="is_view_on_size">
                                <option value="1" {{ $event->is_view_on_size == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $event->is_view_on_size == 0 ? 'selected' : '' }}>No</option>
                            </select>
                            @error('is_view_on_size')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-3 mb-1">
                        <label class="form-label" for="size_name">Size Name</label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('size_name') is-invalid @enderror" id="size_name" name="size_name" value="{{ $event->size_name ?? old('size_name') }}" placeholder="Size Name" />
                            @error('size_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-2 mb-1">
                        <label class="form-label" for="is_view_on_web">Is View On Web</label>
                        <div class="input-group">
                            <select class="form-control @error('is_view_on_web') is-invalid @enderror" id="is_view_on_web" name="is_view_on_web">
                                <option value="1" {{ $event->is_view_on_web == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $event->is_view_on_web == 0 ? 'selected' : '' }}>No</option>
                            </select>
                            @error('is_view_on_web')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-2 mb-1">
                        <label class="form-label" for="is_active">Is Active <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <select class="form-control @error('is_active') is-invalid @enderror" id="is_active" name="is_active">
                                <option value="1" {{ $event->is_active == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $event->is_active == 0 ? 'selected' : '' }}>No</option>
                            </select>
                            @error('is_active')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 mb-1">
                        <label class="form-label" for="description">Description <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description">{{ $event->description ?? old('description') }}</textarea>
                            @error('description')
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
                    <span>Update</span>
                </button>
            </div>
        </form>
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
