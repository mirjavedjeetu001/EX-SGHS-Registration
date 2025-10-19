@extends('Admin.master')

@section('title')
    Donation Report
@endsection

@section('content')
        <h5 class="card-title mb-0">
          <div class="col-lg-10 margin-tb">
                <div class="pull-left">
                    <h2>Donation Report</h2>
                </div>
    
    
                <div class="pull-left">
                    <label style="font-weight:bold">Total Donation :</label>
                    <span style="font-weight:bold">{{ $total_donation }}</span>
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
                <th>Batch</th>
                <th>Name</th>
                <th>Number</th>
                <th>Email</th>
                <th>Category</th>
                <th>Donation Amount</th>
                <th>Remarks</th>
    
                <!--<th style="width: 100%;">Action</th>-->
            </tr>
        </thead>
        <tbody>
            @php
                $sl =1;
            @endphp
            @foreach($all_donation as $donations)
            <tr>
                <td>{{ $sl++; }}</td>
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
@endsection