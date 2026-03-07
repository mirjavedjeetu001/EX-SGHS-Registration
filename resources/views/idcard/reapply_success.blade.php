@extends('Home.app')
@section('title', 'ID Card Application Submitted')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-emerald-50/30 py-8 sm:py-12">
    <div class="max-w-xl mx-auto px-4 sm:px-6">

        {{-- Success Card --}}
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            
            {{-- Header --}}
            <div class="relative px-6 py-10 text-center" style="background: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);">
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full blur-3xl" style="background: rgba(255,255,255,0.15);"></div>
                </div>
                <div class="relative">
                    {{-- Success Animation --}}
                    <div class="w-20 h-20 mx-auto rounded-full bg-white/20 backdrop-blur flex items-center justify-center mb-4 animate-bounce">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-white mb-2">Application Submitted!</h1>
                    <p class="text-emerald-100 text-sm">Your ID card reapply request has been received</p>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                @if($application)
                    {{-- Application Details --}}
                    <div class="mb-6 p-5 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Application Details
                        </h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between py-2 border-b border-gray-200">
                                <span class="text-gray-600">Application ID:</span>
                                <span class="font-mono font-medium text-violet-600">#{{ $application->id }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-200">
                                <span class="text-gray-600">Order ID:</span>
                                <span class="font-mono text-xs text-gray-700">{{ $application->order_id }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-200">
                                <span class="text-gray-600">Name:</span>
                                <span class="font-medium text-gray-800">{{ $application->name }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-200">
                                <span class="text-gray-600">Member ID:</span>
                                <span class="font-medium text-violet-600">{{ $application->user_id }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-200">
                                <span class="text-gray-600">Amount Paid:</span>
                                <span class="font-bold text-emerald-600">৳{{ number_format($application->amount) }}</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">Status:</span>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                                    Processing
                                </span>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- What's Next --}}
                <div class="mb-6">
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        What Happens Next?
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3 p-3 bg-violet-50 rounded-xl">
                            <div class="w-6 h-6 rounded-full bg-violet-500 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">1</div>
                            <div>
                                <p class="font-medium text-gray-800 text-sm">Admin Review</p>
                                <p class="text-xs text-gray-600">Our team will review your application within 24-48 hours.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-violet-50 rounded-xl">
                            <div class="w-6 h-6 rounded-full bg-violet-500 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">2</div>
                            <div>
                                <p class="font-medium text-gray-800 text-sm">ID Card Generation</p>
                                <p class="text-xs text-gray-600">Once approved, your new ID card will be generated.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-violet-50 rounded-xl">
                            <div class="w-6 h-6 rounded-full bg-violet-500 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">3</div>
                            <div>
                                <p class="font-medium text-gray-800 text-sm">SMS Notification</p>
                                <p class="text-xs text-gray-600">You'll receive an SMS when your ID card is ready.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-emerald-50 rounded-xl">
                            <div class="w-6 h-6 rounded-full bg-emerald-500 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">4</div>
                            <div>
                                <p class="font-medium text-gray-800 text-sm">Download ID Card</p>
                                <p class="text-xs text-gray-600">Login to your profile to download your new ID card.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SMS Notice --}}
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl mb-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        <div>
                            <p class="font-medium text-blue-800 text-sm">Confirmation SMS Sent</p>
                            <p class="text-xs text-blue-700 mt-1">A confirmation SMS has been sent to your registered phone number.</p>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="space-y-3">
                    <a href="{{ url('/') }}" class="w-full py-3 px-4 bg-gradient-to-r from-violet-600 to-violet-700 hover:from-violet-700 hover:to-violet-800 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg shadow-violet-500/25 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Back to Home
                    </a>
                    
                    @if(session()->has('Userlog'))
                        <a href="{{ route('studentProfile', session()->get('Userlog')) }}" class="w-full py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Go to My Profile
                        </a>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
