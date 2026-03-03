@extends('Admin.master')
@section('title')Edit Registered Student@endsection

@section('content')
<div class="page-header flex items-center justify-between">
    <h1 class="page-title">Edit Registered Student</h1>
    <a href="{{ route('registration_report') }}" class="btn-secondary">
        &larr; Back to List
    </a>
</div>

@if ($errors->any())
<div class="alert-error mb-4">
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif
@if(session('success'))<div class="alert-success mb-4">{{ session('success') }}</div>@endif
@if(session('fail'))<div class="alert-error mb-4">{{ session('fail') }}</div>@endif

<div class="max-w-2xl mx-auto mt-6">
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-gray-800">Student Information</h2>
        </div>
        <div class="card-body">
            <form class="needs-validation" id="my_form" enctype="multipart/form-data"
                action="{{ route('registered_student_update') }}" method="post" novalidate>
                @csrf
                <input type="hidden" name="id" value="{{ $single_student_info->id }}">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label class="form-label">Batch <span class="text-red-500">*</span></label>
                        <select class="form-select" name="Batch" id="Batch" required>
                            <option value="{{ $single_student_info->Batch }}">{{ $single_student_info->Batch }}</option>
                            <option value="">Select Batch</option>
                            <?php for($i = 1964; $i <= date('Y'); $i++){ echo "<option>$i</option>"; } ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Shift <span class="text-red-500">*</span></label>
                        <select name="shift" class="form-select" id="shift" required>
                            <option value="{{ $single_student_info->shift }}">{{ $single_student_info->shift }}</option>
                            <option value="">Select Shift</option>
                            <option value="NotApplicable">Not Applicable</option>
                            <option value="Morning">Morning</option>
                            <option value="Day">Day</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="FullName" class="form-input" value="{{ $single_student_info->FullName }}" required>
                    </div>

                    <div>
                        <label class="form-label">Phone Number <span class="text-red-500">*</span></label>
                        <input type="number" name="PhoneNumber" class="form-input" value="{{ $single_student_info->PhoneNumber }}" required>
                    </div>

                    <div>
                        <label class="form-label">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="Email" class="form-input" value="{{ $single_student_info->Email }}" required>
                    </div>

                    <div>
                        <label class="form-label">Profession <span class="text-red-500">*</span></label>
                        <select name="Profession" class="form-select" required>
                            <option value="{{ $single_student_info->Profession }}">{{ $single_student_info->Profession }}</option>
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
                            <option value="Freelancer">Freelancer</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Profession Details <span class="text-red-500">*</span></label>
                        <input type="text" name="ProfessionDetails" class="form-input" value="{{ $single_student_info->ProfessionDetails }}" required>
                    </div>

                    <div>
                        <label class="form-label">Blood Group <span class="text-red-500">*</span></label>
                        <select name="BloodGroup" class="form-select" required>
                            <option value="{{ $single_student_info->BloodGroup }}">{{ $single_student_info->BloodGroup }}</option>
                            <option value="">Select group</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="form-label">Present Address <span class="text-red-500">*</span></label>
                        <textarea name="PresentAddress" class="form-textarea" rows="3" required>{{ $single_student_info->PresentAddress }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="form-label">Permanent Address <span class="text-red-500">*</span></label>
                        <textarea name="ParmanentAddress" class="form-textarea" rows="3" required>{{ $single_student_info->ParmanentAddress }}</textarea>
                    </div>

                    <div>
                        <label class="form-label">Size <span class="text-red-500">*</span></label>
                        <select name="Size" class="form-select" required>
                            <option value="{{ $single_student_info->Size }}">{{ $single_student_info->Size }}</option>
                            <option value="">Select Size</option>
                            <option value="S">S (Small)</option>
                            <option value="M">M (Medium)</option>
                            <option value="L">L (Large)</option>
                            <option value="XL">XL</option>
                            <option value="XXL">XXL</option>
                            <option value="XXXL">XXXL</option>
                            <option value="XXXXL">XXXXL</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Photo</label>
                        <input type="file" accept="image/*" id="FilePath" name="FilePath" class="form-input">
                        <p class="form-hint">Max 512 KB</p>
                        <img loading="lazy" src="{{ asset('Uploads/'.$single_student_info->FilePath) }}"
                            class="mt-2 w-20 h-20 rounded-lg object-cover border border-gray-200" alt="">
                    </div>

                </div>

                <div class="mt-6 flex gap-3">
                    <button type="submit" class="btn-success">Save Changes</button>
                    <a href="{{ route('registration_report') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
FilePath.onchange = evt => {
    const [file] = FilePath.files
    if (file) { document.querySelector('img[alt=""]').src = URL.createObjectURL(file) }
}
</script>
@stop
