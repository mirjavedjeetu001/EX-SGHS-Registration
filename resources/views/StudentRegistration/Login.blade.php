@extends('Home.app')
@section('title') Login @endsection
@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-blue-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        {{-- Alerts --}}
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-white tracking-wide">EX-SGHS Portal</h1>
                <p class="text-indigo-200 text-sm mt-1">Sign in to your account</p>
            </div>
            <div class="card-body p-8">
                <form id="my_form" enctype="multipart/form-data" action="{{ route('user_check') }}" method="post">
                    @csrf
                    <div class="mb-5">
                        <label for="PhoneNumber" class="form-label">Phone Number</label>
                        <input type="text" id="PhoneNumber" name="PhoneNumber" class="form-input" placeholder="e.g. 01811480222" value="{{ old('PhoneNumber') }}">
                        @error('PhoneNumber') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-6">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password">
                        @error('password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn-primary w-full py-3 text-base font-semibold">Sign In</button>
                </form>
            </div>
            <div class="px-8 pb-6 text-center border-t border-gray-100">
                <a href="{{ url('ForgotPasswordView') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">Forgot Password?</a>
                <span class="mx-2 text-gray-300">|</span>
                <a href="{{ url('data_entry') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">Register as Member</a>
            </div>
        </div>
    </div>
</div>
@endsection
