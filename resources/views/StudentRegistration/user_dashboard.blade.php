@extends('Home.app')
@section('title')
    My Profile
@endsection
@section('content')

<?php  
$date = explode("-", $loggeduserinfo->DoB);
?>
<head>
    <style>
        body{
          
    
        }
       label{

       }
       .profile-data-value {
          
        }
        span{
            
        }
        h4{
       
        }
    </style>
    
</head>
<!--<div class="row row-xs mg-b-25">-->
          
            <div class="row row-xs mg-b-25">

                <div class="package-buttons w-100 pd-l-10 pd-r-10 pd-b-15 pd-t-15 bg-light border-bottom">
                    <div class="d-flex w-100 align-items-center">
            
                        <div class="container-fluid">
                           
                            <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('user_dashboard') }}">Profile</a>&nbsp;&nbsp;&nbsp;
                            <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('admin_list') }}">Admin List</a>&nbsp;&nbsp;&nbsp;
                            <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('br_list') }}">BR List</a>&nbsp;&nbsp;&nbsp;
                            <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('batchmates') }}">My Batchmates</a>&nbsp;&nbsp;&nbsp;
                            <a class="w-100 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('member_list') }}">All Members</a>&nbsp;&nbsp;&nbsp;
                            <a class="w-100 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('registration_copy') }}">Member Card</a>&nbsp;&nbsp;&nbsp;
                            @if($loggeduserinfo->br_status != NULL or 0)
                            <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('br_panel') }}">BR Dashboard</a>&nbsp;&nbsp;&nbsp;
                            @endif
                             @if($loggeduserinfo->br_status == 2)
                            <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('manage_member_view') }}">Admin Dashboard</a>&nbsp;&nbsp;&nbsp;
                            @endif
                            <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-white btn btn-success " href="{{ route('sghs_donation') }}">EX-SGHS CSR</a>
                          
                           
                        </div>
                    </div>
                </div>

       
    
    <div class="col-12 offers-list">
    <div class="container rounded bg-white mt-5 mb-5" id="Profile">
    
    <div class="row">
        <div class="col-md-3 border-right">
            <div class="d-flex flex-column align-items-center text-center p-3 py-5"><img class="rounded-circle mt-5" width="150px" src="{{asset('Uploads/'.$loggeduserinfo->FilePath)}}"><span class="font-weight-bold">{{ $loggeduserinfo->FullName }}</span><span class="text-black-50">{{ $loggeduserinfo->Email }}</span><span> </span><span class="text-black-50">Member ID : {{ $loggeduserinfo->UserId }}</span><span> </span>
            @if($loggeduserinfo->br_status ==1)
            <span class="text-black-50 font-weight-bold">Member Status : Batch Representative (BR)</span><span></span>
            @elseif($loggeduserinfo->br_status == 2)
            <span class="text-black-50 font-weight-bold">Member Status : Admin & Moderator</span><span></span>
            @else
            <span class="text-black-50 font-weight-bold">Member Status : Member</span><span></span>
            @endif
            
            </div>
            
        </div>
        <div class="col-md-5 border-right">
            <div class="p-3 py-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-right">Profile View</h4>
                </div>
                <hr>
                <div class="row mt-2">
                    <div class="col-md-6"><label class="labels">Batch : </label> <span>{{ $loggeduserinfo->Batch }}</span></div><br/>
                    <div class="col-md-12"><label class="labels">Name : </label> <span>{{ $loggeduserinfo->FullName }}</span></div>
                    <div class="col-md-12"><label class="labels">Mobile Number :&nbsp;</label><span>{{ $loggeduserinfo->PhoneNumber }}</span></div>
                </div>
                <div class="row mt-3">
                   
                    <div class="col-md-12"><label class="labels">Present Address : &nbsp;</label><span>{{ $loggeduserinfo->PresentAddress }}</span></div><br><br>  
                    <div class="col-md-12"><label class="labels">Permanent Address : &nbsp;</label><span>{{ $loggeduserinfo->ParmanentAddress }}</span></div><br><br>
                    <div class="col-md-12"><label class="labels">Profession : &nbsp;</label><span>{{ $loggeduserinfo->Profession }}</span></div><br><br>
                    <div class="col-md-12"><label class="labels">Profession Details : &nbsp;</label><span>{{ $loggeduserinfo->ProfessionDetails }}</span></div><br><br>
                    <div class="col-md-12"><label class="labels">Blood Group : &nbsp;</label><span>{{ $loggeduserinfo->BloodGroup }}</span></div><br><br>
                    <div class="col-md-12"><label class="labels">Date of Birth : &nbsp;</label><span>{{ $loggeduserinfo->DoB }}</span></div><br><br>
                    <div class="col-md-12"><label class="labels">Product : &nbsp;</label><span>{{ $loggeduserinfo->Product }}</span></div><br><br>
                    <!--<div class="col-md-12"><label class="labels">Size : &nbsp;</label><span>{{ $loggeduserinfo->Size }}</span></div><br><br>-->

                </div>
                <div class="mt-5 text-center"><button class="btn btn-primary profile-button" type="button" id="EditProfile">Edit Profile</button></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 py-5">
                <div class="d-flex justify-content-between align-items-center experience"><span></span><span class=" px-3 p-1 add-experience">&nbsp;&nbsp;</span></div><br>
                <!--<div class="col-md-12"><label class="labels">Batch : &nbsp;</label><span>{{ $loggeduserinfo->Batch }}</span></div> <br>-->
                <!--<div class="col-md-12"><label class="labels">Amount : &nbsp;</label><span>{{ $loggeduserinfo->Amount }}</span></div><br>-->
                <!--<div class="col-md-12"><label class="labels">Donation : &nbsp;</label><span>{{ $loggeduserinfo->AmountExt }}</span></div>-->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-right">Payment Details</h4>
                </div>
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th scope="col">Purpose</th>
                      <th scope="col">Date/Time</th>
                      <th scope="col">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Registration Fee</td>
                      <td>{{ date('d-m-Y', strtotime($loggeduserinfo->created_at)) }} </td>
                      <td>{{ $loggeduserinfo->Amount }}</td>
                    </tr>
                    <tr>
                      <td>Donation</td>
                      <td>{{ date('d-m-Y', strtotime($loggeduserinfo->created_at)) }}</td>
                      <td>{{ $loggeduserinfo->AmountExt }}</td>
                    </tr>
                    @foreach($donation_info as $donation)
                    @if($donation->phone == $loggeduserinfo->PhoneNumber)
                    <tr>
                        <td>{{ $donation->category }}</td>
                        <td>{{ date('d-m-Y', strtotime($donation->created_at)) }}</td>
                        <td>{{ $donation->donation_amount }}</td>
                    </tr>
                    @endif
                    @endforeach
                  </tbody>
                </table>
            </div>
        </div>
    </div>
</div>




<div class="container rounded bg-white mt-5 mb-5" id="EditForm">
<form class="needs-validation" id="my_form" enctype="multipart/form-data" action="updateStudent" method="post" novalidate>
                    {!! csrf_field() !!}
    <div class="row">
        <div class="col-md-3 border-right">
            <div class="d-flex flex-column align-items-center text-center p-3 py-5"><img class="rounded-circle mt-5" width="150px" src="{{asset('Uploads/'.$loggeduserinfo->FilePath)}}" id="FilePath_Span"><span class="font-weight-bold">{{ $loggeduserinfo->FullName }}</span><span class="text-black-50">{{ $loggeduserinfo->Email }}</span></span><span class="text-black-50">Member ID : {{ $loggeduserinfo->UserId }}</span></div>
            <div class="d-flex flex-column align-items-center text-center p-3 py-2 col-md-12"><input type="file" accept="image/*" id="src" name="FilePath"><br><span style="color: red;">*Not more than 512 kb</span>
            <img src="#" id="target" with="70" height="70">
            </div>
            <script>
                function showImage(src,target) {
                  var fr=new FileReader();
                  // when image is loaded, set the src of the image where you want to display it
                  fr.onload = function(e) { target.src = this.result; };
                  src.addEventListener("change",function() {
                    // fill fr with image data    
                    fr.readAsDataURL(src.files[0]);
                  });
                }
                
                var src = document.getElementById("src");
                var target = document.getElementById("target");
                showImage(src,target);
            </script>
        </div>
        <div class="col-md-5 border-right">
            <div class="p-3 py-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-right">Profile Settings</h4>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6"><label class="labels">Name</label><input type="text" class="form-control" placeholder="Name" value="{{ $loggeduserinfo->FullName }}" id="FullName" name="FullName"></div>
                    <div class="col-md-6"><label class="labels">Mobile Number</label><input readonly type="text" class="form-control" placeholder="enter phone number" value="{{ $loggeduserinfo->PhoneNumber }}" id="PhoneNumber" name="PhoneNumber"></div>
                </div>
                <div class="row mt-3">
                <div class="col-md-12"><label class="labels">Email</label><input type="email" class="form-control" placeholder="Enter email address" value="{{ $loggeduserinfo->Email }}" id="Email" name="Email"> <br></div>
                <div class="col-md-12"><label class="labels">Shift</label>
                <select name="shift" class="form-control suk-select-field" id="shift" tabindex="-1" aria-hidden="true" required>
                                    <option value="">Select Shift</option>
                                    <option value="NotApplicable" <?php if($loggeduserinfo->shift == "NotApplicable") echo 'selected = "selected"'; ?>>Not Applicable</option>
                                    <option value="Morning" <?php if($loggeduserinfo->shift == "Morning") echo 'selected = "selected"'; ?>>Morning</option>
                                    <option value="Day" <?php if($loggeduserinfo->shift == "Day") echo 'selected = "selected"'; ?>>Day</option>
                                    
                                </select><br></div>
                    <div class="col-md-12"><label class="labels">Present Address</label><input type="text" class="form-control" placeholder="enter address line 1" value="{{ $loggeduserinfo->PresentAddress }}" id="PresentAddress" name="PresentAddress"></div>
                    <div class="col-md-12"><label class="labels">Permanent Address</label><input type="text" class="form-control" placeholder="enter address line 2" value="{{ $loggeduserinfo->ParmanentAddress }}" id="ParmanentAddress" name="ParmanentAddress"></div>
                    <div class="col-md-12"><label class="labels">Profession</label>
                    <select type="text" name="Profession" id="Profession" class="form-control" required> 
                       
                            <option class= "bg-success text-white" value="{{$loggeduserinfo->Profession}}">{{$loggeduserinfo->Profession}}</option>
                            <option value="Accountant">Accountant</option>
                            <option value="Advocate">Advocate</option>
                            <option value="Advocate (High Court Division)">Advocate (High Court Division)</option>
                            <option value="Advocate (Appellate Division)">Advocate (Appellate Division)</option>
                            <option value="Advisor">Advisor</option>
                            <option value="Armed Forces (Navy)">Armed Forces (Navy)</option>
                            <option value="Armed Forces (Air Force)">Armed Forces (Air Force)</option>
                            <option value="Armed Forces (Army)">Armed Forces (Army)</option>
                            <option value="Assistant Professor">Assistant Professor</option>
                            <option value="Associate Professor">Associate Professor</option>
                            <option value="Architect">Architect</option>
                            <option value="Artist">Artist</option>
                            <option value="Author">Author</option>
                            <option value="Banker">Banker</option>
                            <option value="Barrister at Law">Barrister at Law</option>
                            <option value="BCS Cadre Administration">BCS Cadre Administration</option>
                            <option value="BGB">BGB</option>
                            <option value="Brand Adviser">Brand Adviser</option>
                            <option value="Business">Business</option>
                            <option value="Chartered Accountant">Chartered Accountant</option>
                            <option value="Dentist">Dentist</option>
                            <option value="Dependent">Dependent</option>
                            <option value="Doctor">Doctor</option>
                            <option value="Engineer">Engineer</option>
                            <option value="Executive/ officer international organization">Executive/ officer international organization</option>
                            <option value="Executive / Officer NGO">Executive / Officer NGO</option>
                            <option value="Farmer">Farmer</option>
                            <option value="Government Service">Government Service</option>
                            <option value="Journalist">Journalist</option>
                            <option value="Judge">Judge</option>
                            <option value="Justice (High Court Division)">Justice (High Court Division)</option>
                            <option value="Justice (Appellate Division)">Justice (Appellate Division)</option>
                            <option value="Lecturer">Lecturer</option>
                            <option value="Mariner">Mariner</option>
                            <option value="Merchandiser">Merchandiser</option>
                            <option value="Pharmacist">Pharmacist</option>
                            <option value="Police">Police</option>
                            <option value="Politician">Politician</option>
                            <option value="Private Service">Private Service</option>
                            <option value="Professor">Professor</option>
                            <option value="Researcher">Researcher</option>
                            <option value="Retired(Government Service)">Retired(Government Service)</option>
                            <option value="Retired(Private Service)">Retired(Private Service)</option>
                            <option value="Scientist">Scientist</option>
                            <option value="Self Employed">Self Employed</option>
                            <option value="Semi Government Service">Semi Government Service</option>
                            <option value="Senior Advocate">Senior Advocate</option>
                            <option value="Student">Student</option>
                            <option value="Teacher (BCS Cadre)">Teacher (BCS Cadre)</option>
                            <option value="Teacher (College)">Teacher (College)</option>
                            <option value="Teacher (Primary School)">Teacher (Primary School)</option>
                            <option value="Teacher (High School)">Teacher (High School)</option>
                            <option value="Teacher (Madrasa)">Teacher (Madrasa)</option>
                            <option value="Unemployed">Unemployed</option>
                            <option value="Veterinary doctor (Vet)">Veterinary doctor (Vet)</option>
                            <option value="IT">IT</option>
                            <option value="Freelancer">IT Freelancer</option>
                            <option value="Others">Others</option>
                            
                        </select>
                    
                    
                    
                    </div>
                    <div class="col-md-12"><label class="labels">Profession Details</label><input type="text" class="form-control" placeholder="enter address line 2" value="{{ $loggeduserinfo->ProfessionDetails }}" id="ProfessionDetails" name="ProfessionDetails"></div>
                    <div class="col-md-12"><label class="labels">Blood Group</label>
                    <select name="BloodGroup" id="BloodGroup" class="form-control" required>
                            <option value="">Select group</option>
                            <option value="A+"<?php if($loggeduserinfo->BloodGroup == "A+") echo 'selected = "selected"'; ?>>A+</option>
                            <option value="A-"<?php if($loggeduserinfo->BloodGroup == "A-") echo 'selected = "selected"'; ?>>A-</option>
                            <option value="B+"<?php if($loggeduserinfo->BloodGroup == "B+") echo 'selected = "selected"'; ?>>B+</option>
                            <option value="B-"<?php if($loggeduserinfo->BloodGroup == "B-") echo 'selected = "selected"'; ?>>B-</option>
                            <option value="O+"<?php if($loggeduserinfo->BloodGroup == "O+") echo 'selected = "selected"'; ?>>O+</option>
                            <option value="O-"<?php if($loggeduserinfo->BloodGroup == "O-") echo 'selected = "selected"'; ?>>O-</option>
                            <option value="AB+"<?php if($loggeduserinfo->BloodGroup == "AB+") echo 'selected = "selected"'; ?>>AB+</option>
                            <option value="AB-"<?php if($loggeduserinfo->BloodGroup == "AB-") echo 'selected = "selected"'; ?>>AB-</option>
                        </select><br>
                    </div>
                    <div class="col-md-12"><label class="labels">Date of Birth</label>
                       <input type="date" value="{{ $loggeduserinfo->DoB }}" class="form-control" name="DoB">     
                    </div>
                    
                    <!--<input type="text" class="form-control" placeholder="enter email id" value="{{ $loggeduserinfo->DoB }}" id="DoB" name="DoB" hidden></div>-->

                </div><br>
                
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 py-5">
                <!--<div class="d-flex justify-content-between align-items-center experience"><span>Edit Experience</span><span class="border px-3 p-1 add-experience"><i class="fa fa-plus"></i>&nbsp;Experience</span></div><br>-->
                <div class="col-md-12"><label class="labels">Batch</label><input readonly type="text" class="form-control" placeholder="experience" value="{{ $loggeduserinfo->Batch }}" id="Batch" name="Batch"></div> <br>
                <!--<div class="col-md-12"><label class="labels">Amount</label><input readonly type="text" class="form-control" placeholder="additional details" value="{{ $loggeduserinfo->Amount }}" id="Amount" name="Amount"></div><br>-->
                <!--<div class="col-md-12"><label class="labels">Donation</label><input readonly type="text" class="form-control" placeholder="additional details" value="{{ $loggeduserinfo->AmountExt }}" id="AmountExt" name="AmountExt"></div><br>-->
                <div class="col-md-12"><label class="labels">Password</label><input type="text" class="form-control" placeholder="additional details" value="{{ $loggeduserinfo->password }}" id="password" name="password"></div><br>
                <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input id="submit" type="submit" value="Update Profile" class="btn btn-success">
                <input type="button" value="Cancel" onClick="window.location.reload(true)"class="btn btn-danger">
            </div>
            
        </div>
        
    </div>
    <input type="text" name="type" id="type" value="" hidden>
    </form>
</div>
@stop

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<script>
    $(document).ready(function() {
        $("#EditForm").hide();


        EditProfile.onclick= evt => {
            $("#EditForm").show();
            $("#Profile").hide();
            

    }
   
});
 FilePath.onchange = evt => {
    const [file] = FilePath.files
    if (file) {
        FilePath_Span.src = URL.createObjectURL(file)
    }
    }


    FilePath.onchange = evt => {
    const [file] = FilePath.files
    if (file) {
        FilePath_Span.src = URL.createObjectURL(file)
    }
    }

    
    $("#basic_dob_day").change(function(){
        map_date();
    });
    $("#basic_dob_month").change(function(){
        map_date();
    });
    $("#basic_dob_year").change(function(){
        map_date();
    });

    function map_date(){
        var day =$('#basic_dob_day').val();
        var month = $('#basic_dob_month').val();
        var year = $('#basic_dob_year').val();
        
        var dd = year+'-'+month+'-'+day;
        
        console.log(dd);
         $('#DoB').val(dd);
     }
    
</script>