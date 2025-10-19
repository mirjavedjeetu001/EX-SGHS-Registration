@extends('Home.app')
@section('title')
    EX-SGHS {{ $event->title }}
@endsection
@section('content')
    @if (Session::has('success'))
        <div class="alert alert-info mt-3">{{ Session::get('success') }}</div>
    @endif
    <!--== Event Page Content Start ==-->
    <div class="card my-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Registration | {{ $event->title }}</h4>
            <div class="text-end">
                <a href="{{ route('events') }}" class="btn btn-icon btn btn-primary">
                    <i class="fas fa-list"></i>
                    <span>Events</span>
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('event.register', [$event->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-12 col-sm-5 mx-auto">
                        <div class="input-group">
                            <input type="text" class="form-control @error('mobile') is-invalid @enderror" id="mobile" name="mobile" value="{{ old('mobile') }}" placeholder="Registered Mobile Number" />
                            @error('mobile')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">Start</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            @if (session('student_id') && session('student_id') > 0)
                <div class="row">
                    <div class="col-12 col-sm-5 mx-auto mt-4">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th colspan="2" class="text-center">Member Info</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Member ID:</td>
                                        <td>{{ session('UserId') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Name:</td>
                                        <td>{{ session('FullName') }}</td>
                                    </tr>
                                    <tr>
                                        <td>PhoneNumber:</td>
                                        <td>{{ session('PhoneNumber') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Email:</td>
                                        <td>{{ session('Email') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Batch:</td>
                                        <td>{{ session('Batch') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Picture:</td>
                                        <td>
                                            @if (session('FilePath'))
                                                <img src="{{ asset('Uploads/' . session('FilePath')) }}" alt="" height="50">
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('event.payment', [$event->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mt-2">
                    <div class="col-12 col-sm-5 mx-auto bg-light px-3 py-4">
                        <div class="col-12 col-sm-12 mb-1">
                            <label class="form-label" for="registration_fee">Registration Fee <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input readonly type="number" min="0" class="form-control @error('registration_fee') is-invalid @enderror" id="registration_fee" name="registration_fee" value="{{ $event->registration_fee > 0 ? $event->registration_fee : old('registration_fee') }}" placeholder="Registration Fee" />
                                @error('registration_fee')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        @if ($event->is_view_on_size)
                            <div class="col-12 mb-1">
                                <label class="form-label" for="size">{{ $event->size_name ?? 'Size' }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select class="form-control @error('size') is-invalid @enderror" id="size" name="size">
                                        <option value="">Select Size</option>
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size }}" {{ old('size') == $size ? 'selected' : '' }}>{{ $size }}</option>
                                        @endforeach
                                    </select>
                                    @error('size')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif
                        <!--<div class="col-12 mb-1">
                            <label class="form-label" for="remark">Remark</label>
                            <div class="input-group">
                                <textarea class="form-control @error('remark') is-invalid @enderror" id="remark" name="remark">{{ old('remark') }}</textarea>
                                @error('remark')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>-->
                        
                        <div class="col-12 mb-1">
                                <label class="form-label" for="increment">Extra Person(If you want extra family members)<span class="text-danger"></span></label>
                                <div class="input-group">
                                     <div class="input-group quantity">
            <div class="input-group-prepend decrement-btn" style="cursor: pointer">
                <span class="input-group-text">-</span>
            </div>
            <input readonly type="text" class="qty-input form-control" id="increment" maxlength="2" max="10" value="0">
            <div class="input-group-append increment-btn" style="cursor: pointer">
                <span class="input-group-text">+</span>
            </div>
                                <!--    @error('remark')-->
                                <!--        <span class="invalid-feedback" role="alert">-->
                                <!--        <strong>{{ $message }}</strong>-->
                                <!--    </span>-->
                                <!--@enderror-->
                                </div>
                            </div>
                        
                        
                        @if (session('student_id'))
                            <input type="hidden" name="student_id" value="{{ session('student_id') }}">
                            <input type="hidden" name="remark" id="remarkid">
                            <div class="col-12 pt-2">
                                <!--<button type="button" class="btn btn-danger me-1">Reset</button>-->
                                <button type="submit" class="btn btn-primary">
                                    <span>Pay</span>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!--== Event Page Content End ==-->
@endsection

@push('header')
    <link rel="stylesheet" href="{{ asset('event/css/style.css') }}">
@endpush

@push('footer')
    <script src="{{ asset('event/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('event/js/custom.js') }}"></script>
    <script>
          $(document).ready(function () {

        $('.increment-btn').click(function (e) {
            e.preventDefault();
            var incre_value = $(this).parents('.quantity').find('.qty-input').val();
            var value = parseInt(incre_value, 10);
            value = isNaN(value) ? 0 : value;
            if(value<10){
                value++;
                $(this).parents('.quantity').find('.qty-input').val(value);
                var inputElement = document.getElementById("registration_fee");
                let fee=inputElement.value;
                let total = parseFloat(200) * value;
                

                 document.getElementById("registration_fee").value = total+200;
                 document.getElementById("remarkid").value = value;
                 
                 
                 
            }

        });

        $('.decrement-btn').click(function (e) {
            e.preventDefault();
            var decre_value = $(this).parents('.quantity').find('.qty-input').val();
            var value = parseInt(decre_value, 10);
            value = isNaN(value) ? 0 : value;
            if(value>0){
                value--;
                $(this).parents('.quantity').find('.qty-input').val(value);
                let total = parseFloat(200) * value;
                

                 document.getElementById("registration_fee").value = total+200;
                  document.getElementById("remarkid").value = value;
            }
        });

    });
        
    </script>
@endpush
