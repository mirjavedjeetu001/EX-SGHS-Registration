@extends('Home.app')
@section('title') Registration @endsection
@section('content')
@push('header')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

<div class="max-w-2xl mx-auto px-4 py-8">
    {{-- Countdown --}}
    <div class="card mb-6 text-center">
        <div class="card-header">
            <p class="text-sm font-semibold text-red-600 uppercase tracking-wide">Registration Closes In</p>
            <p id="demo" class="text-4xl font-bold text-indigo-700 mt-1"></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="page-title text-center">Registration Form</h2>
        </div>
        <div class="card-body">
            @if ($errors->any())
            <div class="alert-error mb-4"><ul class="list-disc pl-5 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            @if(session('success'))<div class="alert-success mb-4">{{ session('success') }}</div>@endif
            @if(session('fail'))<div class="alert-error mb-4">{{ session('fail') }}</div>@endif

            <form id="my_form" enctype="multipart/form-data" action="{{ url('addStudent') }}" method="post">
                {!! csrf_field() !!}

                {{-- Summary (hidden until review) --}}
                <div id="Summary" class="mb-6 p-4 bg-indigo-50 rounded-lg border border-indigo-200 hidden">
                    <h3 class="font-semibold text-indigo-800 mb-3">Review Your Information</h3>
                    <dl class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
                        <dt class="font-medium text-gray-600">Batch:</dt><dd id="Batch_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Shift:</dt><dd id="shift_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Full Name:</dt><dd id="FullName_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Phone:</dt><dd id="PhoneNumber_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Email:</dt><dd id="Email_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Profession:</dt><dd id="Profession_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Details:</dt><dd id="ProfessionDetails_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Blood Group:</dt><dd id="BloodGroup_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Date of Birth:</dt><dd id="DoB_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Present Address:</dt><dd id="PresentAddress_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Permanent Address:</dt><dd id="ParmanentAddress_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Product:</dt><dd id="Product_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Size:</dt><dd id="Size_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Amount:</dt><dd id="Amount_Span" class="text-gray-900"></dd>
                        <dt class="font-medium text-gray-600">Donation:</dt><dd id="AmountExt_Span" class="text-gray-900"></dd>
                    </dl>
                    <div class="mt-3"><img src="" alt="Photo" id="FilePath_Span" class="w-24 h-32 object-cover rounded border" /></div>
                </div>

                <div id="MainForm" class="space-y-5">
                    <div>
                        <label class="form-label">Batch <span class="text-red-500">*</span></label>
                        <select class="form-select js-example-basic-multiple" id="Batch" name="Batch" required>
                            <option value="">Select Batch</option>
                            <?php for($i=1964;$i<=date('Y');$i++) echo "<option>$i</option>"; ?>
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
                        <input type="text" name="PhoneNumber" id="PhoneNumber" class="form-input" value="{{ old('PhoneNumber') }}" maxlength="11" placeholder="Ex. 01811480222" required>
                    </div>
                    <div>
                        <label class="form-label">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="Email" id="Email" class="form-input" value="{{ old('Email') }}" required>
                    </div>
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
                    <div>
                        <label class="form-label">Blood Group <span class="text-red-500">*</span></label>
                        <select name="BloodGroup" id="BloodGroup" class="form-select" required>
                            <option value="">Select Group</option>
                            <option value="A+">A+</option><option value="A-">A-</option>
                            <option value="B+">B+</option><option value="B-">B-</option>
                            <option value="O+">O+</option><option value="O-">O-</option>
                            <option value="AB+">AB+</option><option value="AB-">AB-</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Date of Birth <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-3 gap-3">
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
                    <div>
                        <label class="form-label">Present Address <span class="text-red-500">*</span></label>
                        <textarea name="PresentAddress" id="PresentAddress" class="form-textarea" rows="2" required>{{ old('PresentAddress') }}</textarea>
                    </div>
                    <div>
                        <label class="form-label">Permanent Address <span class="text-red-500">*</span></label>
                        <textarea name="ParmanentAddress" id="ParmanentAddress" class="form-textarea" rows="2" required>{{ old('ParmanentAddress') }}</textarea>
                    </div>
                    <div>
                        <label class="form-label">Product</label>
                        <input type="text" name="Product" id="Product" class="form-input bg-gray-100" value="Polo T Shirt" readonly>
                    </div>
                    <div>
                        <label class="form-label">Size <span class="text-red-500">*</span></label>
                        <select name="Size" id="Size" class="form-select" required>
                            <option value="">Select Size</option>
                            <option value="S">S (Small)</option><option value="M">M (Medium)</option>
                            <option value="L">L (Large)</option><option value="XL">XL</option>
                            <option value="XXL">XXL</option><option value="XXXL">XXXL</option><option value="XXXXL">XXXXL</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Amount</label>
                        <input type="text" name="Amount" id="Amount" class="form-input bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="form-label">Donation Amount <span class="text-gray-400 text-xs font-normal">(Optional)</span></label>
                        <input type="text" name="AmountExt" id="AmountExt" class="form-input" value="{{ old('AmountExt') }}">
                        <p class="form-hint">If you want to donate for the diamond jubilee program, enter the amount. Otherwise leave blank.</p>
                    </div>
                    <div>
                        <label class="form-label">Photo <span class="text-red-500">*</span></label>
                        <input type="file" accept="image/*" id="FilePath" name="FilePath" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="form-hint">Max 512 KB. <a href="https://imageresizer.com/" target="_blank" class="text-red-500 hover:underline">Online Image Resizer</a></p>
                        <img id="target" class="mt-2 w-20 h-28 object-cover rounded border border-gray-200" src="#" alt="Preview">
                    </div>
                    <div class="flex items-start gap-2">
                        <input type="checkbox" class="mt-1 rounded border-gray-300" required>
                        <p class="text-sm text-gray-600">I accept all
                            <a href="https://ex-students-sghs.org/terms-and-condition" class="text-indigo-600 hover:underline">Terms &amp; Conditions</a>,
                            <a href="https://ex-students-sghs.org/refund_and_return_policy" class="text-indigo-600 hover:underline">Refund Policies</a>, and
                            <a href="https://ex-students-sghs.org/privacy_policy" class="text-indigo-600 hover:underline">Privacy Policies</a>.
                        </p>
                    </div>
                    <input type="hidden" name="Notes" id="Notes" value="n/a">
                    <input type="hidden" name="UserId" id="UserId" value="n/a">
                </div>

                <p class="text-sm text-red-600 mt-4">* Please review carefully before clicking the payment button.</p>
                <div class="mt-6 flex gap-3">
                    <button type="button" id="next" class="btn-secondary">Review &rarr;</button>
                    <button type="button" id="back" class="btn-secondary hidden">&larr; Back</button>
                    <button type="submit" id="submit" class="btn-success">Proceed to Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('footer')
<script>
$(document).ready(function(){
    $("#back").hide();
    $("#Summary").hide();
    $("#next").on('click', function(){
        $("#Summary").show(); $("#MainForm").hide();
        $("#next").hide(); $("#back").show();
    });
    $("#back").on('click', function(){
        $("#Summary").hide(); $("#MainForm").show();
        $("#back").hide(); $("#next").show();
    });
    // Amount by Batch
    $("#Batch").change(function(){
        var b = parseInt($(this).val());
        $("#Amount").val((b>=1964 && b<=2013) ? 1000 : 500);
    });
    // DOB mapping
    function map_date(){
        var day=$('#basic_dob_day').val(), month=$('#basic_dob_month').val(), year=$('#basic_dob_year').val();
        $('#DoB').val(year+'-'+month+'-'+day);
    }
    $('#basic_dob_day,#basic_dob_month,#basic_dob_year').change(map_date);
    // Photo preview
    document.getElementById('FilePath').addEventListener('change',function(){
        var reader = new FileReader();
        reader.onload = function(e){ document.getElementById('target').src=e.target.result; };
        reader.readAsDataURL(this.files[0]);
    });
    // Sync spans
    $("#my_form").on('change', function(){
        $("#Batch_Span").text($("#Batch").val());
        $("#Size_Span").text($("#Size").val());
        $("#BloodGroup_Span").text($("#BloodGroup").val());
        $("#shift_Span").text($("#shift").val());
        $("#Profession_Span").text($("#Profession").val());
        $("#ProfessionDetails_Span").text($("#ProfessionDetails").val());
        $("#PresentAddress_Span").text($("#PresentAddress").val());
        $("#ParmanentAddress_Span").text($("#ParmanentAddress").val());
        $('form input[id]').each(function(){
            var f="#"+$(this).attr('id')+"_Span";
            $(f).text($("#"+$(this).attr('id')).val());
        });
    });
    // Countdown
    var countDownDate = new Date("Jan 06, 2023 23:00:00").getTime();
    var ct = setInterval(function(){
        var distance = countDownDate - new Date().getTime();
        if(distance<0){ clearInterval(ct); document.getElementById("demo").innerHTML="Registration Closed"; return; }
        document.getElementById("demo").innerHTML=
            Math.floor(distance/(1000*60*60*24))+"d "+
            Math.floor((distance%(1000*60*60*24))/(1000*60*60))+"h "+
            Math.floor((distance%(1000*60*60))/(1000*60))+"m "+
            Math.floor((distance%(1000*60))/1000)+"s";
    },1000);
});
</script>
@endpush
@endsection
