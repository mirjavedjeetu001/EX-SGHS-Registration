@extends('Home.app')
@section('title') Donation & Sponsorship — EX-SGHS @endsection
@section('content')
@include('StudentRegistration._member_nav')

<div class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-teal-50/30 py-8 sm:py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Header Card --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 mb-5 shadow-xl shadow-emerald-200">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Donation & Sponsorship</h1>
            <p class="text-gray-500 max-w-md mx-auto">Support EX-SGHS community initiatives and make a difference</p>
        </div>
        
        {{-- Main Form Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            
            {{-- Donor Info Header --}}
            <div class="bg-gradient-to-r from-emerald-600 via-green-600 to-teal-600 p-6 sm:p-8 text-white">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-2xl font-bold shadow-lg">
                        {{ strtoupper(substr($loginginfo->FullName, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-emerald-100 text-sm font-medium mb-0.5">Donating as</p>
                        <h2 class="text-xl font-bold">{{ $loginginfo->FullName }}</h2>
                        <div class="flex items-center gap-3 mt-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-white/20 backdrop-blur-sm rounded-lg text-xs font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Batch {{ $loginginfo->Batch }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-white/20 backdrop-blur-sm rounded-lg text-xs font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                {{ $loginginfo->PhoneNumber }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Form Body --}}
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

                <form id="my_form" enctype="multipart/form-data" action="{{ route('donation_submit') }}" method="post" x-data="{ amount: '', category: '' }">
                    @csrf
                    <input type="hidden" name="Batch"       value="{{ $loginginfo->Batch }}">
                    <input type="hidden" name="FullName"    value="{{ $loginginfo->FullName }}">
                    <input type="hidden" name="PhoneNumber" value="{{ $loginginfo->PhoneNumber }}">
                    <input type="hidden" name="Email"       value="{{ $loginginfo->Email }}">

                    <div class="space-y-6">
                        {{-- Category Selection --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Select Donation Category <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-1 gap-3">
                                <label class="relative flex cursor-pointer rounded-xl border border-gray-200 bg-white p-4 hover:border-emerald-400 hover:bg-emerald-50/30 transition-all duration-200"
                                       :class="category === 'EX-SGHS Charity' ? 'border-emerald-500 bg-emerald-50 ring-2 ring-emerald-500/20' : ''">
                                    <input type="radio" name="Category" value="EX-SGHS Charity" x-model="category" class="sr-only" required>
                                    <div class="flex items-center gap-4 w-full">
                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center shadow-lg shadow-emerald-200">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-semibold text-gray-900">EX-SGHS Charity</p>
                                            <p class="text-xs text-gray-500">Support welfare activities</p>
                                        </div>
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center"
                                             :class="category === 'EX-SGHS Charity' ? 'border-emerald-500 bg-emerald-500' : 'border-gray-300'">
                                            <svg x-show="category === 'EX-SGHS Charity'" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                </label>
                                
                                <label class="relative flex cursor-pointer rounded-xl border border-gray-200 bg-white p-4 hover:border-amber-400 hover:bg-amber-50/30 transition-all duration-200"
                                       :class="category === 'Diamond Jubilee Program' ? 'border-amber-500 bg-amber-50 ring-2 ring-amber-500/20' : ''">
                                    <input type="radio" name="Category" value="Diamond Jubilee Program" x-model="category" class="sr-only">
                                    <div class="flex items-center gap-4 w-full">
                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center shadow-lg shadow-amber-200">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-semibold text-gray-900">Diamond Jubilee Program</p>
                                            <p class="text-xs text-gray-500">75th year celebration</p>
                                        </div>
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center"
                                             :class="category === 'Diamond Jubilee Program' ? 'border-amber-500 bg-amber-500' : 'border-gray-300'">
                                            <svg x-show="category === 'Diamond Jubilee Program'" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                </label>
                                
                                <label class="relative flex cursor-pointer rounded-xl border border-gray-200 bg-white p-4 hover:border-blue-400 hover:bg-blue-50/30 transition-all duration-200"
                                       :class="category === 'Others' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-500/20' : ''">
                                    <input type="radio" name="Category" value="Others" x-model="category" class="sr-only">
                                    <div class="flex items-center gap-4 w-full">
                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center shadow-lg shadow-blue-200">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-semibold text-gray-900">Others</p>
                                            <p class="text-xs text-gray-500">General contribution</p>
                                        </div>
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center"
                                             :class="category === 'Others' ? 'border-blue-500 bg-blue-500' : 'border-gray-300'">
                                            <svg x-show="category === 'Others'" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        {{-- Amount Input --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Donation Amount (BDT) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xl font-bold text-gray-400">৳</span>
                                <input type="number" name="Amount" id="Amount" x-model="amount"
                                       class="w-full pl-10 pr-4 py-4 text-xl font-semibold bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all" 
                                       placeholder="Enter amount" required>
                            </div>
                            {{-- Quick Amount Buttons --}}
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
                                <button type="button" @click="amount = 10000" 
                                        :class="amount == 10000 ? 'bg-emerald-100 text-emerald-700 border-emerald-300' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100'"
                                        class="px-4 py-2 rounded-lg text-sm font-medium border transition-colors">৳10,000</button>
                            </div>
                        </div>
                        
                        {{-- Remarks --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Remarks <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <textarea name="remarks" id="remarks" rows="3"
                                      class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all resize-none"
                                      placeholder="Any special message or notes...">{{ old('Remarks') }}</textarea>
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
                    
                    {{-- Submit Button --}}
                    <div class="mt-8">
                        <button type="submit" 
                                class="w-full px-6 py-4 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl text-lg font-bold hover:from-emerald-700 hover:to-teal-700 shadow-lg shadow-emerald-200 transition-all duration-200 flex items-center justify-center gap-3 group">
                            <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Proceed to Payment
                        </button>
                    </div>
                </form>
                
                {{-- Payment Methods --}}
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <p class="text-center text-xs text-gray-500 mb-3">Secure Payment Methods</p>
                    <div class="flex items-center justify-center gap-3 opacity-60">
                        <img loading="lazy" src="https://www.sslcommerz.com/wp-content/uploads/2019/11/footer_brand1.png" alt="bKash" class="h-6">
                        <img loading="lazy" src="https://www.sslcommerz.com/wp-content/uploads/2019/11/footer_brand2.png" alt="Nagad" class="h-6">
                        <img loading="lazy" src="https://www.sslcommerz.com/wp-content/uploads/2019/11/footer_brand3.png" alt="Visa" class="h-6">
                        <img loading="lazy" src="https://www.sslcommerz.com/wp-content/uploads/2019/11/footer_brand4.png" alt="Mastercard" class="h-6">
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Trust Badges --}}
        <div class="mt-8 grid grid-cols-3 gap-4">
            <div class="text-center p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 mx-auto mb-2 rounded-full bg-emerald-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <p class="text-xs font-medium text-gray-700">Secure</p>
            </div>
            <div class="text-center p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 mx-auto mb-2 rounded-full bg-blue-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p class="text-xs font-medium text-gray-700">Receipt</p>
            </div>
            <div class="text-center p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 mx-auto mb-2 rounded-full bg-purple-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs font-medium text-gray-700">Instant</p>
            </div>
        </div>
    </div>
</div>
@endsection
