@extends('Home.app')
@section('title')
    My Profile | Manage Member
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
        <div class="pull-right">
            <a href="{{ route('amdin_donation_report') }}" class="btn btn-info">Donation report view</a>
        </div><br><br>
        <div class="pull-left">
            <label style="font-weight:bold">Total Collection of Reunion 2023 :</label>
            <span style="font-weight:bold">{{ $totalAmount }}</span>
        </div>

        <div class="pull-left">
            <label style="font-weight:bold">Total Donation :</label>
            <span style="font-weight:bold">{{ $totalDonation }}</span>
        </div>

        <div class="pull-left">
            <label style="font-weight:bold">Total :</label>
            <span style="font-weight:bold">{{ $total }}</span>
        </div><br>
        <div class="pull-left">
            <label style="font-weight:bold">Total Members :</label>
            <span style="font-weight:bold">{{ $total_registration }}</span>
        </div>
        <div class="pull-left">
            <label style="font-weight:bold">Total BR :</label>
            <span style="font-weight:bold">{{ $total_br }}</span>
        </div>
        <div class="pull-left">
            <label style="font-weight:bold">Total Admin :</label>
            <span style="font-weight:bold">{{ $total_admin }}</span>
        </div>
        <br>
        <div class="container">
            <form action="">
            <div class="form-group">
                <input type="search" name="search" class="form-control" placeholder="Search by Batch,Name,Phone Number or blood group" value="{{ $search }}"><br>
                <button class="btn btn-primary">Search</button>
            </div>
        </form>
          <div style="overflow-x: auto">
          <table id="example" class="table table-bordered" style="">

        <thead>
            <tr>
                <th>No</th>
                <th>Batch</th>
                <th>shift</th>
                <th>Name</th>
                <th>Number</th>
                <th>B/G</th>
                <th>Member Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php
            $sl=1;
            @endphp
            @foreach($all_member as $members)
            @if($members->status == 1)
            <tr>
                <td>{{ $sl++ }}</td>
                <td>{{ $members->Batch }}</td>
                <td>{{ $members->shift }}</td>
                <td>{{ $members->FullName }}</td>
                <td>{{ $members->PhoneNumber }}</td>
                <td>{{ $members->BloodGroup }}</td>
                @if($members->br_status == 1)
                    <td>BR</td>
                @elseif($members->br_status == 2)
                    <td>Admin</td>
                @else
                    <td>Member</td>
                @endif
                <td>
                    @if($members->br_status == 1)
                    <a href="{{ url('/member/edit') }}/{{ $members->id }}" class="btn btn-info">Edit BR</a>
                    @elseif($members->br_status == 2)
                    <a href="{{ url('/member/edit') }}/{{ $members->id }}" class="btn btn-info">Edit Admin</a>
                    @else
                    <a href="{{ url('/member/edit') }}/{{ $members->id }}" class="btn btn-info">Make Admin/BR</a>
                    @endif
                    <a href="{{ url('/student-info/edit') }}/{{ $members->id }}" class="btn btn-primary">Edit Info</a>
                </td>
            
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
    </div>
    </div>
  </div> 
        
        <!--<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>-->
        <!--<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>-->
        <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>-->
        <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>-->
        <!--<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>-->
        <!--<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>-->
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