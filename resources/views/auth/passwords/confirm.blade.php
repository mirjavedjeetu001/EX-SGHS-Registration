@extends('layouts.app')

@section('title')
    Confirm Password
@endsection

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-16 bg-gray-50">
    <div class="w-full max-w-md">
        <div class="card">
            <div class="card-header">
                <h2 class="text-lg font-semibold text-gray-800">Confirm Password</h2>
            </div>
            <div class="card-body">
                <p class="text-gray-600 mb-5">Please confirm your password before continuing.</p>

                <form method="POST" action="{{ route('password.confirm') }}">
                    @csrf
                    <div class="mb-6">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password"
                               class="form-input @error('password') border-red-400 @enderror"
                               required autocomplete="current-password" />
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="submit" class="btn-primary">Confirm Password</button>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">Forgot Password?</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
