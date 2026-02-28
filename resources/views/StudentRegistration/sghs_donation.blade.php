@extends('Home.app')
@section('title') EX-SGHS Donation @endsection
@section('content')
@push('header')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="card">
        <div class="card-header text-center py-6 bg-gradient-to-r from-green-600 to-emerald-600 rounded-t-xl">
            <h2 class="text-2xl font-bold text-white">ডোনেশন ফর্ম</h2>
            <p class="text-green-100 text-sm mt-1">EX-SGHS CSR Program</p>
        </div>
        <div class="card-body">
            @if ($errors->any())
            <div class="alert-error mb-4"><ul class="list-disc pl-5 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            @if(session('success'))<div class="alert-success mb-4">{{ session('success') }}</div>@endif
            @if(session('fail'))<div class="alert-error mb-4">{{ session('fail') }}</div>@endif

            <form id="my_form" enctype="multipart/form-data" action="{{ route('donation_submit') }}" method="post">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="form-label">SSC Batch / Others <span class="text-red-500">*</span></label>
                        <select class="form-select js-example-basic-multiple" id="Batch" name="Batch" required>
                            <option value="">Select Batch</option>
                            <?php for($i=1964;$i<=date('Y');$i++) echo "<option>$i</option>"; ?>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="FullName" id="FullName" class="form-input" value="{{ old('FullName') }}" required>
                    </div>
                    <div>
                        <label class="form-label">Phone No <span class="text-red-500">*</span></label>
                        <input type="number" name="PhoneNumber" id="PhoneNumber" class="form-input" value="{{ old('PhoneNumber') }}" required>
                    </div>
                    <div>
                        <label class="form-label">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="Email" id="Email" class="form-input" value="{{ old('Email') }}" placeholder="If you have no email, write sghs@com" required>
                    </div>
                    <div>
                        <label class="form-label">Category <span class="text-red-500">*</span></label>
                        <select name="Category" id="Category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="ইফতার মাহফিল ডোনেশন">ইফতার মাহফিল ডোনেশন</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Amount <span class="text-red-500">*</span></label>
                        <input type="text" name="Amount" id="Amount" class="form-input" placeholder="Enter amount" value="{{ old('Amount') }}" required>
                    </div>
                    <div>
                        <label class="form-label">Remarks <span class="text-gray-400 text-xs font-normal">(Optional)</span></label>
                        <input type="text" name="remarks" id="remarks" class="form-input" value="{{ old('Remarks') }}" placeholder="Any additional notes">
                    </div>
                    <div class="flex items-start gap-2">
                        <input type="checkbox" class="mt-1 rounded border-gray-300" required>
                        <p class="text-sm text-gray-600">I accept all
                            <a href="https://ex-students-sghs.org/terms-and-condition" class="text-indigo-600 hover:underline">Terms &amp; Conditions</a>,
                            <a href="https://ex-students-sghs.org/refund_and_return_policy" class="text-indigo-600 hover:underline">Refund Policies</a>, and
                            <a href="https://ex-students-sghs.org/privacy_policy" class="text-indigo-600 hover:underline">Privacy Policies</a>.
                        </p>
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="btn-success w-full py-3 text-base font-semibold">Proceed to Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
