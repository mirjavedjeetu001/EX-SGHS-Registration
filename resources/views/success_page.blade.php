<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($type) && $type === 'donation' ? 'Donation Successful' : 'Registration Successful' }} — EX-SGHS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .ticket-bg {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 50%, #115e59 100%) !important;
        }
        .ticket-pattern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.1) 1px, transparent 0);
            background-size: 20px 20px;
            pointer-events: none;
        }
        .ticket-pattern {
            position: relative;
        }
        .dashed-line {
            border-top: 2px dashed rgba(255,255,255,0.4);
        }
        .ticket-hole {
            width: 24px;
            height: 24px;
            background: #f0fdfa;
            border-radius: 50%;
        }
        @keyframes checkmark {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-checkmark {
            animation: checkmark 0.5s ease-out forwards;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-teal-50 via-white to-cyan-50 py-8 px-4">
    <div class="max-w-lg mx-auto">
        {{-- Success Message --}}
        <div class="text-center mb-8 fade-in-up">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-full shadow-lg shadow-teal-200 mb-4 animate-checkmark">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            @if(isset($type) && $type === 'donation')
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Donation Successful!</h1>
            <p class="text-teal-600 font-semibold">Thank you for your generous contribution</p>
            @elseif(isset($type) && $type === 'paid')
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Payment Successful!</h1>
            <p class="text-teal-600 font-semibold">Your registration is confirmed</p>
            @elseif(isset($type) && $type === 'updated')
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Registration Updated!</h1>
            <p class="text-teal-600 font-semibold">Additional guests/donation added successfully</p>
            @if(isset($additional_amount))
            <p class="text-emerald-600 font-medium mt-2">Additional amount paid: ৳{{ number_format($additional_amount) }}</p>
            @endif
            @elseif(isset($type) && $type === 'already_registered')
            <h1 class="text-3xl font-extrabold text-amber-600 mb-2">Already Registered!</h1>
            <p class="text-amber-600 font-semibold">{{ $message ?? 'You already registered for this event' }}</p>
            @elseif(isset($type) && ($type === 'bulk_paid' || $type === 'bulk_free'))
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Bulk Registration Successful!</h1>
            <p class="text-teal-600 font-semibold">{{ $success_count }} members registered</p>
            @elseif(isset($type) && $type === 'idcard_reapply')
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">ID Card Reapply Successful!</h1>
            <p class="text-violet-600 font-semibold">Your new ID card will be generated soon</p>
            @elseif(isset($type) && $type === 'error')
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-red-500 to-rose-500 rounded-full shadow-lg shadow-red-200 mb-4" style="margin-top:-80px;">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold text-red-600 mb-2">Something Went Wrong</h1>
            <p class="text-red-500 font-semibold">{{ $message ?? 'An error occurred. Please contact admin.' }}</p>
            @else
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Registration Successful!</h1>
            <p class="text-teal-600 font-semibold">You're all set!</p>
            @endif
        </div>

        @if(isset($type) && ($type === 'bulk_paid' || $type === 'bulk_free'))
        {{-- Bulk Registration Success --}}
        <div class="fade-in-up delay-1">
            <div class="ticket-bg ticket-pattern rounded-3xl shadow-2xl shadow-teal-300/30 overflow-hidden">
                <div class="p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider font-medium">EX-SGHS</p>
                            <h2 class="text-xl font-bold">Bulk Registration</h2>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1">
                            <span class="text-sm font-semibold">{{ $type === 'bulk_paid' ? 'PAID' : 'FREE' }}</span>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 mb-4">
                        <h3 class="text-lg font-bold mb-1">{{ $event->title }}</h3>
                        <div class="flex items-center text-teal-100 text-sm">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ \Carbon\Carbon::parse($event->from_date)->format('d M Y, h:i A') }}
                        </div>
                    </div>

                    {{-- Bulk Registration Info --}}
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Members Registered</p>
                            <p class="font-semibold text-2xl">{{ $success_count }}</p>
                        </div>
                        @if(isset($total_amount) && $total_amount > 0)
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Total Amount</p>
                            <p class="font-semibold text-2xl">৳{{ number_format($total_amount, 0) }}</p>
                        </div>
                        @endif
                        <div class="col-span-2">
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Registered By</p>
                            <p class="font-semibold">{{ $registered_by }}</p>
                        </div>
                    </div>
                </div>

                {{-- Dashed Separator with Holes --}}
                <div class="relative">
                    <div class="dashed-line mx-6"></div>
                    <div class="absolute -left-3 top-1/2 -translate-y-1/2 ticket-hole"></div>
                    <div class="absolute -right-3 top-1/2 -translate-y-1/2 ticket-hole"></div>
                </div>

                <div class="p-6 pt-4 bg-white/5">
                    <div class="text-center">
                        <svg class="w-12 h-12 text-teal-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-teal-200 text-sm">SMS/Email sent to all registered members</p>
                        <p class="text-white text-xs mt-1">Each member received their individual token</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons for Bulk --}}
        <div class="mt-6 space-y-3 fade-in-up delay-2">
            <a href="{{ url('/events') }}" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-semibold px-6 py-4 rounded-xl shadow-lg shadow-teal-200 transition-all duration-300 transform hover:scale-[1.02]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Back to Events
            </a>
            @if(session('Userlog'))
            <a href="{{ route('user_dashboard') }}" class="w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 font-semibold px-6 py-4 rounded-xl border-2 border-gray-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Go to Dashboard
            </a>
            @else
            <a href="{{ url('/Member-login') }}" class="w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 font-semibold px-6 py-4 rounded-xl border-2 border-gray-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Go to Member Login
            </a>
            @endif
        </div>

        {{-- Info Box --}}
        <div class="mt-6 bg-teal-50 border border-teal-200 rounded-xl p-4 fade-in-up delay-3">
            <div class="flex gap-3">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="font-semibold text-teal-800 mb-1">Bulk Registration Complete</h4>
                    <ul class="text-sm text-teal-700 space-y-1">
                        <li>• Each member has received their individual token via SMS/Email</li>
                        <li>• Members can verify their registration using their phone number</li>
                        <li>• Duplicate registrations were automatically skipped</li>
                    </ul>
                </div>
            </div>
        </div>

        @elseif(isset($registration) && isset($event) && isset($student) && $event->category == 1)
        {{-- Token Receipt Card --}}
        <div id="token-receipt" class="fade-in-up delay-1">
            <div class="ticket-bg ticket-pattern rounded-3xl shadow-2xl shadow-teal-300/30 overflow-hidden">
                {{-- Top Section --}}
                <div class="p-6 pb-4 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider font-medium">EX-SGHS</p>
                            <h2 class="text-xl font-bold">Event Token</h2>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1">
                            <span class="text-sm font-semibold">{{ strtoupper($type) }}</span>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 mb-4">
                        <h3 class="text-lg font-bold mb-1">{{ $event->title }}</h3>
                        <div class="flex items-center text-teal-100 text-sm">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ \Carbon\Carbon::parse($event->from_date)->format('d M Y, h:i A') }}
                        </div>
                        @if($event->place)
                        <div class="flex items-center text-teal-100 text-sm mt-1">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $event->place }}
                        </div>
                        @endif
                    </div>

                    {{-- Attendee Info --}}
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Attendee</p>
                            <p class="font-semibold">{{ $student->FullName }}</p>
                        </div>
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Batch</p>
                            <p class="font-semibold">{{ $student->Batch ?? 'N/A' }}</p>
                        </div>
                        @if($registration->guest_count > 0)
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">{{ $event->guest_label ?? 'Guests' }}</p>
                            <p class="font-semibold">+{{ $registration->guest_count }}</p>
                        </div>
                        @endif
                        @if($registration->total_amount > 0)
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Amount Paid</p>
                            <p class="font-semibold">৳{{ number_format($registration->total_amount, 0) }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Dashed Separator with Holes --}}
                <div class="relative">
                    <div class="dashed-line mx-6"></div>
                    <div class="absolute -left-3 top-1/2 -translate-y-1/2 ticket-hole"></div>
                    <div class="absolute -right-3 top-1/2 -translate-y-1/2 ticket-hole"></div>
                </div>

                {{-- Bottom Section - Token & QR --}}
                <div class="p-6 pt-4 bg-white/5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider mb-1">Your Token</p>
                            <p class="text-3xl font-extrabold text-white tracking-wider">{{ $registration->token }}</p>
                            <p class="text-teal-200 text-xs mt-2">Show this at the venue</p>
                        </div>
                        <div class="bg-white p-2 rounded-xl shadow-lg">
                            {!! QrCode::size(90)->generate(route('verify.token', ['token' => $registration->token])) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="mt-6 space-y-3 fade-in-up delay-2">
            <button onclick="downloadToken()" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-semibold px-6 py-4 rounded-xl shadow-lg shadow-teal-200 transition-all duration-300 transform hover:scale-[1.02]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Download Token
            </button>
            @if(session('Userlog'))
            <a href="{{ route('user_dashboard') }}" class="w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 font-semibold px-6 py-4 rounded-xl border-2 border-gray-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Go to Dashboard
            </a>
            @else
            <a href="{{ url('/Member-login') }}" class="w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 font-semibold px-6 py-4 rounded-xl border-2 border-gray-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Go to Member Login
            </a>
            @endif
        </div>

        {{-- Info Box --}}
        <div class="mt-6 bg-teal-50 border border-teal-200 rounded-xl p-4 fade-in-up delay-3">
            <div class="flex gap-3">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="font-semibold text-teal-800 mb-1">Important Information</h4>
                    <ul class="text-sm text-teal-700 space-y-1">
                        <li>• Your token has been sent to your registered email</li>
                        <li>• Please bring this token or QR code to the event venue</li>
                        <li>• You can also verify your registration using your phone number</li>
                    </ul>
                </div>
            </div>
        </div>
        @elseif(isset($type) && $type === 'donation' && isset($donation))
        {{-- Donation Success Card --}}
        <div class="fade-in-up delay-1">
            <div class="ticket-bg ticket-pattern rounded-3xl shadow-2xl shadow-teal-300/30 overflow-hidden">
                <div class="p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider font-medium">EX-SGHS</p>
                            <h2 class="text-xl font-bold">Donation Receipt</h2>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1">
                            <span class="text-sm font-semibold">PAID</span>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 mb-4">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold">{{ $donation->category ?? 'Donation' }}</h3>
                                <p class="text-teal-200 text-sm">{{ $donation->purpose ?? 'General Contribution' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Donor Info --}}
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Donor Name</p>
                            <p class="font-semibold">{{ $donation->name }}</p>
                        </div>
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Batch</p>
                            <p class="font-semibold">{{ $donation->batch ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Phone</p>
                            <p class="font-semibold">{{ $donation->phone }}</p>
                        </div>
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Amount</p>
                            <p class="font-bold text-2xl">৳{{ number_format($donation->donation_amount, 0) }}</p>
                        </div>
                    </div>
                </div>

                {{-- Dashed Separator with Holes --}}
                <div class="relative">
                    <div class="dashed-line mx-6"></div>
                    <div class="absolute -left-3 top-1/2 -translate-y-1/2 ticket-hole"></div>
                    <div class="absolute -right-3 top-1/2 -translate-y-1/2 ticket-hole"></div>
                </div>

                {{-- Bottom Section --}}
                <div class="p-6 pt-4 bg-white/5 text-white text-center">
                    <p class="text-teal-200 text-sm">Thank you for your generous contribution!</p>
                    <p class="text-xs text-teal-300 mt-1">Receipt sent to your email</p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="mt-6 flex flex-col gap-3 fade-in-up delay-2">
            <a href="{{ url('/donate') }}" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-semibold px-6 py-4 rounded-xl shadow-lg shadow-teal-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                Donate Again
            </a>
            <a href="{{ url('/') }}" class="w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 font-semibold px-6 py-4 rounded-xl border-2 border-gray-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Back to Home
            </a>
        </div>

        @elseif(isset($type) && $type === 'idcard_reapply')
        {{-- ID Card Reapply Success --}}
        <div class="fade-in-up delay-1">
            <div class="bg-gradient-to-br from-violet-600 to-purple-700 rounded-3xl shadow-2xl shadow-violet-300/30 overflow-hidden">
                <div class="p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-violet-200 text-xs uppercase tracking-wider font-medium">EX-SGHS</p>
                            <h2 class="text-xl font-bold">ID Card Reapply</h2>
                        </div>
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                            </svg>
                        </div>
                    </div>
                    
                    @if(isset($student))
                    <div class="bg-white/10 rounded-xl p-4 mb-4">
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <p class="text-violet-200 text-xs">Name</p>
                                <p class="font-semibold">{{ $student->FullName }}</p>
                            </div>
                            <div>
                                <p class="text-violet-200 text-xs">Member ID</p>
                                <p class="font-semibold">{{ $student->UserId }}</p>
                            </div>
                            <div>
                                <p class="text-violet-200 text-xs">Batch</p>
                                <p class="font-semibold">{{ $student->Batch }}</p>
                            </div>
                            <div>
                                <p class="text-violet-200 text-xs">Amount Paid</p>
                                <p class="font-semibold">৳100</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                
                <div class="p-6 pt-4 bg-white/5 text-white text-center">
                    <p class="text-violet-200 text-sm">Your new ID card will be generated by admin.</p>
                    <p class="text-xs text-violet-300 mt-1">Check your profile for updates</p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="mt-6 flex flex-col gap-3 fade-in-up delay-2">
            <a href="{{ route('user_dashboard') }}" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white font-semibold px-6 py-4 rounded-xl shadow-lg shadow-violet-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Go to My Profile
            </a>
            <a href="{{ url('/') }}" class="w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 font-semibold px-6 py-4 rounded-xl border-2 border-gray-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Back to Home
            </a>
        </div>

        @elseif(isset($type) && $type === 'error')
        {{-- Error Message --}}
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center fade-in-up delay-1">
            <p class="text-gray-600 mb-6">
                {{ $message ?? 'Something went wrong. Please contact admin.' }}
            </p>
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold px-8 py-4 rounded-xl shadow-lg transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Back to Home
            </a>
        </div>

        @else
        {{-- Simple Success for General/Non-Event Category --}}
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center fade-in-up delay-1">
            <p class="text-gray-600 mb-6">
                You have been successfully registered{{ isset($event_title) ? ' for <strong class="text-teal-700">'.e($event_title).'</strong>' : '' }}.
            </p>
            @if(session('Userlog'))
            <a href="{{ route('user_dashboard') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-semibold px-8 py-4 rounded-xl shadow-lg shadow-teal-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Go to Dashboard
            </a>
            @else
            <a href="{{ url('/Member-login') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-semibold px-8 py-4 rounded-xl shadow-lg shadow-teal-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Go to Member Login
            </a>
            @endif
        </div>
        @endif
    </div>

    <script>
        function downloadToken() {
            const element = document.getElementById('token-receipt');
            html2canvas(element, {
                scale: 2,
                backgroundColor: '#f0fdfa',
                borderRadius: 24,
                useCORS: true
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'event-token-{{ isset($registration) ? $registration->token : "receipt" }}.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            });
        }
    </script>
</body>
</html>
