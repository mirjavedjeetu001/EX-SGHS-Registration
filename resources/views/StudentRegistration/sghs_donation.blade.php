@extends('Home.app')
@section('title')
    ডোনেশন
@endsection
@section('content')
<style>
        /*body{*/
        /*    background-color: #87E7B6!important;*/
    
        /*}*/
       
    </style>
    
    <head>
      
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    </head>
<div style="margin-top: 1%;">
    
<div class="col d-flex justify-content-center">


    <div class="card col-md-5">
        <div class="card-header text-center"><h3>ডোনেশন</h3></div>
        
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
                        <label>SSC Batch/Others</label></br>
                        <select  class="form-control js-example-basic-multiple" id="Batch" name="Batch" value="{{ old('Batch') }}" required>
                            <option value="">Select Batch</option>
                            <?php 
                            
                            for($i = 1964 ; $i <= date('Y'); $i++){
                                echo "<option>$i</option>";
                            }
                            ?>
                            <option value="Other">Other</option>
                        </select><br>
                        <label>Full Name</label></br>
                        <input type="text" name="FullName" id="FullName" class="form-control" value="{{ old('FullName') }}" required></br>
                        <label>Phone No</label>
                        <input type="number" name="PhoneNumber" id="PhoneNumber" class="form-control" value="{{ old('PhoneNumber') }}" required></br>
                        <label>Email</label></br>
                        <input type="email" name="Email" id="Email" class="form-control" value="{{ old('Email') }}" required placeholder="If you haven't email please write sghs@com"></br>
                        <label>Category</label></br>
                        <select type="text" name="Category" id="Category" class="form-control" required> 
                        <option value="">Select Category</option>
                        <option value="ইফতার মাহফিল ডোনেশন"  >ইফতার মাহফিল ডোনেশন</option>
                            <!--<option value="জরুরী বন্যা তহবিল">জরুরী বন্যা তহবিল</option>-->
                            <!--<option value="Diamond Jubilee Program">Diamond Jubilee Program</option>-->
                            <!--<option value="Others">Others</option>-->
                    
                        
                        </select></br>
                        
                        <label>Amount</label></br>
                        <input type="text" name="Amount" id="Amount" class="form-control"placeholder="Write your Amount" required>
                        </br>
                         <label>Remarks</label></br>
                        <input type="text" name="remarks" id="remarks" value="{{ old('Remarks') }}" class="form-control" placeholder="If you have any"></br>

            
                        <input type="checkbox" class="" name="" id="">&nbsp;&nbsp; <a href ="https://ex-students-sghs.org/terms-and-condition">I accept all Terms & Conditions, <a href="https://ex-students-sghs.org/refund_and_return_policy">Refund Policies</a>, <a href="https://ex-students-sghs.org/privacy_policy">Privacy Policies</a> 
</a></br>

                      
                    </div>
                    
                   <!-- <input type="button" value="Click for Next" class="btn btn-primary" id="next" >
                    <input type="button" value="Back" class="btn btn-primary" id="back" >-->
                    <br>
                     <br>
                    <input id="submit" type="submit" value="Proced to payment" class="btn btn-success"></br>
                </form>
            
            </div>
    </div>
</div>
</div>


@endsection