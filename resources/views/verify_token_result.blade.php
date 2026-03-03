<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Token Verification — EX-SGHS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .ticket-bg {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 50%, #115e59 100%);
        }
        .ticket-pattern {
            background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.1) 1px, transparent 0);
            background-size: 20px 20px;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-teal-50 via-white to-cyan-50 py-8 px-4">
    <div class="max-w-md mx-auto">
        @if($valid)
        {{-- Valid Token --}}
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-full shadow-lg shadow-teal-200 mb-4 pulse-animation">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-gray-900 mb-1">Token Verified!</h1>
            <p class="text-teal-600 font-semibold">Registration is valid</p>
        </div>

        <div class="ticket-bg ticket-pattern rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-teal-200 text-xs uppercase tracking-wider font-medium">EX-SGHS Alumni</p>
                        <h2 class="text-xl font-bold">Event Registration</h2>
                    </div>
                    <div class="bg-green-500/30 backdrop-blur-sm border border-green-400/50 rounded-full px-3 py-1">
                        <span class="text-sm font-semibold text-green-100">✓ Valid</span>
                    </div>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 mb-4">
                    <h3 class="text-lg font-bold mb-1">{{ $event->title }}</h3>
                    @if($event->from_date)
                    <div class="flex items-center text-teal-100 text-sm">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ \Carbon\Carbon::parse($event->from_date)->format('d M Y, h:i A') }}
                    </div>
                    @endif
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

                {{-- Attendee Details --}}
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center text-white font-bold text-lg">
                            {{ strtoupper(substr($student->FullName ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-bold text-lg">{{ $student->FullName }}</p>
                            <p class="text-teal-200 text-sm">{{ $student->PhoneNumber }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-3 border-t border-white/20">
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Batch</p>
                            <p class="font-semibold">{{ $student->SSCYear ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Token</p>
                            <p class="font-bold tracking-wider">{{ $registration->token }}</p>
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
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Payment Status</p>
                            <p class="font-semibold uppercase">{{ $registration->payment_status ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-teal-200 text-xs uppercase tracking-wider">Registered On</p>
                            <p class="font-semibold">{{ $registration->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @else
        {{-- Invalid Token --}}
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-red-500 to-rose-500 rounded-full shadow-lg shadow-red-200 mb-4">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-gray-900 mb-1">Invalid Token</h1>
            <p class="text-red-600 font-semibold">{{ $message }}</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-gray-600 mb-6">The token you scanned is not valid or has been removed from our system.</p>
                <p class="text-gray-500 text-sm">If you believe this is an error, please contact the event organizers.</p>
            </div>
        </div>
        @endif

        <div class="mt-6 text-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-teal-600 hover:text-teal-700 font-semibold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Home
            </a>
        </div>
    </div>
</body>
</html>
