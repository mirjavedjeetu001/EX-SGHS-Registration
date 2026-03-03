@extends('Home.app')
@section('title') Forgot Password @endsection
@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-blue-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        @if(session('success'))
        <div class="alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if(session('fail'))
        <div class="alert-error mb-4">{{ session('fail') }}</div>
        @endif

        <div class="card shadow-2xl">
            <div class="card-header text-center py-8 bg-gradient-to-r from-indigo-600 to-blue-600 rounded-t-xl">
                <div class="flex justify-center mb-3">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg">
                        <svg class="w-9 h-9 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-white">Reset Password</h1>
                <p class="text-indigo-200 text-sm mt-1">Enter your phone number to reset</p>
            </div>
            <div class="card-body p-8">
                <form id="my_form" enctype="multipart/form-data" action="{{ url('ForgotPassword') }}" method="post">
                    @csrf
                    <div class="mb-6">
                        <label for="PhoneNumber" class="form-label">Phone Number</label>
                        <input type="text" id="PhoneNumber" name="PhoneNumber" class="form-input" placeholder="e.g. 01811480222">
                        @error('PhoneNumber') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn-primary w-full py-3 text-base font-semibold">Send Reset Link</button>
                </form>
            </div>
            <div class="px-8 pb-6 text-center border-t border-gray-100">
                <a href="{{ url('Member-login') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">&larr; Back to Login</a>
            </div>
        </div>
    </div>
</div>
@endsection
