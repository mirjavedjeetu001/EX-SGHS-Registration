@extends('Home.app')
@section('title')
    My Profile | Member List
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
                <!--<input type="button" onclick="printDiv('printableArea')" value="Export PDF" />-->
                
            </div>
        </div>

        
        </h5><br/><br/><br/>
        <div class="pull-left">
                    <label style="font-weight:bold">Total Members :</label>
                    <span style="font-weight:bold">{{ $total_registration }}</span>
                </div><br>
        <div class="container">
            <form action="">
            <div class="form-group">
                <input type="search" name="search" class="form-control" placeholder="Search by batch or blood group" value="{{ $search }}"><br>
                <button class="btn btn-primary">Search</button>
            </div>
        </form>
        <div class="container">
            <div id="printableArea">
          <div style="overflow-x: auto">
          <table id="example" class="table table-bordered" style="">

        <thead>
            <tr>
                <th>No</th>
                <th>Batch</th>
               <!-- <th>shift</th>-->
                <th>Name</th>
                <th>Number</th>
                <th>Profession</th>
                <th>B/G</th>
               <!-- <th>Email</th>
                <th>Date of birth</th>-->
                <th>Present Address</th>
               <!-- <th>Image</th>-->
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
                <!--<td>{{ $members->shift }}</td>-->
                <td>{{ $members->FullName }}</td>
                <td>{{ $members->PhoneNumber }}</td>
                <td>{{ $members->Profession }}</td>
                <td>{{ $members->BloodGroup }}</td>
                <!--<td>{{ $members->Email }}</td>-->
                <!--<td>{{ $members->DoB }}</td>-->
                <td>{{ $members->PresentAddress }}</td>
               <!-- <td><img src="{{ asset('Uploads/'.$members->FilePath) }}" width="40" height="40"></td>-->
            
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