@extends('Home.app')
@section('title')
    Edit Member Info
@endsection
@section('content')
      
   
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
                       <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('manage_member_view') }}">Admin Dashboard</a>
                         @endif
                           
                    </div>
                    </div>
                </div>
    </div>
    <a class="btn btn-primary" href="{{ route('user_dashboard') }}">Back</a>

<div style="margin-top: 1%;">
<div class="col d-flex justify-content-center">
    <div class="card col-md-5">
        <div class="card-header text-center"><h3>Edit Member Info</h3></div>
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
                
                <form class="needs-validation" id="my_form" enctype="multipart/form-data" action="{{ route('student_info_update_by_br') }}" method="post" novalidate>
                    @csrf
                    <div id="MainForm">
                        <label>Batch</label></br>
                        <input type="text" value="{{$single_student_info->Batch}}" class="form-control" readonly><br>
                        <input type="text" name="id" value="{{ $single_student_info->id }}" hidden>
                        <label>Shift</label></br>
                        <select name="shift" class="form-control suk-select-field" id="shift" tabindex="-1" aria-hidden="true" required>
                                    <option class="bg-primary text-white" value="{{$single_student_info->shift}}">{{$single_student_info->shift}}</option>
                                    <option value="">Select Shift</option>
                                    <option value="NotApplicable">Not Applicable</option>
                                    <option value="Morning">Morning</option>
                                    <option value="Day">Day</option>
                                    
                                </select><br>
                        <label>Full Name</label></br>
                        <input type="text" name="FullName" id="FullName" class="form-control" value="{{ $single_student_info->FullName }}" required></br>
                        <label>Phone No</label>
                        <input type="number" name="PhoneNumber" id="PhoneNumber" class="form-control" value="{{ $single_student_info->PhoneNumber }}" required readonly></br>
                        <label>Email</label></br>
                        <input type="email" name="Email" id="Email" class="form-control" value="{{ $single_student_info->Email }}" required></br>
                        <label>Date of Birth</label></br>
                        <input type="date" name="DoB" id="DoB" class="form-control" value="{{ $single_student_info->DoB }}" required></br>
                        <label>Profession</label></br>
                        <select type="text" name="Profession" id="Profession" class="form-control" required>
                            <option value="{{ $single_student_info->Profession }}" class="bg-success text-white">{{ $single_student_info->Profession }}</option> 
                            <option value="">Select Profession</option>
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
                        </select></br>
                        <label>Profession Details</label></br>
                        <input type="text" name="ProfessionDetails" id="ProfessionDetails" class="form-control" value="{{ $single_student_info->ProfessionDetails }}" required></br>
                        <label>Blood Group</label></br>
                        <select name="BloodGroup" id="BloodGroup" class="form-control" required>
                            <option class="bg-primary text-white" value="{{ $single_student_info->BloodGroup }}">{{ $single_student_info->BloodGroup }}</option>
                            <option value="">Select group</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                        </select><br>
                        <!-- <input type="text" name="BloodGroup" id="BloodGroup" class="form-control" required></br> -->
                        
                        {{-- <input type="text" name="DoB" id="DoB" class="form-control" hidden></br> --}}
                        <label>Present Address</label></br>
                        <textarea name="PresentAddress" id="PresentAddress" class="form-control" required>{{ $single_student_info->PresentAddress }}</textarea></br>
                        <label>Permanent Address</label></br>
                        <textarea name="ParmanentAddress" id="ParmanentAddress" class="form-control" required>{{ $single_student_info->ParmanentAddress }}</textarea><br>
                        
                         
                       <!-- <label>Size</label></br>
                        <select name="Size" class="form-control suk-select-field" id="Size" tabindex="-1" aria-hidden="true" required>
                                    <option class="bg-primary text-white" value="{{ $single_student_info->Size }}">{{ $single_student_info->Size }}</option>
                                    <option value="">Select Size</option>
                                    <option value="S">S (Small)</option>
                                    <option value="M">M (Medium)</option>
                                    <option value="L">L (Large)</option>
                                    <option value="XL">XL</option>
                                    <option value="XXL">XXL</option>
                                    <option value="XXXL">XXXL</option>
                                     <option value="XXXXL">XXXXL</option>
                                </select><br>-->
                                
                        <!-- <input type="text" name="Size" id="Size" class="form-control" required></br> -->
                        {{-- <label>Amount</label></br>
                        <input type="text" name="Amount" id="Amount" class="form-control" required readonly>
                        </br> --}}

                        {{-- <label>Amount for Donation</label></br>
                        <input type="text" name="AmountExt" id="AmountExt" class="form-control"><span style="color: red;">*This is non mandatory field</span><br><br> --}}
                        
                        <label>Photo</label></br>
                        <input type="file" accept="image/*" id="src" name="FilePath"><br><span style="color: red;">*Not more than 512 kb</span><br><br>
                        {{-- <img src="{{ asset('Uploads/'.$single_student_info->FilePath) }}" width="70" width="70" alt=""> --}}
                        
                        <img id="target" src="{{ asset('Uploads/'.$single_student_info->FilePath) }}" width="70" height="70" /> <br><br>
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
                    </div></br>
                    
                    <input id="submit" type="submit" value="Save Changes" class="btn btn-success"></br>
                </form>
            
            </div>
    </div>
</div>
</div>

@stop