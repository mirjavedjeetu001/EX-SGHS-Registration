@extends('layouts.app')

@section('title')
    Reset Password
@endsection

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-16 bg-gray-50">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-extrabold text-gray-900">Reset Password</h1>
            <p class="text-gray-500 text-sm mt-1">Enter your email to receive a reset link</p>
        </div>

        <div class="card">
            <div class="card-body">
                @if (session('status'))
                    <div class="alert-success mb-5">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-6">
                        <label for="email" class="form-label">Email Address</label>
                        <input id="email" type="email" name="email"
                               class="form-input @error('email') border-red-400 @enderror"
                               value="{{ old('email') }}" required autocomplete="email" autofocus />
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn-primary w-full justify-center">
                        Send Password Reset Link
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            Remember your password?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">Login</a>
        </p>
    </div>
</div>
@endsection
