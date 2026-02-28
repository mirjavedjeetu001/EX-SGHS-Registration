@extends('layouts.app')

@section('title')
    Verify Email
@endsection

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-16 bg-gray-50">
    <div class="w-full max-w-lg">
        <div class="card">
            <div class="card-header">
                <h2 class="text-lg font-semibold text-gray-800">Verify Your Email Address</h2>
            </div>
            <div class="card-body">
                @if (session('resent'))
                    <div class="alert-success mb-4">
                        A fresh verification link has been sent to your email address.
                    </div>
                @endif

                <p class="text-gray-600 mb-4">
                    Before proceeding, please check your email for a verification link.
                </p>
                <p class="text-gray-600">
                    If you did not receive the email,
                    <form class="inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="text-blue-600 hover:underline font-medium bg-transparent border-none p-0 cursor-pointer">
                            click here to request another
                        </button>.
                    </form>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
