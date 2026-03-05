@extends('Home.app')
@section('title') Donation & Sponsorship @endsection

@push('header')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<style>
    .select2-container--default .select2-selection--single {
        height: 48px;
        padding: 10px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #f9fafb;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px;
        color: #374151;
        padding-left: 0;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 46px;
    }
    .select2-dropdown {
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #10b981;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-teal-50/30 py-8 sm:py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 mb-5 shadow-xl shadow-emerald-200">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Donation & Sponsorship</h1>
            <p class="text-gray-500">EX-SGHS — Support Our School & Community</p>
        </div>
        
        {{-- Main Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-600 via-green-600 to-teal-600 p-6 text-center text-white">
                <svg class="w-8 h-8 mx-auto mb-2 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h2 class="text-xl font-bold">Make a Difference Today</h2>
                <p class="text-emerald-100 text-sm mt-1">Your contribution helps build a stronger community</p>
            </div>
            
            <div class="p-6 sm:p-8">
                @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <ul class="text-sm text-red-700 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                </div>
                @endif
                @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
                @endif
                @if(session('fail'))
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm text-red-700 font-medium">{{ session('fail') }}</p>
                    </div>
                </div>
                @endif

                <form id="my_form" enctype="multipart/form-data" action="{{ route('donation_submit') }}" method="post" x-data="{ amount: '', donationType: '' }">
                    @csrf
                    <div class="space-y-5">
                        {{-- Batch --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">SSC Batch / Others <span class="text-red-500">*</span></label>
                            <select class="w-full js-example-basic-multiple" id="Batch" name="Batch" required>
                                <option value="">Select Batch</option>
                                <?php for($i=1964;$i<=date('Y');$i++) echo "<option>$i</option>"; ?>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        
                        {{-- Full Name --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </span>
                                <input type="text" name="FullName" id="FullName" value="{{ old('FullName') }}"
                                       class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                       placeholder="Enter your full name" required>
                            </div>
                        </div>
                        
                        {{-- Phone --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </span>
                                <input type="number" name="PhoneNumber" id="PhoneNumber" value="{{ old('PhoneNumber') }}"
                                       class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                       placeholder="01XXXXXXXXX" required>
                            </div>
                        </div>
                        
                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </span>
                                <input type="email" name="Email" id="Email" value="{{ old('Email') }}"
                                       class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                       placeholder="your@email.com (or sghs@com if none)" required>
                            </div>
                        </div>
                        
                        {{-- Type Selection: Donation or Sponsorship --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Type <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="relative flex cursor-pointer rounded-xl border-2 bg-white p-4 hover:border-emerald-400 hover:bg-emerald-50/30 transition-all duration-200"
                                       :class="donationType === 'Donation' ? 'border-emerald-500 bg-emerald-50 ring-2 ring-emerald-500/20' : 'border-gray-200'">
                                    <input type="radio" name="Category" value="Donation" x-model="donationType" class="sr-only" required>
                                    <div class="flex flex-col items-center gap-2 w-full text-center">
                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center shadow-lg shadow-emerald-200/50">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">Donation</p>
                                            <p class="text-xs text-gray-500">Support welfare</p>
                                        </div>
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center"
                                             :class="donationType === 'Donation' ? 'border-emerald-500 bg-emerald-500' : 'border-gray-300'">
                                            <svg x-show="donationType === 'Donation'" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                </label>
                                
                                <label class="relative flex cursor-pointer rounded-xl border-2 bg-white p-4 hover:border-amber-400 hover:bg-amber-50/30 transition-all duration-200"
                                       :class="donationType === 'Sponsorship' ? 'border-amber-500 bg-amber-50 ring-2 ring-amber-500/20' : 'border-gray-200'">
                                    <input type="radio" name="Category" value="Sponsorship" x-model="donationType" class="sr-only">
                                    <div class="flex flex-col items-center gap-2 w-full text-center">
                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center shadow-lg shadow-amber-200/50">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">Sponsorship</p>
                                            <p class="text-xs text-gray-500">Sponsor events</p>
                                        </div>
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center"
                                             :class="donationType === 'Sponsorship' ? 'border-amber-500 bg-amber-500' : 'border-gray-300'">
                                            <svg x-show="donationType === 'Sponsorship'" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        {{-- Purpose --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Purpose <span class="text-red-500">*</span></label>
                            <input type="text" name="Purpose" id="Purpose" value="{{ old('Purpose') }}"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                   placeholder="Enter purpose (e.g., School Development, Student Support)" required>
                        </div>
                        
                        {{-- Amount --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Donation Amount (BDT) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xl font-bold text-gray-400">৳</span>
                                <input type="number" name="Amount" id="Amount" x-model="amount" value="{{ old('Amount') }}"
                                       class="w-full pl-10 pr-4 py-4 text-xl font-semibold bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                       placeholder="Enter amount" required>
                            </div>
                            {{-- Quick Amount --}}
                            <div class="flex flex-wrap gap-2 mt-3">
                                <button type="button" @click="amount = 500" 
                                        :class="amount == 500 ? 'bg-emerald-100 text-emerald-700 border-emerald-300' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100'"
                                        class="px-4 py-2 rounded-lg text-sm font-medium border transition-colors">৳500</button>
                                <button type="button" @click="amount = 1000" 
                                        :class="amount == 1000 ? 'bg-emerald-100 text-emerald-700 border-emerald-300' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100'"
                                        class="px-4 py-2 rounded-lg text-sm font-medium border transition-colors">৳1,000</button>
                                <button type="button" @click="amount = 2000" 
                                        :class="amount == 2000 ? 'bg-emerald-100 text-emerald-700 border-emerald-300' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100'"
                                        class="px-4 py-2 rounded-lg text-sm font-medium border transition-colors">৳2,000</button>
                                <button type="button" @click="amount = 5000" 
                                        :class="amount == 5000 ? 'bg-emerald-100 text-emerald-700 border-emerald-300' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100'"
                                        class="px-4 py-2 rounded-lg text-sm font-medium border transition-colors">৳5,000</button>
                            </div>
                        </div>
                        
                        {{-- Remarks --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Remarks <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <textarea name="remarks" id="remarks" rows="2" value="{{ old('Remarks') }}"
                                      class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all resize-none"
                                      placeholder="Any special notes..."></textarea>
                        </div>
                        
                        {{-- Terms --}}
                        <div class="flex items-start gap-3 p-4 bg-gradient-to-r from-gray-50 to-slate-50 rounded-xl border border-gray-100">
                            <input type="checkbox" id="terms" required
                                   class="mt-1 w-5 h-5 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer">
                            <label for="terms" class="text-sm text-gray-600 cursor-pointer">
                                I accept all
                                <a href="{{ route('terms') }}" class="text-emerald-600 hover:underline font-medium">Terms & Conditions</a>,
                                <a href="https://ex-students-sghs.org/refund_and_return_policy" class="text-emerald-600 hover:underline font-medium">Refund Policies</a>, and
                                <a href="https://ex-students-sghs.org/privacy_policy" class="text-emerald-600 hover:underline font-medium">Privacy Policies</a>.
                            </label>
                        </div>
                    </div>
                    
                    {{-- Submit --}}
                    <div class="mt-8">
                        <button type="submit" 
                                class="w-full px-6 py-4 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl text-lg font-bold hover:from-emerald-700 hover:to-teal-700 shadow-lg shadow-emerald-200 transition-all duration-200 flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Proceed to Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.js-example-basic-multiple').select2({
        placeholder: "Select Batch",
        allowClear: true
    });
});
</script>
@endpush
