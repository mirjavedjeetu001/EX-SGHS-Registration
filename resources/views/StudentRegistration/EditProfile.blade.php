@extends('Home.app')
@section('title') Edit Profile @endsection
@section('content')
@include('StudentRegistration._member_nav')

<div class="max-w-3xl mx-auto px-4 py-8">
    @if ($errors->any())
    <div class="alert-error mb-4"><ul class="list-disc pl-5 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @if(session('success'))<div class="alert-success mb-4">{{ session('success') }}</div>@endif
    @if(session('fail'))<div class="alert-error mb-4">{{ session('fail') }}</div>@endif

    <div class="card">
        <div class="card-header">
            <h2 class="page-title">Edit Profile</h2>
            <p class="page-subtitle mt-1">Update your personal information</p>
        </div>
        <div class="card-body">
            <form enctype="multipart/form-data" action="{{ url('updateStudent') }}" method="post">
                {!! csrf_field() !!}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Full Name</label>
                        <input type="text" name="FullName" class="form-input" value="{{ $loggeduserinfo->FullName }}">
                    </div>
                    <div>
                        <label class="form-label">Mobile Number</label>
                        <input type="text" name="PhoneNumber" class="form-input bg-gray-100" value="{{ $loggeduserinfo->PhoneNumber }}" readonly>
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="Email" class="form-input" value="{{ $loggeduserinfo->Email }}">
                    </div>
                    <div>
                        <label class="form-label">Shift</label>
                        <select name="shift" class="form-select">
                            <option value="">Select Shift</option>
                            <option value="NotApplicable" <?php if($loggeduserinfo->shift=='NotApplicable') echo 'selected'; ?>>Not Applicable</option>
                            <option value="Morning" <?php if($loggeduserinfo->shift=='Morning') echo 'selected'; ?>>Morning</option>
                            <option value="Day" <?php if($loggeduserinfo->shift=='Day') echo 'selected'; ?>>Day</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Present Address</label>
                        <input type="text" name="PresentAddress" class="form-input" value="{{ $loggeduserinfo->PresentAddress }}">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Permanent Address</label>
                        <input type="text" name="ParmanentAddress" class="form-input" value="{{ $loggeduserinfo->ParmanentAddress }}">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Profession</label>
                        <select name="Profession" class="form-select">
                            <option class="bg-green-100" value="{{ $loggeduserinfo->Profession }}">{{ $loggeduserinfo->Profession }}</option>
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
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Profession Details</label>
                        <input type="text" name="ProfessionDetails" class="form-input" value="{{ $loggeduserinfo->ProfessionDetails }}">
                    </div>
                    <div>
                        <label class="form-label">Blood Group</label>
                        <select name="BloodGroup" class="form-select">
                            <option value="">Select Group</option>
                            <option value="A+" <?php if($loggeduserinfo->BloodGroup=='A+') echo 'selected'; ?>>A+</option>
                            <option value="A-" <?php if($loggeduserinfo->BloodGroup=='A-') echo 'selected'; ?>>A-</option>
                            <option value="B+" <?php if($loggeduserinfo->BloodGroup=='B+') echo 'selected'; ?>>B+</option>
                            <option value="B-" <?php if($loggeduserinfo->BloodGroup=='B-') echo 'selected'; ?>>B-</option>
                            <option value="O+" <?php if($loggeduserinfo->BloodGroup=='O+') echo 'selected'; ?>>O+</option>
                            <option value="O-" <?php if($loggeduserinfo->BloodGroup=='O-') echo 'selected'; ?>>O-</option>
                            <option value="AB+" <?php if($loggeduserinfo->BloodGroup=='AB+') echo 'selected'; ?>>AB+</option>
                            <option value="AB-" <?php if($loggeduserinfo->BloodGroup=='AB-') echo 'selected'; ?>>AB-</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="DoB" class="form-input" value="{{ $loggeduserinfo->DoB }}">
                    </div>
                    <div>
                        <label class="form-label">Batch</label>
                        <input type="text" name="Batch" class="form-input bg-gray-100" value="{{ $loggeduserinfo->Batch }}" readonly>
                    </div>
                    <div>
                        <label class="form-label">Password</label>
                        <input type="text" name="password" class="form-input" value="{{ $loggeduserinfo->password }}">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Profile Photo</label>
                        <input type="file" accept="image/*" name="FilePath" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="form-hint">Max 512 KB</p>
                    </div>
                </div>
                <input type="hidden" name="type" value="">
                <div class="mt-6 flex gap-3">
                    <button type="submit" class="btn-success">Update Profile</button>
                    <a href="{{ route('user_dashboard') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
