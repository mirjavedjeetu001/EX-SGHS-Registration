@extends('Home.app')
@section('title') Donation @endsection
@section('content')
@include('StudentRegistration._member_nav')

<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="card">
        <div class="card-header text-center py-6 bg-gradient-to-r from-green-600 to-emerald-600 rounded-t-xl">
            <h2 class="text-2xl font-bold text-white">Donation &amp; Sponsorship</h2>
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
                <input type="hidden" name="Batch"       value="{{ $loginginfo->Batch }}">
                <input type="hidden" name="FullName"    value="{{ $loginginfo->FullName }}">
                <input type="hidden" name="PhoneNumber" value="{{ $loginginfo->PhoneNumber }}">
                <input type="hidden" name="Email"       value="{{ $loginginfo->Email }}">

                {{-- Info summary --}}
                <div class="bg-indigo-50 rounded-lg p-4 mb-5 text-sm">
                    <p class="font-semibold text-indigo-800 mb-2">Donating as:</p>
                    <dl class="grid grid-cols-2 gap-x-4 gap-y-1 text-gray-700">
                        <dt class="font-medium">Name:</dt><dd>{{ $loginginfo->FullName }}</dd>
                        <dt class="font-medium">Batch:</dt><dd>{{ $loginginfo->Batch }}</dd>
                        <dt class="font-medium">Phone:</dt><dd>{{ $loginginfo->PhoneNumber }}</dd>
                    </dl>
                </div>

                <div class="space-y-5">
                    <div>
                        <label class="form-label">Category <span class="text-red-500">*</span></label>
                        <select name="Category" id="Category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="EX-SGHS Charity">EX-SGHS Charity</option>
                            <option value="Diamond Jubilee Program">Diamond Jubilee Program</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Amount <span class="text-red-500">*</span></label>
                        <input type="text" name="Amount" id="Amount" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Remarks <span class="text-gray-400 text-xs font-normal">(Optional)</span></label>
                        <input type="text" name="remarks" id="remarks" class="form-input" value="{{ old('Remarks') }}" placeholder="If you have any">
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
