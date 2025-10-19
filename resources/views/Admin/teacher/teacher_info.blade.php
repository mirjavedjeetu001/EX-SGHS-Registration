@extends('Admin.master')

@section('title')
    Registration Report
@endsection

@section('content')
   <h5 class="card-title mb-0">
          <div class="col-lg-10 margin-tb">
                <div class="pull-left">
                    <h2>Teacher Information</h2>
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
            
          <div style="overflow-x: auto">
          <table id="example" class="display nowrap" style="">
        <thead>
            <tr>
                <th>No</th>
                <th>Photo</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Present Address</th>
                <th>Permanent Address</th>
                <th>Position</th>
                <th>Teaching years</th>
                <th>Status</th>
                <th>SGHS Status</th>
                <th>Batch</th>
                
    
                <th style="width: 100%;">Action</th>
            </tr>
        </thead>
        <tbody>
            @php
            $sl=1;
            @endphp
            @foreach($all_teachers as $registration_info)
            <tr>
                <td>{{ $sl++; }}</td>
                <td><img src="{{ asset('Uploads/teachers/'.$registration_info->picture ) }}" width="70" height="70"></td>
                <td>{{ $registration_info->Name }}</td>
                <td>{{ $registration_info->phone }}</td>                                 
                <td>{{ $registration_info->email }}</td>
                <td>{{ $registration_info->gender }}</td>
                <td>{{ $registration_info->present_address }}</td>
                <td>{{ $registration_info->permanent_address }}</td>
                <td>{{ $registration_info->position }}</td>
                <td>{{ $registration_info->teaching_years }}</td>
                <td>{{ $registration_info->status }}</td>
                <td>{{ $registration_info->sghs_status }}</td>
                <td>{{ $registration_info->batch }}</td>
    
                <td>
                    <a href="#" class="btn btn-info">Edit</a>
                    <a href="{{ url('/teacher/delete') }}/{{ $registration_info->Id }}" class="btn btn-danger" onclick="return confirm('Are you sure?')">Del</a>
                </td>
            
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
@endsection