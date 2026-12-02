@extends('Home.app')
@section('title') Payment Error @endsection
@section('content')
<div class="min-h-screen bg-gradient-to-br from-red-50 via-white to-orange-50/30 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        {{-- Error Icon --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-gradient-to-br from-red-100 to-orange-100 mb-6 shadow-lg shadow-red-200/50">
                <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Payment Error</h1>
            <p class="text-gray-500">Payment could not be processed</p>
        </div>
        
        {{-- Error Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-red-500 to-orange-500 p-6 text-center text-white">
                <svg class="w-8 h-8 mx-auto mb-2 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h2 class="text-xl font-bold">{{ isset($min_amount) ? 'Minimum Amount Required' : 'Payment Information' }}</h2>
            </div>
            
            <div class="p-6 sm:p-8">
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-red-800 mb-1">{{ $error_title ?? 'Payment Error' }}</p>
                            <p class="text-sm text-red-700">{{ $error_message ?? 'An error occurred during payment processing.' }}</p>
                        </div>
                    </div>
                </div>
                
                @if(isset($min_amount))
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm text-amber-800">
                            <span class="font-semibold">Minimum Amount:</span> 
                            <span class="text-lg font-bold text-amber-900">BDT {{ $min_amount }}</span>
                        </p>
                    </div>
                </div>
                @endif
                
                @if(isset($entered_amount))
                <div class="text-center py-4 border-y border-gray-100 mb-6">
                    <p class="text-sm text-gray-500 mb-1">You entered</p>
                    <p class="text-3xl font-bold text-gray-400 line-through">BDT {{ $entered_amount }}</p>
                </div>
                @endif
                
                <div class="space-y-3">
                    <a href="{{ url()->previous() }}" 
                       class="flex items-center justify-center gap-2 w-full px-6 py-3.5 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 hover:shadow-xl hover:from-indigo-700 hover:to-blue-700 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Try Again
                    </a>
                    
                    <a href="{{ route('home') }}" 
                       class="flex items-center justify-center gap-2 w-full px-6 py-3.5 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Go to Homepage
                    </a>
                </div>
            </div>
        </div>
        
        {{-- Help Text --}}
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-500">
                Need help? Contact us at 
                <a href="mailto:info@ex-students-sghs.org" class="text-indigo-600 hover:text-indigo-700 font-medium">info@ex-students-sghs.org</a>
            </p>
        </div>
    </div>
</div>
@endsection
