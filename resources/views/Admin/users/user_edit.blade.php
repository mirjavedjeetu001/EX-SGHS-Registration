@extends('Admin.master')

@section('title')
    Edit User
@endsection

@section('content')
<a href="{{ route('user_info') }}" class="btn btn-primary"><i class="mdi mdi-arrow-left-bold-circle"></i> Back</a><br><br>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if(session('success'))
<div class="alert alert-success">
    {{session('success')}}
</div>
@endif
@if(session('fail'))
<div class="alert alert-danger">
    {{session('fail')}}
</div>
@endif
<div class="row">
    <div class="col-md-12">
      <div class="card">
        <form class="form-horizontal" action="{{ route('user_update') }}" method="POST">
            @csrf
          <div class="card-body">
            <h4 class="card-title">Edit User</h4>
            <div class="form-group row">
              <label
                for="fname"
                class="col-sm-3 text-end control-label col-form-label"
                >Name</label
              >
              <div class="col-sm-9">
                <input type="text" class="form-control" name="name" value="{{ $single_user->name }}" id="fname"/>
                <input type="text" class="form-control" name="id" value="{{ $single_user->id }}" id="fname" hidden />
              </div>
            </div>
            <div class="form-group row">
              <label
                for="lname"
                class="col-sm-3 text-end control-label col-form-label"
                >Email</label
              >
              <div class="col-sm-9">
                <input type="email" class="form-control" name="email" id="fname" value="{{ $single_user->email }}"/>
              </div>
            </div>
            <div class="form-group row">
                <label
                  for="lname"
                  class="col-sm-3 text-end control-label col-form-label"
                  >User Type</label
                >
                <div class="col-sm-9">
                  <select name="role_id" id="role_id" class="form-control">
                      @if ($single_user->role_id == 1)
                      <option class="bg-success text-white" value="1"> Admin</option>
                      @elseif($single_user->role_id == 2)
                      <option class="bg-success text-white" value="2"> Moderator</option>
                      @else
                      <option class="bg-success text-white" value="3"> BR</option>
                      @endif
                      <option value="">Select</option>
                    <option value="1">Admin</option>
                    <option value="2">Moderator</option>
                    <option value="3">BR</option>
                  </select>
                </div>
              </div>
            <div class="form-group row">
              <label
                for="lname"
                class="col-sm-3 text-end control-label col-form-label"
                >Password</label
              >
              <div class="col-sm-9">
                <input type="password" class="form-control" name="password" value="{{ $single_user->password }}" id="password"/>
              </div>
            </div>
          </div>
          <div class="border-top">
            <div class="card-body">
              <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
          </div>
        </form>
      </div>
    </div>
</div>

@endsection