@extends('Home.app')
@section('title')
    Register for {{ $event->title }}
@endsection

@section('content')
@php
    $now = now();
    // Combine date + time for accurate comparison
    $fromDateTime = $event->from_date->format('Y-m-d') . ' ' . ($event->from_time ?? '00:00:00');
    $toDateTime = $event->to_date->format('Y-m-d') . ' ' . ($event->to_time ?? '23:59:59');
    $eventStart = \Carbon\Carbon::parse($fromDateTime);
    $eventEnd = \Carbon\Carbon::parse($toDateTime);
    $eventStarted = $eventStart <= $now;
    $eventPassed = $eventEnd < $now;
@endphp
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-emerald-50/30 py-8 sm:py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Flash messages --}}
        @if (Session::has('success'))
            <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-2xl p-4 flex items-start gap-3 shadow-sm">
                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-green-800">Success!</p>
                    <p class="text-sm text-green-700">{{ Session::get('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Already Registered - Can Add More --}}
        @php
            // Check both session flash data and controller-passed variables
            $alreadyRegistered = Session::has('already_registered') || (isset($existingReg) && $existingReg);
            $existingToken = Session::get('existing_token') ?? ($existingReg->token ?? null);
            $existingRegistration = Session::get('existing_registration') ?? ($existingReg ?? null);
            $canAddMore = Session::get('can_add_more') ?? ($isAddingMore ?? false);
        @endphp
        @if ($alreadyRegistered)
            <div class="mb-6 bg-gradient-to-r from-emerald-50 to-teal-50 border-2 border-emerald-300 rounded-2xl p-5 shadow-lg">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-emerald-800 text-lg">Already Registered!</p>
                        <p class="text-emerald-700 mt-1">You have already registered for this event.</p>
                        @if($existingToken)
                            <div class="mt-4 bg-white/80 rounded-xl p-4 border border-emerald-200">
                                <p class="text-sm text-gray-600 mb-2">Your registration token:</p>
                                <p class="text-3xl font-extrabold text-indigo-600 tracking-wider font-mono">{{ $existingToken }}</p>
                            </div>
                        @endif
                        @if($canAddMore)
                            <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                                <p class="text-sm text-amber-800 font-semibold">
                                    <svg class="w-5 h-5 inline mr-1 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Want to add more guests or make a donation?
                                </p>
                                <p class="text-xs text-amber-700 mt-1">Scroll down to add additional guests or donation. You will only pay for the additional amount.</p>
                            </div>
                        @endif
                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="{{ route('verify.registration') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                View & Download Token
                            </a>
                            <a href="{{ route('events') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-xl text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                Back to Events
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Already Registered Error (when no add more option) --}}
        @if (Session::has('error') && !Session::has('already_registered'))
            <div class="mb-6 bg-gradient-to-r from-amber-50 to-orange-50 border-2 border-amber-300 rounded-2xl p-5 shadow-lg">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-amber-800 text-lg">Already Registered!</p>
                        <p class="text-amber-700 mt-1">{{ Session::get('error') }}</p>
                        @if(Session::has('existing_token'))
                            <div class="mt-4 bg-white/80 rounded-xl p-4 border border-amber-200">
                                <p class="text-sm text-gray-600 mb-2">Your existing registration token:</p>
                                <p class="text-3xl font-extrabold text-indigo-600 tracking-wider font-mono">{{ Session::get('existing_token') }}</p>
                            </div>
                            <div class="mt-4 flex flex-wrap gap-3">
                                <a href="{{ route('verify.registration') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    View & Download Token
                                </a>
                                <a href="{{ route('events') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-xl text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                    Back to Events
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Event Header Card --}}
        <div class="relative mb-8 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl"></div>
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"30\" height=\"30\" viewBox=\"0 0 30 30\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cpath d=\"M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z\" fill=\"rgba(255,255,255,0.07)\"%3E%3C/path%3E%3C/svg%3E')] opacity-50"></div>
            <div class="relative px-6 py-8 sm:px-8 sm:py-10">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-3 py-1 mb-3">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-400"></span>
                            </span>
                            <span class="text-xs font-semibold text-white/90 uppercase tracking-wider">Event Registration</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-white mb-2">{{ $event->title }}</h1>
                        @if($event->is_payment_required)
                        <p class="text-white/80 text-sm">Registration Fee: <span class="font-bold text-white text-lg">৳{{ number_format($event->registration_fee) }}</span></p>
                        @else
                        <span class="inline-flex items-center gap-1.5 bg-green-400/20 text-green-100 px-3 py-1 rounded-full text-sm font-semibold">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Free Event
                        </span>
                        @endif
                    </div>
                    <a href="{{ route('events') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-sm text-white font-semibold px-5 py-2.5 rounded-xl transition-all duration-200 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        All Events
                    </a>
                </div>
            </div>
        </div>

        @if (!$eventStarted)
        {{-- Registration Not Started Yet --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden p-8 text-center">
            <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-3">Registration Opens Soon</h2>
            <p class="text-gray-600 mb-6">The registration for this event has not started yet. Please come back when registration opens.</p>
            
            <div class="inline-flex flex-col items-center bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-2xl px-8 py-5 mb-6">
                <p class="text-sm text-blue-600 font-semibold mb-2">Registration starts in:</p>
                <div id="startCountdown" class="flex items-center gap-2 text-2xl font-bold text-blue-700"></div>
            </div>
            
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">
                    <strong>Event Start:</strong> {{ $event->from_date->format('d M Y') }}@if($event->from_time), {{ \Carbon\Carbon::parse($event->from_time)->format('h:i A') }}@endif
                </p>
            </div>
            
            <a href="{{ route('events') }}" class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold rounded-xl transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Events
            </a>
        </div>
        
        @push('footer')
        <script>
            function updateStartCountdown() {
                const startDate = new Date('{{ $eventStart->toIso8601String() }}');
                const now = new Date();
                const diff = startDate - now;
                
                if (diff <= 0) {
                    location.reload();
                    return;
                }
                
                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                
                document.getElementById('startCountdown').innerHTML = `
                    <span class="bg-white px-3 py-2 rounded-lg shadow-sm border border-blue-100">${days}d</span>
                    <span class="bg-white px-3 py-2 rounded-lg shadow-sm border border-blue-100">${hours}h</span>
                    <span class="bg-white px-3 py-2 rounded-lg shadow-sm border border-blue-100">${minutes}m</span>
                    <span class="bg-white px-3 py-2 rounded-lg shadow-sm border border-blue-100">${seconds}s</span>
                `;
            }
            updateStartCountdown();
            setInterval(updateStartCountdown, 1000);
        </script>
        @endpush
        
        @elseif ($eventPassed)
        {{-- Event Already Passed --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden p-8 text-center">
            <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-3">Registration Closed</h2>
            <p class="text-gray-600 mb-6">The registration period for this event has ended.</p>
            
            <a href="{{ route('events') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold rounded-xl transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                View Other Events
            </a>
        </div>
        @else
        {{-- Main Registration Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">

            {{-- Step 1: Find Member --}}
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-200">
                        <span class="text-white font-bold">1</span>
                    </div>
                    <div>
                        @if(session('Userlog') && session('student_id') && !session('searching_another_member'))
                        <h2 class="text-lg font-bold text-gray-900">Your Member Account</h2>
                        <p class="text-sm text-gray-500">Logged in - auto-filled from your account</p>
                        @elseif(session('searching_another_member'))
                        <h2 class="text-lg font-bold text-gray-900">Register Another Member</h2>
                        <p class="text-sm text-gray-500">Search by mobile number to register someone else</p>
                        @else
                        <h2 class="text-lg font-bold text-gray-900">Find Your Member Account</h2>
                        <p class="text-sm text-gray-500">Enter your registered mobile number</p>
                        @endif
                    </div>
                </div>

                @if(!session('student_id') || session('searching_another_member'))
                <form action="{{ route('event.register', [$event->id]) }}" method="POST">
                    @csrf
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1 relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <input type="text"
                                   class="w-full pl-12 pr-4 py-3.5 border-2 border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 @error('mobile') border-red-400 @enderror"
                                   id="mobile" name="mobile"
                                   value="{{ old('mobile') }}"
                                   placeholder="01XXXXXXXXX" />
                        </div>
                        <button class="px-8 py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg shadow-blue-200/50 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2" type="submit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            Search
                        </button>
                    </div>
                    @error('mobile')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </form>
                @endif
            </div>

            {{-- Member Found Card --}}
            @if (session('student_id') && session('student_id') > 0 && !session('searching_another_member'))
            <div class="mx-6 sm:mx-8 my-6 bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-2xl p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-green-200">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            @if(session('Userlog'))
                            <h3 class="font-bold text-green-800">Logged In!</h3>
                            <p class="text-sm text-green-600">Your details are auto-filled</p>
                            @else
                            <h3 class="font-bold text-green-800">Member Found!</h3>
                            <p class="text-sm text-green-600">Please verify your details below</p>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('event.register', [$event->id, 'reset' => 1]) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-medium rounded-lg hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Register Another
                    </a>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    @if (session('FilePath'))
                    <div class="flex-shrink-0">
                        <img loading="lazy" src="{{ asset('Uploads/' . session('FilePath')) }}" alt="{{ session('FullName') }}" class="w-20 h-20 rounded-xl object-cover border-2 border-white shadow-md">
                    </div>
                    @endif
                    <div class="grid grid-cols-2 gap-x-6 gap-y-2 flex-1">
                        <div>
                            <p class="text-xs text-green-600 font-medium">Member ID</p>
                            <p class="text-sm font-bold text-green-900">{{ session('UserId') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-green-600 font-medium">Batch</p>
                            <p class="text-sm font-bold text-green-900">{{ session('Batch') }}</p>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <p class="text-xs text-green-600 font-medium">Name</p>
                            <p class="text-sm font-bold text-green-900">{{ session('FullName') }}</p>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <p class="text-xs text-green-600 font-medium">Phone</p>
                            <p class="text-sm font-bold text-green-900">{{ session('PhoneNumber') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Step 2: Registration Details --}}
            @php
                // Use variables defined at top of view (from controller or session flash)
                $existingReg = $existingRegistration ?? null;
                $isAddingMore = $canAddMore ?? false;
            @endphp
            <div class="p-6 sm:p-8 bg-gradient-to-b from-gray-50/50 to-white">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center shadow-lg shadow-purple-200">
                        <span class="text-white font-bold">2</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            @if($isAddingMore)
                                Add Guests or Donation
                            @elseif($event->is_payment_required)
                                Registration Details & Payment
                            @else
                                Complete Registration
                            @endif
                        </h2>
                        <p class="text-sm text-gray-500">
                            @if($isAddingMore)
                                Add more guests or make a donation. You will only pay the additional amount.
                            @else
                                Fill in the details below
                            @endif
                        </p>
                    </div>
                </div>

                <form action="{{ $event->is_payment_required ? route('event.payment', [$event->id]) : route('event.free_register', [$event->id]) }}" method="POST">
                    @csrf
                    <div class="space-y-6">

                        {{-- Existing Registration Info (for add more) --}}
                        @if($isAddingMore && $existingReg)
                        <div class="bg-gradient-to-r from-slate-50 to-gray-50 border-2 border-slate-200 rounded-2xl p-5">
                            <h4 class="font-bold text-slate-700 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Your Current Registration
                            </h4>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                                <div class="bg-white rounded-lg p-3 border border-slate-100">
                                    <p class="text-xs text-slate-400 mb-1">Guests</p>
                                    <p class="font-bold text-slate-700">{{ $existingReg->guest_count ?? 0 }}</p>
                                </div>
                                <div class="bg-white rounded-lg p-3 border border-slate-100">
                                    <p class="text-xs text-slate-400 mb-1">Donation</p>
                                    <p class="font-bold text-slate-700">৳{{ number_format($existingReg->donation_amount ?? 0) }}</p>
                                </div>
                                <div class="bg-white rounded-lg p-3 border border-slate-100">
                                    <p class="text-xs text-slate-400 mb-1">Total Paid</p>
                                    <p class="font-bold text-emerald-600">৳{{ number_format($existingReg->total_amount ?? 0) }}</p>
                                </div>
                                <div class="bg-white rounded-lg p-3 border border-slate-100">
                                    <p class="text-xs text-slate-400 mb-1">Status</p>
                                    <p class="font-bold text-emerald-600">{{ ucfirst($existingReg->payment_status ?? 'paid') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Fee Display --}}
                        @if($event->is_payment_required && !$isAddingMore)
                        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border-2 border-indigo-100 rounded-2xl p-5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-200">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-indigo-600 font-semibold uppercase tracking-wider">Registration Fee</p>
                                        <p class="text-2xl font-bold text-indigo-900">৳<span id="base-fee">{{ number_format($event->registration_fee) }}</span></p>
                                    </div>
                                </div>
                                <input type="hidden" id="registration_fee" name="registration_fee" value="{{ $event->registration_fee }}">
                            </div>
                            </div>
                        </div>
                        @elseif(!$event->is_payment_required && !$isAddingMore)
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-2xl p-5">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-green-200">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-green-800">This is a Free Event!</p>
                                    <p class="text-sm text-green-600">No payment required to register</p>
                                </div>
                            </div>
                        </div>
                        @endif
                        {{-- Hidden input for add-more mode --}}
                        @if($isAddingMore)
                        <input type="hidden" id="registration_fee" name="registration_fee" value="0">
                        @endif

                        {{-- GUEST COUNTER - Event Level Setting --}}
                        @if($event->guest_enabled)
                        <div class="guest-counter-container bg-gradient-to-r from-teal-50 to-cyan-50 border-2 border-teal-200 rounded-2xl p-5 sm:p-6"
                             data-fee-per-guest="{{ $event->guest_fee ?? 0 }}"
                             data-max-guests="{{ $event->max_guests ?? 10 }}"
                             data-base-fee="{{ $isAddingMore ? 0 : ($event->registration_fee ?? 0) }}"
                             data-existing-guests="{{ $existingReg->guest_count ?? 0 }}"
                             data-existing-donation="{{ $existingReg->donation_amount ?? 0 }}"
                             data-is-adding-more="{{ $isAddingMore ? 'true' : 'false' }}">
                            @if($isAddingMore)
                            <div class="mb-4 p-3 bg-amber-100 border border-amber-300 rounded-lg">
                                <p class="text-xs text-amber-800 font-semibold">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    You currently have {{ $existingReg->guest_count ?? 0 }} guest(s). Add more below if needed. You will only pay for additional guests.
                                </p>
                            </div>
                            @endif
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-500 to-cyan-600 flex items-center justify-center shadow-lg shadow-teal-200">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-teal-800">{{ $isAddingMore ? 'Total Guests (including existing)' : ($event->guest_label ?? 'Extra Guests') }}</h4>
                                    <p class="text-xs text-teal-600">৳{{ number_format($event->guest_fee ?? 0) }} per guest</p>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <button type="button" class="guest-dec w-14 h-14 rounded-xl bg-white border-2 border-teal-300 hover:bg-teal-100 hover:border-teal-400 text-teal-700 font-bold text-2xl flex items-center justify-center transition-all shadow-md active:scale-95">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"/></svg>
                                    </button>
                                    <div class="text-center">
                                        <input type="number" 
                                               class="w-24 h-16 text-center text-3xl font-bold text-teal-800 bg-white border-2 border-teal-200 rounded-xl focus:border-teal-400 focus:ring-4 focus:ring-teal-100" 
                                               id="guest_count" 
                                               name="guest_count"
                                               value="{{ old('guest_count', $existingReg->guest_count ?? 0) }}"
                                               min="{{ $existingReg->guest_count ?? 0 }}" 
                                               max="{{ $event->max_guests ?? 10 }}" 
                                               readonly>
                                        <p class="text-xs text-teal-600 mt-1 font-medium">{{ $isAddingMore ? 'total persons' : 'persons' }}</p>
                                    </div>
                                    <button type="button" class="guest-inc w-14 h-14 rounded-xl bg-white border-2 border-teal-300 hover:bg-teal-100 hover:border-teal-400 text-teal-700 font-bold text-2xl flex items-center justify-center transition-all shadow-md active:scale-95">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                    </button>
                                </div>
                                <div class="text-center sm:text-right bg-white/60 rounded-xl px-5 py-3">
                                    <p class="text-xs text-teal-600 font-medium mb-1">{{ $isAddingMore ? 'Additional Guest Fee' : 'Guest Fee' }}</p>
                                    <p class="text-2xl font-bold text-teal-800">৳<span id="guest-fee-display">0</span></p>
                                </div>
                            </div>

                            <div class="mt-5 pt-5 border-t-2 border-teal-200 flex items-center justify-between bg-white/50 rounded-xl px-5 py-3">
                                <span class="text-sm font-semibold text-teal-700">{{ $isAddingMore ? 'Additional Amount to Pay' : 'Total Registration Fee' }}</span>
                                <span class="text-2xl font-bold text-teal-900">৳<span id="total-fee-display">{{ $isAddingMore ? 0 : number_format($event->registration_fee ?? 0) }}</span></span>
                            </div>
                        </div>
                        @endif

                        {{-- DONATION SECTION - Optional --}}
                        @if($event->donation_enabled)
                        <div class="donation-container bg-gradient-to-r from-emerald-50 to-green-50 border-2 border-emerald-200 rounded-2xl p-5 sm:p-6"
                             data-base-fee="{{ $event->registration_fee ?? 0 }}"
                             data-guest-fee-per="{{ $event->guest_fee ?? 0 }}">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center shadow-lg shadow-emerald-200">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-emerald-800">{{ $event->donation_title ?? 'Support Our Cause' }}</h4>
                                    <p class="text-xs text-emerald-600">Optional contribution (enter any amount)</p>
                                </div>
                            </div>

                            @if($isAddingMore && ($existingReg->donation_amount ?? 0) > 0)
                            <div class="mb-4 p-3 bg-emerald-100 border border-emerald-300 rounded-lg">
                                <p class="text-xs text-emerald-800 font-semibold">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    You have already donated ৳{{ number_format($existingReg->donation_amount ?? 0) }}. Enter a higher amount below to increase your donation.
                                </p>
                            </div>
                            @endif

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex-1">
                                    <div class="relative">
                                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-2xl font-bold text-emerald-400">৳</span>
                                        <input type="number" 
                                               class="w-full pl-12 pr-4 py-4 text-2xl font-bold text-emerald-800 bg-white border-2 border-emerald-200 rounded-xl focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100 transition-all placeholder-emerald-300" 
                                               id="donation_amount" 
                                               name="donation_amount"
                                               value="{{ old('donation_amount', $isAddingMore ? ($existingReg->donation_amount ?? 0) : 0) }}"
                                               min="{{ $isAddingMore ? ($existingReg->donation_amount ?? 0) : 0 }}" 
                                               step="1"
                                               placeholder="0">
                                    </div>
                                    <p class="text-xs text-emerald-600 mt-2 font-medium">Your generous donation helps support our community programs.</p>
                                </div>
                            </div>

                            @if($event->is_payment_required || $event->guest_enabled)
                            <div class="mt-5 pt-5 border-t-2 border-emerald-200 flex items-center justify-between bg-white/50 rounded-xl px-5 py-3">
                                <span class="text-sm font-semibold text-emerald-700">Grand Total (with donation)</span>
                                <span class="text-2xl font-bold text-emerald-900">৳<span id="grand-total-display">{{ number_format($event->registration_fee ?? 0) }}</span></span>
                            </div>
                            @endif
                        </div>
                        @endif

                        {{-- Dynamic Custom Fields --}}
                        @if($event->activeFields && $event->activeFields->count() > 0)
                        <div class="bg-gradient-to-r from-amber-50 to-orange-50 border-2 border-amber-200 rounded-2xl p-5 sm:p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-lg shadow-amber-200">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-amber-800">Additional Information</h4>
                                    <p class="text-xs text-amber-600">Please fill in all required fields</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                            @foreach($event->activeFields as $field)
                            <div class="bg-white/60 rounded-xl p-4">
                                <label class="block text-sm font-semibold text-amber-800 mb-2" for="cf_{{ $field->id }}">
                                    {{ $field->label }}
                                    @if($field->is_required)<span class="text-red-500 ml-0.5">*</span>@endif
                                </label>

                                @switch($field->type)
                                    @case('text')
                                    @case('number')
                                    @case('email')
                                    @case('date')
                                        <input type="{{ $field->type }}" 
                                               class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl text-gray-900 placeholder-amber-400 focus:border-amber-400 focus:ring-4 focus:ring-amber-100 transition-all" 
                                               id="cf_{{ $field->id }}" 
                                               name="custom_fields[{{ $field->id }}]"
                                               value="{{ session('custom_fields.' . $field->id, old('custom_fields.' . $field->id)) }}"
                                               placeholder="{{ $field->placeholder }}"
                                               {{ $field->is_required ? 'required' : '' }}>
                                        @break

                                    @case('textarea')
                                        <textarea class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl text-gray-900 placeholder-amber-400 focus:border-amber-400 focus:ring-4 focus:ring-amber-100 transition-all" 
                                                  id="cf_{{ $field->id }}" 
                                                  name="custom_fields[{{ $field->id }}]"
                                                  placeholder="{{ $field->placeholder }}"
                                                  rows="3"
                                                  {{ $field->is_required ? 'required' : '' }}>{{ session('custom_fields.' . $field->id, old('custom_fields.' . $field->id)) }}</textarea>
                                        @break

                                    @case('select')
                                        <select class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl text-gray-900 focus:border-amber-400 focus:ring-4 focus:ring-amber-100 transition-all" 
                                                id="cf_{{ $field->id }}" 
                                                name="custom_fields[{{ $field->id }}]"
                                                {{ $field->is_required ? 'required' : '' }}>
                                            <option value="">Select {{ $field->label }}</option>
                                            @foreach($field->options ?? [] as $opt)
                                                <option value="{{ $opt }}" {{ session('custom_fields.' . $field->id) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                        @break

                                    @case('radio')
                                        <div class="flex flex-wrap gap-3 mt-1">
                                            @foreach($field->options ?? [] as $opt)
                                            <label class="flex items-center gap-2 bg-white px-4 py-2.5 rounded-xl border-2 border-amber-200 cursor-pointer hover:border-amber-400 transition-colors">
                                                <input type="radio" 
                                                       name="custom_fields[{{ $field->id }}]" 
                                                       value="{{ $opt }}"
                                                       {{ session('custom_fields.' . $field->id) == $opt ? 'checked' : '' }}
                                                       class="text-amber-600 focus:ring-amber-500"
                                                       {{ $field->is_required ? 'required' : '' }}>
                                                <span class="text-sm font-medium text-gray-700">{{ $opt }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                        @break

                                    @case('checkbox')
                                        <div class="flex flex-wrap gap-3 mt-1">
                                            @foreach($field->options ?? [] as $opt)
                                            <label class="flex items-center gap-2 bg-white px-4 py-2.5 rounded-xl border-2 border-amber-200 cursor-pointer hover:border-amber-400 transition-colors">
                                                <input type="checkbox" 
                                                       name="custom_fields[{{ $field->id }}][]" 
                                                       value="{{ $opt }}"
                                                       class="rounded text-amber-600 focus:ring-amber-500">
                                                <span class="text-sm font-medium text-gray-700">{{ $opt }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                        @break

                                    @case('file')
                                        <input type="file" 
                                               class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl text-gray-700 focus:border-amber-400 focus:ring-4 focus:ring-amber-100 transition-all file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-100 file:text-amber-700 hover:file:bg-amber-200" 
                                               id="cf_{{ $field->id }}" 
                                               name="custom_fields[{{ $field->id }}]"
                                               {{ $field->is_required ? 'required' : '' }}>
                                        @break
                                @endswitch
                            </div>
                            @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- Submit Section --}}
                        @if (session('student_id'))
                            <input type="hidden" name="student_id" value="{{ session('student_id') }}">
                            <input type="hidden" name="remark" id="remarkid">
                            
                            <div class="pt-4">
                                @if($event->is_payment_required)
                                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 text-white rounded-2xl font-bold text-base shadow-xl shadow-purple-200/50 hover:shadow-2xl hover:-translate-y-0.5 transition-all duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    Proceed to Payment
                                </button>
                                @else
                                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-2xl font-bold text-base shadow-xl shadow-green-200/50 hover:shadow-2xl hover:-translate-y-0.5 transition-all duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Complete Registration
                                </button>
                                @endif
                            </div>
                        @else
                            <div class="bg-gradient-to-r from-amber-50 to-orange-50 border-2 border-amber-200 rounded-2xl p-5 flex items-center gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-amber-800">Search Required</p>
                                    <p class="text-sm text-amber-700">Please search and verify your member account above before proceeding.</p>
                                </div>
                            </div>
                        @endif

                    </div>
                </form>
            </div>

        </div>
        @endif

        {{-- Help Footer --}}
        <div class="mt-8 text-center">
            <p class="text-sm text-gray-500">
                Need help? Contact us at <a href="tel:01811480222" class="font-semibold text-indigo-600 hover:text-indigo-700">01811480222</a>
            </p>
        </div>

    </div>
</div>
@endsection

@push('footer')
<script>
$(document).ready(function() {
    const container = $('.guest-counter-container');
    const donationContainer = $('.donation-container');
    const donationInput = $('#donation_amount');
    const grandTotalDisplay = $('#grand-total-display');
    
    // Get base fee from either container
    let baseFee = 0;
    let feePerGuest = 0;
    let maxGuests = 10;
    let existingGuests = 0;
    let existingDonation = 0;
    let isAddingMore = false;
    
    if (container.length) {
        baseFee = parseFloat(container.data('base-fee')) || 0;
        feePerGuest = parseFloat(container.data('fee-per-guest')) || 0;
        maxGuests = parseInt(container.data('max-guests')) || 10;
        existingGuests = parseInt(container.data('existing-guests')) || 0;
        existingDonation = parseFloat(container.data('existing-donation')) || 0;
        // jQuery .data() auto-converts "true"/"false" to boolean, so check both
        isAddingMore = container.data('is-adding-more') === true || container.data('is-adding-more') === 'true';
    } else if (donationContainer.length) {
        baseFee = parseFloat(donationContainer.data('base-fee')) || 0;
        feePerGuest = parseFloat(donationContainer.data('guest-fee-per')) || 0;
    }
    
    const guestInput = $('#guest_count');
    const guestFeeDisplay = $('#guest-fee-display');
    const totalFeeDisplay = $('#total-fee-display');
    const feeInput = $('#registration_fee');
    
    function updateFees() {
        const guestCount = guestInput.length ? (parseInt(guestInput.val()) || 0) : 0;
        
        // For "add more" mode, calculate only additional guests
        const additionalGuests = isAddingMore ? Math.max(0, guestCount - existingGuests) : guestCount;
        const guestFee = additionalGuests * feePerGuest;
        
        const donationAmount = donationInput.length ? (parseFloat(donationInput.val()) || 0) : 0;
        // For "add more" mode, calculate only additional donation
        const additionalDonation = isAddingMore ? Math.max(0, donationAmount - existingDonation) : donationAmount;
        
        const subtotal = baseFee + guestFee;
        const grandTotal = subtotal + additionalDonation;
        
        // Update guest fee display (show only additional)
        if (guestFeeDisplay.length) {
            guestFeeDisplay.text(guestFee.toLocaleString());
        }
        
        // Update subtotal (registration + guest fee)
        if (totalFeeDisplay.length) {
            totalFeeDisplay.text(subtotal.toLocaleString());
        }
        
        // Update grand total (including donation)
        if (grandTotalDisplay.length) {
            grandTotalDisplay.text(grandTotal.toLocaleString());
        }
        
        // Update hidden fee input for payment (only additional amount)
        if (feeInput.length) {
            feeInput.val(grandTotal);
        }
        
        // Update remark for payment gateway
        let remarks = [];
        if (guestCount > 0) {
            remarks.push('Extra Guests: ' + guestCount);
        }
        if (donationAmount > 0) {
            remarks.push('Donation: ৳' + donationAmount);
        }
        if (isAddingMore) {
            remarks.push('(Update to existing registration)');
        }
        $('#remarkid').val(remarks.join(', '));
    }
    
    if (container.length) {
        // Guest increment
        container.on('click', '.guest-inc', function(e) {
            e.preventDefault();
            let val = parseInt(guestInput.val()) || 0;
            if (val < maxGuests) {
                guestInput.val(val + 1);
                updateFees();
            }
        });
        
        // Guest decrement
        container.on('click', '.guest-dec', function(e) {
            e.preventDefault();
            let val = parseInt(guestInput.val()) || 0;
            // Don't allow going below existing guests in add more mode
            let minVal = isAddingMore ? existingGuests : 0;
            if (val > minVal) {
                guestInput.val(val - 1);
                updateFees();
            }
        });
    }
    
    // Donation input change handler
    if (donationInput.length) {
        donationInput.on('input change', function() {
            let val = parseFloat($(this).val()) || 0;
            // For add-more mode, don't allow going below existing donation
            let minDonation = isAddingMore ? existingDonation : 0;
            if (val < minDonation) {
                $(this).val(minDonation);
            }
            updateFees();
        });
    }
    
    // Initialize
    updateFees();
});
</script>
@endpush
