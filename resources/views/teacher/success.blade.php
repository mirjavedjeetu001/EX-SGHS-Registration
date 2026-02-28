@extends('Home.app')
@section('title')
    Registration Successful — Teacher
@endsection

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-16">
    <div class="max-w-md w-full text-center">
        <div class="card p-10">
            {{-- Success icon --}}
            <div class="flex justify-center mb-6">
                <div class="w-24 h-24 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>

            <h1 class="text-3xl font-extrabold text-gray-900 mb-3">Registration Successful!</h1>
            <p class="text-gray-500 text-base mb-8 leading-relaxed">
                Thank you for registering as a teacher of SGHS.<br/>
                We'll review your information and be in touch shortly.
            </p>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ url('/') }}" class="btn-primary inline-flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Back to Home
                </a>
                <a href="{{ route('public_teacher') }}" class="btn-secondary inline-flex items-center justify-center gap-2">
                    View Teacher List
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
