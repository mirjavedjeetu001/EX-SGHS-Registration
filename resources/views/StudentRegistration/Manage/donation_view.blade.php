@extends('Home.app')
@section('title')
    My Profile | Donation Report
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

        
        </h5><br/><br/><br/>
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
        
        <div class="pull-left">
            <label style="font-weight:bold">Total Donation :</label>
            <span style="font-weight:bold">{{ $total_donation }}</span>
        </div><br><br><br><br>

        
        <div class="container">
            
          <div style="overflow-x: auto">
          <table id="example" class="table table-bordered" style="">

        <thead>
            <tr>
                <th>No</th>
                <th>Batch</th>
                <th>Name</th>
                <th>Number</th>
                <th>Email</th>
                <th>Category</th>
                <th>Donation Amount</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @php
            $sl=1;
            @endphp
            @foreach($all_donation as $donations)
            <tr>
                <td>{{ $sl++ }}</td>
                <td>{{ $donations->batch }}</td>
                <td>{{ $donations->name }}</td>
                <td>{{ $donations->phone }}</td>
                <td>{{ $donations->email }}</td>
                <td>{{ $donations->category }}</td>
                <td>{{ $donations->donation_amount }}</td>
                <td>{{ $donations->remarks }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    </div>
  </div> 
        
        <script>
            function printDiv(divName) {
              var printContents = document.getElementById(divName).innerHTML;
              var originalContents = document.body.innerHTML;
  
              document.body.innerHTML = printContents;
  
              window.print();
  
              document.body.innerHTML = originalContents;
          }
          </script>
        
@endsection