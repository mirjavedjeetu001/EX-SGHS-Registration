@extends('Home.app')
@section('title') My Profile @endsection
@section('content')
<?php $date = explode("-", $loggeduserinfo->DoB); ?>

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 pb-10">
    @if(session('success'))<div class="alert-success mb-4">{{ session('success') }}</div>@endif
    @if(session('fail'))<div class="alert-error mb-4">{{ session('fail') }}</div>@endif

    {{-- Profile View --}}
    <div id="Profile">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Avatar & Identity --}}
            <div class="card text-center p-6">
                <img class="w-32 h-32 rounded-full object-cover mx-auto border-4 border-indigo-100 shadow"
                     src="{{ asset('Uploads/'.$loggeduserinfo->FilePath) }}" alt="Photo">
                <h2 class="mt-4 text-xl font-bold text-gray-900">{{ $loggeduserinfo->FullName }}</h2>
                <p class="text-gray-500 text-sm mt-1">{{ $loggeduserinfo->Email }}</p>
                <p class="text-gray-500 text-xs mt-1">Member ID: <span class="font-semibold">{{ $loggeduserinfo->UserId }}</span></p>
                <div class="mt-3">
                    @if($loggeduserinfo->br_status == 1)
                        <span class="badge-blue">Batch Representative (BR)</span>
                    @elseif($loggeduserinfo->br_status == 2)
                        <span class="badge-purple">Admin &amp; Moderator</span>
                    @else
                        <span class="badge-green">Member</span>
                    @endif
                </div>
                <button id="EditProfile" class="btn-primary mt-4 w-full">Edit Profile</button>
            </div>

            {{-- Profile Details --}}
            <div class="card p-6">
                <h3 class="page-subtitle mb-4 border-b pb-2">Profile Details</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex gap-2"><dt class="w-32 text-gray-500 font-medium shrink-0">Batch:</dt><dd class="text-gray-900 font-semibold">{{ $loggeduserinfo->Batch }}</dd></div>
                    <div class="flex gap-2"><dt class="w-32 text-gray-500 font-medium shrink-0">Name:</dt><dd class="text-gray-900">{{ $loggeduserinfo->FullName }}</dd></div>
                    <div class="flex gap-2"><dt class="w-32 text-gray-500 font-medium shrink-0">Mobile:</dt><dd class="text-gray-900">{{ $loggeduserinfo->PhoneNumber }}</dd></div>
                    <div class="flex gap-2"><dt class="w-32 text-gray-500 font-medium shrink-0">Profession:</dt><dd class="text-gray-900">{{ $loggeduserinfo->Profession }}</dd></div>
                    <div class="flex gap-2"><dt class="w-32 text-gray-500 font-medium shrink-0">Details:</dt><dd class="text-gray-900">{{ $loggeduserinfo->ProfessionDetails }}</dd></div>
                    <div class="flex gap-2"><dt class="w-32 text-gray-500 font-medium shrink-0">Blood Group:</dt><dd class="text-gray-900"><span class="badge-red">{{ $loggeduserinfo->BloodGroup }}</span></dd></div>
                    <div class="flex gap-2"><dt class="w-32 text-gray-500 font-medium shrink-0">Date of Birth:</dt><dd class="text-gray-900">{{ $loggeduserinfo->DoB }}</dd></div>
                    <div class="flex gap-2"><dt class="w-32 text-gray-500 font-medium shrink-0">Present Addr:</dt><dd class="text-gray-900">{{ $loggeduserinfo->PresentAddress }}</dd></div>
                    <div class="flex gap-2"><dt class="w-32 text-gray-500 font-medium shrink-0">Perm. Addr:</dt><dd class="text-gray-900">{{ $loggeduserinfo->ParmanentAddress }}</dd></div>
                    <div class="flex gap-2"><dt class="w-32 text-gray-500 font-medium shrink-0">Product:</dt><dd class="text-gray-900">{{ $loggeduserinfo->Product }}</dd></div>
                </dl>
            </div>

            {{-- Payment Details --}}
            <div class="card p-6">
                <h3 class="page-subtitle mb-4 border-b pb-2">Payment Details</h3>
                <div class="overflow-x-auto">
                    <table class="table-auto w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Purpose</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr>
                                <td class="px-3 py-2 text-gray-800">Registration Fee</td>
                                <td class="px-3 py-2 text-gray-500">{{ date('d-m-Y', strtotime($loggeduserinfo->created_at)) }}</td>
                                <td class="px-3 py-2 text-right font-semibold text-green-700">৳{{ $loggeduserinfo->Amount }}</td>
                            </tr>
                            @if($loggeduserinfo->AmountExt)
                            <tr>
                                <td class="px-3 py-2 text-gray-800">Donation</td>
                                <td class="px-3 py-2 text-gray-500">{{ date('d-m-Y', strtotime($loggeduserinfo->created_at)) }}</td>
                                <td class="px-3 py-2 text-right font-semibold text-green-700">৳{{ $loggeduserinfo->AmountExt }}</td>
                            </tr>
                            @endif
                            @foreach($donation_info as $donation)
                            @if($donation->phone == $loggeduserinfo->PhoneNumber)
                            <tr>
                                <td class="px-3 py-2 text-gray-800">{{ $donation->category }}</td>
                                <td class="px-3 py-2 text-gray-500">{{ date('d-m-Y', strtotime($donation->created_at)) }}</td>
                                <td class="px-3 py-2 text-right font-semibold text-green-700">৳{{ $donation->donation_amount }}</td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Form (hidden by default) --}}
    <div id="EditForm" class="hidden mt-8">
        <div class="card">
            <div class="card-header">
                <h3 class="page-subtitle">Edit Profile</h3>
            </div>
            <div class="card-body">
                <form id="my_form" enctype="multipart/form-data" action="{{ url('updateStudent') }}" method="post">
                    {!! csrf_field() !!}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        {{-- Photo Column --}}
                        <div class="text-center">
                            <img class="w-32 h-32 rounded-full object-cover mx-auto border-4 border-indigo-100 shadow mb-4"
                                 src="{{ asset('Uploads/'.$loggeduserinfo->FilePath) }}" id="FilePath_Span" alt="Photo">
                            <input type="file" accept="image/*" id="src" name="FilePath" class="block w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-xs text-red-500 mt-1">Max 512 KB</p>
                            <img src="#" id="target" class="mt-2 w-20 h-28 object-cover rounded border mx-auto" alt="Preview">
                        </div>
                        {{-- Main Fields --}}
                        <div class="space-y-4">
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
                            <div>
                                <label class="form-label">Present Address</label>
                                <input type="text" name="PresentAddress" class="form-input" value="{{ $loggeduserinfo->PresentAddress }}">
                            </div>
                            <div>
                                <label class="form-label">Permanent Address</label>
                                <input type="text" name="ParmanentAddress" class="form-input" value="{{ $loggeduserinfo->ParmanentAddress }}">
                            </div>
                            <div>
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
                            <div>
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
                        </div>
                        {{-- Extra Fields --}}
                        <div class="space-y-4">
                            <div>
                                <label class="form-label">Batch</label>
                                <input type="text" name="Batch" class="form-input bg-gray-100" value="{{ $loggeduserinfo->Batch }}" readonly>
                            </div>
                            <div>
                                <label class="form-label">Password</label>
                                <input type="text" name="password" class="form-input" value="{{ $loggeduserinfo->password }}">
                            </div>
                            <div class="pt-4 flex gap-3">
                                <button type="submit" class="btn-success">Update Profile</button>
                                <button type="button" onclick="window.location.reload()" class="btn-danger">Cancel</button>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="type" value="">
                </form>
            </div>
        </div>
    </div>
</div>

@push('footer')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
    $("#EditForm").hide();
    document.getElementById("EditProfile").onclick = function(){
        $("#EditForm").show(); $("#Profile").hide();
    };
    var src = document.getElementById("src");
    var target = document.getElementById("target");
    if(src){
        src.addEventListener("change", function(){
            var fr = new FileReader();
            fr.onload = function(e){ target.src = e.target.result; };
            fr.readAsDataURL(src.files[0]);
        });
    }
});
</script>
@endpush
@stop
