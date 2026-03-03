@extends('Home.app')
@section('title')
    Admin Login
@endsection

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md">

        {{-- Logo / heading --}}
        <div class="text-center mb-8">
            <span class="inline-flex items-center justify-center h-20 w-20 rounded-full bg-primary-900 shadow-lg mx-auto mb-4">
                <img loading="lazy" src="{{ asset('Uploads/Banner/1704208549.png') }}"
                     alt="EX-SGHS" class="h-16 w-16 object-contain" />
            </span>
            <h1 class="text-2xl font-extrabold text-gray-900">Admin Login</h1>
            <p class="text-gray-500 text-sm mt-1">EX-SGHS Administration System</p>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-5">
                        <label for="email" class="form-label">Email Address</label>
                        <input id="email" type="email" name="email"
                               class="form-input @error('email') border-red-400 @enderror"
                               value="{{ old('email') }}" required autocomplete="email" autofocus />
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-5">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password"
                               class="form-input @error('password') border-red-400 @enderror"
                               required autocomplete="current-password" />
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-600">
                            <input type="checkbox" name="remember" id="remember"
                                   class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                   {{ old('remember') ? 'checked' : '' }}>
                            Remember Me
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                Forgot Password?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center">
                        Login
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            <a href="{{ url('/') }}" class="text-blue-600 hover:underline">← Back to Home</a>
        </p>
    </div>
</div>
@endsection
