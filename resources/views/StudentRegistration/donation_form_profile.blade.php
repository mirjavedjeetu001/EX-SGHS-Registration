@extends('Home.app')
@section('title')
    My Profile | Donation
@endsection
@section('content')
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
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('manage_member_view') }}">Admin Dashboard</a>&nbsp;&nbsp;&nbsp;
                        @endif
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-white btn btn-success " href="{{ route('sghs_donation') }}">SGHS Donation</a>
                           
                    </div>
            </div>
        </div>
</div>
        <br/><br/>
            <div style="margin-top: 1%;">
    
            <div class="col d-flex justify-content-center">
            
            
                <div class="card col-md-5">
                    <div class="card-header text-center"><h3>Donation & Sponsorship Form</h3></div>
                    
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
                   
                        <div class="card-body" style="background-color:aliceblue;">
                            
                            <form class="needs-validation" id="my_form" enctype="multipart/form-data" action="{{ route('donation_submit') }}" method="post" novalidate>
                                @csrf
                               
                                <div id="MainForm">
                                    <!--<label>Batch</label></br>-->
                                    <input type="text" name="Batch" id="Batch" class="form-control" value="{{ $loginginfo->Batch }}" required hidden>
                                    <input type="text" name="FullName" id="FullName" class="form-control" value="{{ $loginginfo->FullName }}" required hidden>
                                    <input type="number" name="PhoneNumber" id="PhoneNumber" class="form-control" value="{{ $loginginfo->PhoneNumber }}" required hidden>
                                    <input type="email" name="Email" id="Email" class="form-control" value="{{ $loginginfo->Email }}" required hidden>
                                    <label>Category</label></br>
                                    <select type="text" name="Category" id="Category" class="form-control" required> 
                                    <option value="">Select Category</option>
                                        <option value="EX-SGHS Charity">EX-SGHS Charity</option>
                                        <option value="Diamond Jubilee Program">Diamond Jubilee Program</option>
                                        <option value="Others">Others</option>
                                    </select></br>
                                    
                                    <label>Amount</label></br>
                                    <input type="text" name="Amount" id="Amount" class="form-control" required>
                                    </br>
                                     <label>Remarks</label></br>
                                    <input type="text" name="remarks" id="remarks" value="{{ old('Remarks') }}" class="form-control" placeholder="If you have any"></br>
            
                        
                                    <input type="checkbox" class="" name="" id="">&nbsp;&nbsp; <a href ="https://ex-students-sghs.org/terms-and-condition">I accept all Terms & Conditions, <a href="https://ex-students-sghs.org/refund_and_return_policy">Refund Policies</a>, <a href="https://ex-students-sghs.org/privacy_policy">Privacy Policies</a> 
            </a></br>
            
                                </div>
                                
                                <br>
                                 <br>
                                <input id="submit" type="submit" value="Proced to payment" class="btn btn-success"></br>
                            </form>
                        
                        </div>
                </div>
            </div>
</div>
        
        
@endsection