@extends('layouts.app')

@section('title')
    Set New Password
@endsection

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-16 bg-gray-50">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-extrabold text-gray-900">Set New Password</h1>
            <p class="text-gray-500 text-sm mt-1">Choose a strong new password</p>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-5">
                        <label for="email" class="form-label">Email Address</label>
                        <input id="email" type="email" name="email"
                               class="form-input @error('email') border-red-400 @enderror"
                               value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus />
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="password" class="form-label">New Password</label>
                        <input id="password" type="password" name="password"
                               class="form-input @error('password') border-red-400 @enderror"
                               required autocomplete="new-password" />
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="password-confirm" class="form-label">Confirm New Password</label>
                        <input id="password-confirm" type="password" name="password_confirmation"
                               class="form-input" required autocomplete="new-password" />
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center">Reset Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
