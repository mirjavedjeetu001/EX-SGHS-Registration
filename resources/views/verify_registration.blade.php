<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify Registration — EX-SGHS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .ticket-bg {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);
        }
        .ticket-pattern {
            background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.1) 1px, transparent 0);
            background-size: 20px 20px;
        }
        .dashed-line {
            border-top: 2px dashed rgba(255,255,255,0.4);
        }
        .ticket-hole {
            width: 24px;
            height: 24px;
            background: #f5f3ff;
            border-radius: 50%;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.4s ease-out forwards;
        }
        .otp-input {
            width: 48px;
            height: 56px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            outline: none;
            transition: all 0.2s;
        }
        .otp-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        .loading-spinner {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #6366f1;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .animate-pulse-slow { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-8 px-4">
    <div class="max-w-lg mx-auto">
        {{-- Header --}}
        <div class="text-center mb-8">
            <a href="{{ url('/') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-medium mb-4 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Home
            </a>
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl shadow-xl shadow-indigo-200 mb-4">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Verify Your Registration</h1>
            <p class="text-gray-500">Enter your phone number to view your event tokens</p>
        </div>

        {{-- Step 1: Phone Input --}}
        <div id="step-phone" class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8 fade-in">
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <input type="tel" id="phone" placeholder="01XXXXXXXXX" 
                        class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all text-lg"
                        maxlength="15">
                </div>
            </div>

            <button id="btn-send-otp" onclick="sendOtp()" 
                class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 text-white font-semibold px-6 py-4 rounded-xl shadow-lg shadow-indigo-200/50 transition-all duration-300 transform hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                <span>Send OTP</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>

            <div id="phone-error" class="mt-4 hidden">
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span></span>
                </div>
            </div>
        </div>

        {{-- Step 2: OTP Input --}}
        <div id="step-otp" class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8 hidden fade-in">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl mb-4">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900 mb-1">Enter Verification Code</h2>
                <p class="text-gray-500 text-sm">We sent a 6-digit code to <span id="masked-phone" class="font-semibold text-indigo-600"></span></p>
            </div>

            <div class="flex justify-center gap-3 mb-6">
                <input type="text" class="otp-input" maxlength="1" data-index="0">
                <input type="text" class="otp-input" maxlength="1" data-index="1">
                <input type="text" class="otp-input" maxlength="1" data-index="2">
                <input type="text" class="otp-input" maxlength="1" data-index="3">
                <input type="text" class="otp-input" maxlength="1" data-index="4">
                <input type="text" class="otp-input" maxlength="1" data-index="5">
            </div>

            <button id="btn-verify-otp" onclick="verifyOtp()" 
                class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 text-white font-semibold px-6 py-4 rounded-xl shadow-lg shadow-indigo-200/50 transition-all duration-300 transform hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                <span>Verify</span>
            </button>

            <div class="mt-4 text-center">
                <p class="text-gray-500 text-sm">
                    Didn't receive the code? 
                    <button onclick="resendOtp()" id="resend-btn" class="text-indigo-600 hover:text-indigo-700 font-semibold disabled:opacity-50">
                        Resend
                    </button>
                    <span id="resend-timer" class="text-gray-400"></span>
                </p>
            </div>

            <div id="otp-error" class="mt-4 hidden">
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span></span>
                </div>
            </div>

            <button onclick="goBack()" class="mt-4 w-full text-gray-500 hover:text-gray-700 text-sm font-medium flex items-center justify-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Change phone number
            </button>
        </div>

        {{-- Step 3: Results --}}
        <div id="step-results" class="hidden fade-in">
            {{-- Student Info Card --}}
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-6 mb-6 text-white shadow-xl shadow-indigo-200/50">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-white font-bold text-2xl" id="student-avatar"></div>
                    <div class="flex-1">
                        <h3 class="font-bold text-xl" id="student-name"></h3>
                        <p class="text-white/80 text-sm"><span id="student-phone"></span> • Batch <span id="student-batch"></span></p>
                    </div>
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section Header --}}
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Your Event Tokens</h2>
                    <p class="text-sm text-gray-500">Active event registrations with valid payments</p>
                </div>
            </div>

            {{-- Registrations --}}
            <div id="registrations-container">
                {{-- Registrations will be loaded here --}}
            </div>

            <div id="no-registrations" class="hidden bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-amber-100 to-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">No Active Event Tokens</h3>
                <p class="text-gray-500 text-sm mb-4">You don't have any verified registrations for active events yet.</p>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-left text-sm">
                    <p class="font-semibold text-amber-800 mb-2">This could mean:</p>
                    <ul class="text-amber-700 space-y-1">
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            You haven't registered for any active events
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Payment is pending or not completed
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            The event has ended and is no longer active
                        </li>
                    </ul>
                </div>
                <a href="{{ url('/events') }}" class="inline-flex items-center gap-2 mt-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg shadow-indigo-200/50 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Browse Active Events
                </a>
            </div>

            <button onclick="resetPage()" class="mt-6 w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 font-semibold px-6 py-4 rounded-xl border-2 border-gray-200 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Verify Another Number
            </button>
        </div>
    </div>

    {{-- Token Modal --}}
    <div id="token-modal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeTokenModal()"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-indigo-50 rounded-3xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-auto">
                <div class="p-4 flex justify-between items-center">
                    <h3 class="font-bold text-gray-900">Event Token</h3>
                    <button onclick="closeTokenModal()" class="text-gray-500 hover:text-gray-700 p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div id="token-modal-content" class="px-4 pb-4">
                    {{-- Token card will be loaded here --}}
                </div>
                <div class="p-4 border-t border-indigo-100 space-y-2">
                    <div id="download-limit-warning" class="hidden bg-amber-50 border border-amber-200 rounded-xl p-3 text-sm text-amber-700 flex items-center gap-2">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <span>You have already downloaded this token once.</span>
                    </div>
                    <button id="btn-download-token" onclick="downloadCurrentToken()" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 text-white font-semibold px-6 py-4 rounded-xl transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span id="download-btn-text">Download Token</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let currentPhone = '';
        let resendCountdown = 0;
        let currentTokenId = null;
        let currentTokenDownloaded = false;

        // OTP Input handling
        document.querySelectorAll('.otp-input').forEach((input, index) => {
            input.addEventListener('keyup', (e) => {
                if (e.key >= '0' && e.key <= '9') {
                    if (index < 5) {
                        document.querySelectorAll('.otp-input')[index + 1].focus();
                    }
                } else if (e.key === 'Backspace') {
                    if (index > 0 && input.value === '') {
                        document.querySelectorAll('.otp-input')[index - 1].focus();
                    }
                }
            });
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const paste = (e.clipboardData || window.clipboardData).getData('text');
                const digits = paste.replace(/\D/g, '').split('');
                document.querySelectorAll('.otp-input').forEach((inp, i) => {
                    if (digits[i]) inp.value = digits[i];
                });
            });
        });

        function setLoading(buttonId, loading) {
            const btn = document.getElementById(buttonId);
            if (loading) {
                btn.disabled = true;
                btn.innerHTML = '<div class="loading-spinner"></div>';
            } else {
                btn.disabled = false;
            }
        }

        function showError(containerId, message) {
            const container = document.getElementById(containerId);
            container.classList.remove('hidden');
            container.querySelector('span').textContent = message;
        }

        function hideError(containerId) {
            document.getElementById(containerId).classList.add('hidden');
        }

        async function sendOtp() {
            const phone = document.getElementById('phone').value.trim();
            if (!phone || phone.length < 11) {
                showError('phone-error', 'Please enter a valid phone number.');
                return;
            }

            hideError('phone-error');
            setLoading('btn-send-otp', true);

            try {
                const response = await fetch('{{ route("verify.send_otp") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ phone })
                });

                const data = await response.json();

                if (data.success) {
                    currentPhone = phone;
                    document.getElementById('masked-phone').textContent = phone.slice(0, 3) + '****' + phone.slice(-4);
                    document.getElementById('step-phone').classList.add('hidden');
                    document.getElementById('step-otp').classList.remove('hidden');
                    document.querySelectorAll('.otp-input')[0].focus();
                    startResendTimer();
                } else {
                    showError('phone-error', data.message || 'Failed to send OTP.');
                }
            } catch (error) {
                showError('phone-error', 'Network error. Please try again.');
            }

            setLoading('btn-send-otp', false);
            document.getElementById('btn-send-otp').innerHTML = '<span>Send OTP</span><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>';
        }

        async function verifyOtp() {
            const inputs = document.querySelectorAll('.otp-input');
            const otp = Array.from(inputs).map(i => i.value).join('');
            
            if (otp.length !== 6) {
                showError('otp-error', 'Please enter the complete 6-digit code.');
                return;
            }

            hideError('otp-error');
            setLoading('btn-verify-otp', true);

            try {
                const response = await fetch('{{ route("verify.verify_otp") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ otp })
                });

                const data = await response.json();

                if (data.success) {
                    showResults(data.student, data.registrations);
                } else {
                    showError('otp-error', data.message || 'Invalid OTP.');
                }
            } catch (error) {
                showError('otp-error', 'Network error. Please try again.');
            }

            setLoading('btn-verify-otp', false);
            document.getElementById('btn-verify-otp').innerHTML = '<span>Verify</span>';
        }

        function showResults(student, registrations) {
            document.getElementById('step-otp').classList.add('hidden');
            document.getElementById('step-results').classList.remove('hidden');

            // Set student info
            document.getElementById('student-avatar').textContent = student.name.charAt(0).toUpperCase();
            document.getElementById('student-name').textContent = student.name;
            document.getElementById('student-phone').textContent = student.phone;
            document.getElementById('student-batch').textContent = student.batch;

            // Render registrations
            const container = document.getElementById('registrations-container');
            container.innerHTML = '';

            if (registrations.length === 0) {
                document.getElementById('no-registrations').classList.remove('hidden');
                return;
            }

            registrations.forEach(reg => {
                const card = createRegistrationCard(reg, student);
                container.appendChild(card);
            });
        }

        function createRegistrationCard(reg, student) {
            const div = document.createElement('div');
            div.className = 'bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden mb-4 fade-in';
            
            // Determine status badge color
            let statusColor = 'bg-amber-100 text-amber-700';
            if (reg.payment_status === 'paid' || reg.payment_status === 'Paid') {
                statusColor = 'bg-green-100 text-green-700';
            } else if (reg.payment_status === 'failed' || reg.payment_status === 'Failed') {
                statusColor = 'bg-red-100 text-red-700';
            }
            
            div.innerHTML = `
                <div class="ticket-bg ticket-pattern p-5 text-white">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="bg-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-lg text-xs font-semibold uppercase tracking-wide">Event Token</span>
                                <span class="${statusColor} px-2.5 py-0.5 rounded-lg text-xs font-semibold uppercase">${reg.payment_status}</span>
                            </div>
                            <h3 class="text-lg font-bold leading-tight">${reg.event_title}</h3>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 text-sm text-white/80">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            ${reg.event_date || 'TBA'}
                        </div>
                        ${reg.event_place ? `<div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            ${reg.event_place}
                        </div>` : ''}
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-gray-500 text-xs uppercase tracking-wider font-semibold mb-1">Your Token</p>
                            <p class="text-2xl font-extrabold text-indigo-700 tracking-wider font-mono">${reg.token}</p>
                        </div>
                        <button onclick="showTokenDetails(${JSON.stringify(reg).replace(/"/g, '&quot;')}, ${JSON.stringify(student).replace(/"/g, '&quot;')})" 
                            class="flex items-center gap-2 bg-gradient-to-r from-indigo-100 to-purple-100 hover:from-indigo-200 hover:to-purple-200 text-indigo-700 font-semibold px-4 py-2.5 rounded-xl transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                            View QR
                        </button>
                    </div>
                    ${(reg.guest_count > 0 || reg.total_amount > 0) ? `
                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-4 text-sm text-gray-600">
                        ${reg.guest_count > 0 ? `<span class="inline-flex items-center gap-1.5 bg-purple-50 text-purple-700 px-3 py-1 rounded-full font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            +${reg.guest_count} Guest(s)
                        </span>` : ''}
                        ${reg.total_amount > 0 ? `<span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 px-3 py-1 rounded-full font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            ৳${reg.total_amount.toLocaleString()}
                        </span>` : ''}
                    </div>` : ''}
                </div>
            `;
            return div;
        }

        function showTokenDetails(reg, student) {
            currentTokenId = reg.id;
            currentTokenDownloaded = reg.token_downloaded || false;
            const modal = document.getElementById('token-modal');
            const content = document.getElementById('token-modal-content');
            const downloadBtn = document.getElementById('btn-download-token');
            const downloadBtnText = document.getElementById('download-btn-text');
            const downloadWarning = document.getElementById('download-limit-warning');
            
            // Show/hide download warning based on previous download
            if (currentTokenDownloaded) {
                downloadWarning.classList.remove('hidden');
                downloadBtn.disabled = true;
                downloadBtnText.textContent = 'Already Downloaded';
            } else {
                downloadWarning.classList.add('hidden');
                downloadBtn.disabled = false;
                downloadBtnText.textContent = 'Download Token';
            }
            
            // Determine status badge color
            let statusColor = 'bg-amber-500/20 text-amber-100';
            if (reg.payment_status === 'paid' || reg.payment_status === 'Paid') {
                statusColor = 'bg-green-500/20 text-green-100';
            }
            
            content.innerHTML = `
                <div id="downloadable-token-${reg.id}" class="ticket-bg ticket-pattern rounded-2xl overflow-hidden">
                    <div class="p-5 text-white">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <p class="text-white/70 text-xs uppercase tracking-wider font-medium">EX-SGHS Alumni</p>
                                <h2 class="text-lg font-bold">Event Token</h2>
                            </div>
                            <div class="${statusColor} backdrop-blur-sm rounded-lg px-3 py-1">
                                <span class="text-sm font-semibold uppercase">${reg.payment_status}</span>
                            </div>
                        </div>
                        
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 mb-4">
                            <h3 class="text-base font-bold mb-2">${reg.event_title}</h3>
                            <div class="flex flex-wrap gap-3 text-sm text-white/80">
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    ${reg.event_date || 'TBA'}
                                </div>
                                ${reg.event_place ? `<div class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    ${reg.event_place}
                                </div>` : ''}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="bg-white/5 rounded-lg p-3">
                                <p class="text-white/60 text-xs uppercase tracking-wider mb-1">Attendee</p>
                                <p class="font-semibold">${student.name}</p>
                            </div>
                            <div class="bg-white/5 rounded-lg p-3">
                                <p class="text-white/60 text-xs uppercase tracking-wider mb-1">Batch</p>
                                <p class="font-semibold">${student.batch}</p>
                            </div>
                            ${reg.guest_count > 0 ? `<div class="bg-white/5 rounded-lg p-3">
                                <p class="text-white/60 text-xs uppercase tracking-wider mb-1">Guests</p>
                                <p class="font-semibold">+${reg.guest_count}</p>
                            </div>` : ''}
                            ${reg.total_amount > 0 ? `<div class="bg-white/5 rounded-lg p-3">
                                <p class="text-white/60 text-xs uppercase tracking-wider mb-1">Amount</p>
                                <p class="font-semibold">৳${reg.total_amount.toLocaleString()}</p>
                            </div>` : ''}
                        </div>
                    </div>

                    <div class="relative">
                        <div class="dashed-line mx-5"></div>
                        <div class="absolute -left-3 top-1/2 -translate-y-1/2 ticket-hole"></div>
                        <div class="absolute -right-3 top-1/2 -translate-y-1/2 ticket-hole"></div>
                    </div>

                    <div class="p-5 bg-white/5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/60 text-xs uppercase tracking-wider mb-1">Your Token</p>
                                <p class="text-2xl font-extrabold text-white tracking-wider font-mono">${reg.token}</p>
                                <p class="text-white/60 text-xs mt-2">Show this at the venue</p>
                            </div>
                            <div class="bg-white p-2 rounded-xl shadow-lg">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ url('/verify-token') }}/${reg.token}" alt="QR Code" class="w-20 h-20">
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            modal.classList.remove('hidden');
        }

        function closeTokenModal() {
            document.getElementById('token-modal').classList.add('hidden');
            currentTokenId = null;
            currentTokenDownloaded = false;
        }

        async function downloadCurrentToken() {
            if (!currentTokenId || currentTokenDownloaded) return;
            
            const downloadBtn = document.getElementById('btn-download-token');
            const downloadBtnText = document.getElementById('download-btn-text');
            
            downloadBtn.disabled = true;
            downloadBtnText.textContent = 'Downloading...';
            
            const element = document.getElementById(`downloadable-token-${currentTokenId}`);
            
            try {
                const canvas = await html2canvas(element, {
                    scale: 2,
                    backgroundColor: '#eef2ff',
                    useCORS: true
                });
                
                const link = document.createElement('a');
                link.download = `event-token-${currentTokenId}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
                
                // Record the download
                await fetch('{{ route("verify.record_download") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ registration_id: currentTokenId })
                });
                
                currentTokenDownloaded = true;
                downloadBtnText.textContent = 'Downloaded!';
                document.getElementById('download-limit-warning').classList.remove('hidden');
                
            } catch (error) {
                console.error('Download failed:', error);
                downloadBtn.disabled = false;
                downloadBtnText.textContent = 'Download Token';
            }
        }

        function startResendTimer() {
            resendCountdown = 60;
            const btn = document.getElementById('resend-btn');
            const timer = document.getElementById('resend-timer');
            btn.disabled = true;
            
            const interval = setInterval(() => {
                resendCountdown--;
                timer.textContent = `(${resendCountdown}s)`;
                
                if (resendCountdown <= 0) {
                    clearInterval(interval);
                    btn.disabled = false;
                    timer.textContent = '';
                }
            }, 1000);
        }

        function resendOtp() {
            document.getElementById('phone').value = currentPhone;
            sendOtp();
        }

        function goBack() {
            document.getElementById('step-otp').classList.add('hidden');
            document.getElementById('step-phone').classList.remove('hidden');
            document.querySelectorAll('.otp-input').forEach(i => i.value = '');
        }

        function resetPage() {
            document.getElementById('step-results').classList.add('hidden');
            document.getElementById('step-phone').classList.remove('hidden');
            document.getElementById('phone').value = '';
            document.querySelectorAll('.otp-input').forEach(i => i.value = '');
            currentPhone = '';
        }

        // Enter key handling
        document.getElementById('phone').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendOtp();
        });
    </script>
</body>
</html>
