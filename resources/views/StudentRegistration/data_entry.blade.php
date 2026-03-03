@extends('Home.app')
@section('title') Membership Form @endsection
@section('content')
@push('header')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">

    {{-- Header Card --}}
    <div class="relative rounded-2xl overflow-hidden mb-8">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-600"></div>
        <div class="absolute inset-0 opacity-10" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='1' cy='1' r='1' fill='white'/%3E%3C/svg%3E&quot;);"></div>
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
        <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-purple-400/20 rounded-full blur-2xl"></div>
        <div class="relative px-6 sm:px-8 py-8 sm:py-10 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 shadow-lg mb-4">
                <img loading="lazy" src="{{ asset('Uploads/Banner/1704208549.png') }}" alt="EX-SGHS" class="h-10 w-10 object-contain">
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">EX-SGHS Membership Form</h1>
            <p class="text-blue-200 text-sm mt-2 font-medium">Join the Ex-Students' Association of Satkhira Govt. High School</p>
        </div>
    </div>

    {{-- Step Indicator --}}
    <div class="flex items-center justify-center gap-2 mb-8">
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center shadow-md shadow-indigo-300/50">1</span>
            <span class="text-xs font-semibold text-indigo-700">Personal Info</span>
        </div>
        <div class="w-8 h-0.5 bg-indigo-200 rounded-full"></div>
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center shadow-md shadow-indigo-300/50">2</span>
            <span class="text-xs font-semibold text-indigo-700">Professional</span>
        </div>
        <div class="w-8 h-0.5 bg-indigo-200 rounded-full"></div>
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center shadow-md shadow-indigo-300/50">3</span>
            <span class="text-xs font-semibold text-indigo-700">Submit</span>
        </div>
    </div>

    {{-- Main Form Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden">
        <div class="p-6 sm:p-8">

            {{-- Alerts --}}
            @if ($errors->any())
            <div class="alert-error mb-6 animate-slide-up">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            @if(session('success'))
            <div class="alert-success mb-6 animate-slide-up">{{ session('success') }}</div>
            @endif
            @if(session('fail'))
            <div class="alert-error mb-6 animate-slide-up">{{ session('fail') }}</div>
            @endif

            <form id="my_form" enctype="multipart/form-data" action="{{ route('data_submit') }}" method="post">
                @csrf
                <div id="MainForm">

                    {{-- Section 1: Personal Information --}}
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            <h3 class="text-base font-bold text-gray-900">Personal Information</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Batch <span class="text-red-500">*</span></label>
                                <select class="form-select js-example-basic-multiple" id="Batch" name="Batch" required>
                                    <option value="">Select Batch</option>
                                    <?php for($i=1964;$i<=date('Y');$i++) echo "<option".($i==old('Batch')?' selected':'').">$i</option>"; ?>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Shift <span class="text-red-500">*</span></label>
                                <select name="shift" class="form-select" id="shift" required>
                                    <option value="">Select Shift</option>
                                    <option value="NotApplicable" @if(old('shift')=='NotApplicable') selected @endif>Not Applicable</option>
                                    <option value="Morning" @if(old('shift')=='Morning') selected @endif>Morning</option>
                                    <option value="Day" @if(old('shift')=='Day') selected @endif>Day</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="FullName" id="FullName" class="form-input" value="{{ old('FullName') }}" required>
                            </div>
                            <div>
                                <label class="form-label">Phone No <span class="text-red-500">*</span></label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    </div>
                                    <input type="text" name="PhoneNumber" id="PhoneNumber" class="form-input pl-10" value="{{ old('PhoneNumber') }}" maxlength="11" placeholder="Ex. 01811480222" required>
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Email <span class="text-red-500">*</span></label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </div>
                                    <input type="email" name="Email" id="Email" class="form-input pl-10" value="{{ old('Email') }}" required>
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Blood Group <span class="text-red-500">*</span></label>
                                <select name="BloodGroup" id="BloodGroup" class="form-select" required>
                                    <option value="">Select Group</option>
                                    <option value="A+" @if(old('BloodGroup')=='A+') selected @endif>A+</option>
                                    <option value="A-" @if(old('BloodGroup')=='A-') selected @endif>A-</option>
                                    <option value="B+" @if(old('BloodGroup')=='B+') selected @endif>B+</option>
                                    <option value="B-" @if(old('BloodGroup')=='B-') selected @endif>B-</option>
                                    <option value="O+" @if(old('BloodGroup')=='O+') selected @endif>O+</option>
                                    <option value="O-" @if(old('BloodGroup')=='O-') selected @endif>O-</option>
                                    <option value="AB+" @if(old('BloodGroup')=='AB+') selected @endif>AB+</option>
                                    <option value="AB-" @if(old('BloodGroup')=='AB-') selected @endif>AB-</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Date of Birth --}}
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </span>
                            <h3 class="text-base font-bold text-gray-900">Date of Birth</h3>
                        </div>
                        <div class="grid grid-cols-3 gap-3 max-w-lg">
                            <select name="dob_day" id="basic_dob_day" class="form-select" required>
                                <option value="">Day</option>
                                <?php for($d=1;$d<=31;$d++) echo "<option value='".str_pad($d,2,'0',STR_PAD_LEFT)."'>$d</option>"; ?>
                            </select>
                            <select name="dob_month" id="basic_dob_month" class="form-select" required>
                                <option value="">Month</option>
                                <?php $months=['January','February','March','April','May','June','July','August','September','October','November','December']; foreach($months as $k=>$m) echo "<option value='".str_pad($k+1,2,'0',STR_PAD_LEFT)."'>$m</option>"; ?>
                            </select>
                            <select name="dob_year" id="basic_dob_year" class="form-select js-example-basic-multiple" required>
                                <option value="">Year</option>
                                <?php for($i=1920;$i<=2010;$i++) echo "<option value='$i'>$i</option>"; ?>
                            </select>
                        </div>
                        <input type="text" name="DoB" id="DoB" hidden>
                    </div>

                    {{-- Section 3: Professional Information --}}
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <h3 class="text-base font-bold text-gray-900">Professional Information</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Profession <span class="text-red-500">*</span></label>
                                <select name="Profession" id="Profession" class="form-select" required>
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
                            <div>
                                <label class="form-label">Profession Details <span class="text-red-500">*</span></label>
                                <textarea name="ProfessionDetails" id="ProfessionDetails" class="form-textarea" rows="3" required>{{ old('ProfessionDetails') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Section 4: Location --}}
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            <h3 class="text-base font-bold text-gray-900">Location & Address</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Present Address <span class="text-red-500">*</span></label>
                                <textarea name="PresentAddress" id="PresentAddress" class="form-textarea" rows="2" required>{{ old('PresentAddress') }}</textarea>
                            </div>
                            <div>
                                <label class="form-label">Permanent Address <span class="text-red-500">*</span></label>
                                <textarea name="ParmanentAddress" id="ParmanentAddress" class="form-textarea" rows="2" required>{{ old('ParmanentAddress') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Section 5: Payment & Photo --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            <h3 class="text-base font-bold text-gray-900">Payment & Photo</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="form-label">Product</label>
                                    <input type="text" name="Product" id="Product" class="form-input bg-gray-50 cursor-not-allowed" value="{{ $siteSettings['registration_product'] ?? 'ID Card' }}" readonly>
                                </div>
                                <div>
                                    <label class="form-label">Amount (BDT)</label>
                                    <input type="text" name="Amount" id="Amount" class="form-input bg-gray-50 cursor-not-allowed font-bold text-green-700" value="{{ $siteSettings['registration_amount'] ?? 100 }}" readonly>
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Photo <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50/50 hover:bg-indigo-50/50 hover:border-indigo-300 transition-all duration-300 group">
                                        <div class="flex flex-col items-center justify-center pt-2 pb-2">
                                            <svg class="w-8 h-8 text-gray-400 group-hover:text-indigo-500 transition-colors duration-200 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <p class="text-xs text-gray-500 group-hover:text-indigo-600 transition-colors"><span class="font-semibold">Click to upload</span></p>
                                            <p class="text-xs text-gray-400 mt-0.5">Max 512 KB · JPG, PNG</p>
                                        </div>
                                        <input type="file" accept="image/*" id="FilePath" name="FilePath" class="hidden">
                                    </label>
                                </div>
                                <p class="form-hint mt-1.5">Need to resize? <a href="https://imageresizer.com/" target="_blank" class="text-red-500 hover:underline font-medium">Online Image Resizer</a></p>
                                <img id="target" class="mt-3 w-20 h-28 object-cover rounded-xl border-2 border-indigo-100 shadow-sm" src="#" alt="Preview" style="display:none;">
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="Notes" id="Notes" value="n/a">
                    <input type="hidden" name="UserId" id="UserId" value="n/a">
                </div>

                {{-- Warning --}}
                <div class="flex items-start gap-3 p-4 bg-amber-50 border border-amber-200 rounded-xl mt-4 mb-6">
                    <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    <p class="text-sm text-amber-800 font-medium">Please review all information carefully before submitting. Fields marked with <span class="text-red-500">*</span> are required.</p>
                </div>

                {{-- Submit Button --}}
                <button type="submit" id="submit"
                        class="w-full py-3.5 px-6 text-base font-bold text-white rounded-xl
                               bg-gradient-to-r from-green-600 via-emerald-600 to-green-600 bg-[length:200%_100%]
                               shadow-lg shadow-green-500/25
                               hover:shadow-xl hover:shadow-green-500/30 hover:-translate-y-0.5
                               active:translate-y-0
                               transition-all duration-300 ease-out
                               hover:bg-right
                               flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Submit Registration
                </button>
            </form>
        </div>
    </div>

    {{-- Bottom Info --}}
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-500">Already a member? <a href="{{ route('member_login') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">Sign in here</a></p>
    </div>
</div>

@push('footer')
<script>
$(document).ready(function(){
    function map_date(){
        var day=$('#basic_dob_day').val(), month=$('#basic_dob_month').val(), year=$('#basic_dob_year').val();
        $('#DoB').val(year+'-'+month+'-'+day);
    }
    $('#basic_dob_day,#basic_dob_month,#basic_dob_year').change(map_date);

    document.getElementById('FilePath').addEventListener('change',function(){
        var reader = new FileReader();
        reader.onload = function(e){
            var t = document.getElementById('target');
            t.src = e.target.result;
            t.style.display = 'block';
        };
        reader.readAsDataURL(this.files[0]);
    });
});
</script>
@endpush

@endsection
