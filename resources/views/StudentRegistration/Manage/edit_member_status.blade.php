@extends('Home.app')
@section('title')
    My Profile | Edit Status
@endsection

@section('content')
<div class="container">
    <div class="row row-xs mg-b-25">
        <div class="package-buttons w-100 pd-l-5 pd-r-10 pd-b-15 pd-t-15 bg-light border-bottom">
                <div class="d-flex w-100 align-items-center">
                     <div class="container-fluid">
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('user_dashboard') }}">Profile</a>&nbsp;&nbsp;&nbsp;
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('admin_list') }}">Admin List</a>&nbsp;&nbsp;&nbsp;
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('br_list') }}">BR List</a>&nbsp;&nbsp;&nbsp;
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('batchmates') }}">My Batchmates</a>&nbsp;&nbsp;&nbsp;
                        <a class="w-100 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('member_list') }}">All Members</a>&nbsp;&nbsp;&nbsp;
                        <a class="w-100 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('registration_copy') }}">Member Card</a>&nbsp;&nbsp;&nbsp;
                        @if($loginginfo->br_status != NULL or 0)
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('br_panel') }}">BR Dashboard</a>&nbsp;&nbsp;&nbsp;
                        @endif
                         @if($loginginfo->br_status == 2)
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('manage_member_view') }}">Admin Dashboard</a>
                         @endif
                           
                    </div>
                </div>
            </div>
        </div>

        
        </h5><br/>
        <a href="{{ route('manage_member_view') }}" class="btn btn-primary">Back</a><br><br><br><br>
        <form action="{{ route('member_status_update') }}" method="POST">
            @csrf
            <div class="row mb-3">
            <!--<label for="inputEmail3" class="col-sm-2 col-form-label">Email</label> -->
            <div class="col-sm-10">
                <input type="text" name="id" value="{{ $single_member_staus->id }}" hidden>
                <input type="text" name="phone" value="{{ $single_member_staus->PhoneNumber }}" hidden>
                <input type="text" name="name" value="{{ $single_member_staus->FullName }}" hidden>
                <input type="text" name="batch" value="{{ $single_member_staus->Batch }}" hidden>
                <input type="text" name="br_status" value="{{ $single_member_staus->br_status }}" hidden>
                <select name="br_status" id="" class="form-control" id="inputEmail3">
                    @if($single_member_staus->br_status == 1)
                    <option value="1" class="bg-success text-white">BR</option>
                    @elseif($single_member_staus->br_status == 2)
                    <option value="2" class="bg-success text-white">Admin & Moderator</option>
                    @else
                    <option value="0" class="bg-success text-white">Member</option>
                    @endif
                    
                    <option value="1">BR</option>
                    <option value="2">Admin & Moderator</option>
                    <option value="0">Member</option>
                </select>
            </div>
            </div>
            <br/>
            <button type="submit" class="btn btn-primary ">Submit</button>
        </form>
@endsection