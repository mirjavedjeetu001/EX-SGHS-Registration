@extends('Home.app')
@section('title', 'ID Card Reapply')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-violet-50/30 py-8 sm:py-12">
    <div class="max-w-xl mx-auto px-4 sm:px-6">

        {{-- Flash Messages --}}
        @if (Session::has('error'))
            <div class="mb-6 bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 rounded-2xl p-4 flex items-start gap-3 shadow-sm">
                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-to-br from-red-500 to-rose-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-red-800">Error</p>
                    <p class="text-sm text-red-700">{{ Session::get('error') }}</p>
                </div>
            </div>
        @endif

        {{-- Main Card --}}
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            
            {{-- Header --}}
            <div class="relative px-6 py-8 text-center" style="background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 50%, #a78bfa 100%);">
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full blur-3xl" style="background: rgba(255,255,255,0.1);"></div>
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 rounded-full blur-2xl" style="background: rgba(167,139,250,0.2);"></div>
                </div>
                <div class="relative">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-white mb-2">ID Card Reapply</h1>
                    <p class="text-violet-200 text-sm">Lost or damaged ID card? Apply for a new one</p>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                {{-- Info Box --}}
                <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <p class="font-semibold text-amber-800 text-sm">Reapply Fee: ৳100</p>
                            <p class="text-xs text-amber-700 mt-1">Only verified members can apply. You will need to pay ৳100 via online payment gateway.</p>
                        </div>
                    </div>
                </div>

                {{-- If logged in, show pre-filled info --}}
                @if($loggedInUser)
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-500 flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($loggedInUser->FullName, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $loggedInUser->FullName }}</p>
                                <p class="text-xs text-gray-500">{{ $loggedInUser->UserId }} • Batch {{ $loggedInUser->Batch }}</p>
                            </div>
                        </div>
                        <p class="text-sm text-emerald-700 mb-4">You're logged in. Click below to proceed with payment.</p>
                        <form action="{{ route('idcard.reapply.payment') }}" method="POST">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $loggedInUser->id }}">
                            <button type="submit" class="w-full py-3 px-4 font-semibold rounded-xl transition-all duration-200 flex items-center justify-center gap-2" style="background: linear-gradient(to right, #7c3aed, #6d28d9); color: #ffffff; box-shadow: 0 10px 15px -3px rgba(139, 92, 246, 0.25);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                Pay ৳100 & Apply
                            </button>
                        </form>
                    </div>
                @endif

                {{-- Phone Verification Form (for non-logged in users) --}}
                <div id="verifySection" class="{{ $loggedInUser ? 'hidden' : '' }}">
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-violet-100 text-violet-600 text-xs font-bold flex items-center justify-center">1</span>
                        Verify Your Phone Number
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number</label>
                            <input type="tel" id="phoneInput" placeholder="01XXXXXXXXX" maxlength="11" 
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all text-gray-800 placeholder-gray-400">
                            <p class="text-xs text-gray-500 mt-1">Enter the phone number you used during registration</p>
                        </div>
                        
                        <button type="button" id="verifyBtn" 
                            class="w-full py-3 px-4 font-semibold rounded-xl transition-all duration-200 flex items-center justify-center gap-2"
                            style="background: linear-gradient(to right, #7c3aed, #6d28d9); color: #ffffff; box-shadow: 0 10px 15px -3px rgba(139, 92, 246, 0.25);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span id="verifyBtnText">Verify Membership</span>
                        </button>
                    </div>
                    
                    {{-- Error Message --}}
                    <div id="verifyError" class="hidden mt-4 p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700"></div>
                </div>

                {{-- Student Info & Payment (shown after verification) --}}
                <div id="paymentSection" class="hidden">
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                        <div class="flex items-center gap-2 mb-3">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="font-semibold text-emerald-800">Membership Verified!</span>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Name:</span>
                                <span class="font-medium text-gray-800" id="studentName"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Member ID:</span>
                                <span class="font-medium text-violet-600" id="studentUserId"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Batch:</span>
                                <span class="font-medium text-gray-800" id="studentBatch"></span>
                            </div>
                        </div>
                    </div>
                    
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-violet-100 text-violet-600 text-xs font-bold flex items-center justify-center">2</span>
                        Proceed to Payment
                    </h3>
                    
                    <form action="{{ route('idcard.reapply.payment') }}" method="POST" id="paymentForm">
                        @csrf
                        <input type="hidden" name="student_id" id="studentIdInput">
                        
                        <div class="p-4 bg-gray-50 rounded-xl mb-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700">ID Card Reapply Fee:</span>
                                <span class="text-xl font-bold text-violet-600">৳100</span>
                            </div>
                        </div>
                        
                        <button type="submit" 
                            class="w-full py-3 px-4 font-semibold rounded-xl transition-all duration-200 flex items-center justify-center gap-2"
                            style="background: linear-gradient(to right, #059669, #047857); color: #ffffff; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.25);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            Pay ৳100 & Submit Application
                        </button>
                    </form>
                    
                    <button type="button" id="backBtn" class="w-full mt-3 py-2 px-4 text-gray-600 hover:text-gray-800 text-sm font-medium transition-colors flex items-center justify-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Use different phone number
                    </button>
                </div>

                @if($loggedInUser)
                    <div class="text-center mt-4">
                        <button type="button" onclick="document.getElementById('verifySection').classList.toggle('hidden')" class="text-sm text-violet-600 hover:text-violet-800 font-medium">
                            Apply for someone else?
                        </button>
                    </div>
                @endif
            </div>
        </div>

        {{-- Back Link --}}
        <div class="text-center mt-6">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 text-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Home
            </a>
        </div>
    </div>
</div>

@push('footer')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('phoneInput');
    const verifyBtn = document.getElementById('verifyBtn');
    const verifyBtnText = document.getElementById('verifyBtnText');
    const verifyError = document.getElementById('verifyError');
    const verifySection = document.getElementById('verifySection');
    const paymentSection = document.getElementById('paymentSection');
    const backBtn = document.getElementById('backBtn');
    
    verifyBtn.addEventListener('click', function() {
        const phone = phoneInput.value.trim();
        
        if (phone.length < 11) {
            verifyError.textContent = 'Please enter a valid 11-digit phone number.';
            verifyError.classList.remove('hidden');
            return;
        }
        
        // Show loading
        verifyBtn.disabled = true;
        verifyBtnText.textContent = 'Verifying...';
        verifyError.classList.add('hidden');
        
        fetch('{{ route("idcard.reapply.verify") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ phone: phone })
        })
        .then(response => response.json())
        .then(data => {
            verifyBtn.disabled = false;
            verifyBtnText.textContent = 'Verify Membership';
            
            if (data.success) {
                // Show payment section
                document.getElementById('studentName').textContent = data.student.name;
                document.getElementById('studentUserId').textContent = data.student.user_id;
                document.getElementById('studentBatch').textContent = data.student.batch;
                document.getElementById('studentIdInput').value = data.student.id;
                
                verifySection.classList.add('hidden');
                paymentSection.classList.remove('hidden');
            } else {
                verifyError.textContent = data.message;
                verifyError.classList.remove('hidden');
            }
        })
        .catch(error => {
            verifyBtn.disabled = false;
            verifyBtnText.textContent = 'Verify Membership';
            verifyError.textContent = 'An error occurred. Please try again.';
            verifyError.classList.remove('hidden');
        });
    });
    
    backBtn.addEventListener('click', function() {
        paymentSection.classList.add('hidden');
        verifySection.classList.remove('hidden');
        phoneInput.value = '';
    });
    
    // Allow only numbers in phone input
    phoneInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
});
</script>
@endpush
@endsection
