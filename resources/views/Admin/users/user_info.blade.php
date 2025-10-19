@extends('Admin.master')

@section('title')
    Users
@endsection

@section('content')
        <h5 class="card-title mb-0">
          <div class="col-lg-10 margin-tb">
                <div class="pull-left">
                    <h2>User Information</h2>
                </div>
            </div>
      </h5><br/><br/>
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
      <a href="{{ route('add_newUser_form') }}" class="btn btn-primary"><i class="mdi mdi-account-plus"></i> Add New User</a><br><br>
        <div style="overflow-x: auto">
            <table id="example" class="display nowrap" style="">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>User Role</th>
                        <th style="">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $sl = 1;
                    @endphp
                    @foreach($all_user_info as $users)
                    <tr>
                        <td>{{ $sl++; }}</td>
                        <td>{{ $users->name }}</td>
                        <td>{{ $users->email }}</td>
                        @if($users->role_id == 1)
                        <td>Admin</td>
                        @elseif($users->role_id == 2)
                        <td>Moderator</td>
                        @else
                        <td>BR</td>
                        @endif
                        <td>
                            <a href="{{ url('/user/edit')  }}/{{ $users->id }}" class="btn btn-primary">Edit</a>
                            <a href="{{ url('/user/delete') }}/{{ $users->id }}" class="btn btn-danger" onclick="return confirm('Are you sure?')">Del</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
@endsection