@extends('Home.app')
@section('title')
    My Profile | My Batchmates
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
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('manage_member_view') }}">Admin Dashboard</a>
                         @endif
                           
                    </div>
            </div>
        </div>
    </div>
          
          <div class="container">
              
    
    <div class="row row-xs mg-b-25">
    
        <div class="mg-b-0 mg-t-10 col-4 offset-4 col-md-2 offset-md-5 text-center">
            <img class="w-50 h-auto" src="{{asset('assets/img/page-img/br.png')}}" />
        </div>
        <h3 class="w-100 mg-b-0 mg-t-5 text-center">Batchmates</h3>
        <hr class="w-100" />
        @php
            $sl=1;
        @endphp
        @foreach($all_batchmates as $public_br)
        @if($public_br->status == 1 && $loginginfo->Batch == $public_br->Batch)
        <div class="col-md-8 offset-md-2 col-12">
            <div class="row card-item p-0 mg-b-10 d-flex align-items-center mg-l-0 mg-r-0">
                <div class="col-2 col-md-2 pd-5 d-flex justify-content-center align-items-center">
                    <div class="pd-10 border rounded-circle bg-white tx-14 d-flex wd-60 ht-60 font-weight-bold justify-content-center align-items-center"><p class="h1 mg-b-0">{{ $sl++ }}</h3></div>
                </div>
                <div class="col-3 col-md-3 p-0 card-item">
                    <img class="w-100" style="" src="{{asset('Uploads/'.$public_br->FilePath)}}" />
                </div>
                <div class="col-7 col-md-7">
                    <h5 class="mg-b-0">{{ $public_br->FullName }}</h5>
                    <p class="mg-b-0 w-100 mg-b-0 "><span>Batch: {{ $public_br->Batch }}</span><span class="mg-r-10 mg-l-10">|</span><span>Member Id:  {{ $public_br->UserId }}</span></p>
                     <p class="mg-b-0 w-100 mg-b-0"><span>Shift: {{ $public_br->shift }}</span></p>
                    <p class="mg-b-0 w-100 mg-b-0"><span>Phone: {{ $public_br->PhoneNumber }}</span></p>
                     <p class="mg-b-0 w-100 mg-b-0"><span>Blood Group: {{ $public_br->BloodGroup }}</span><span class="mg-r-10 mg-l-10">|</span><span>Profession:  {{ $public_br->Profession }}</span></p></p>
                    <p class="w-100 d-block mg-t-5 mg-b-2">
                    
                    <span class="badge badge-dark">Batchmates</span>
                  
                    </p> 
                </div>
            </div>
    
        </div>
    
    @endif
    @endforeach
        
@endsection