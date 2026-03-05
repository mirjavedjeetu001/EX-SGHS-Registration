<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify Registration — EX-SGHS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeIn 0.4s ease-out forwards; }
        .otp-input { width: 48px; height: 56px; text-align: center; font-size: 1.5rem; font-weight: 700; border: 2px solid #e5e7eb; border-radius: 12px; outline: none; transition: all 0.2s; }
        .otp-input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2); }
        .loading-spinner { border: 3px solid #f3f4f6; border-top: 3px solid #6366f1; border-radius: 50%; width: 24px; height: 24px; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-white to-indigo-50 py-8 px-4">
    <div class="max-w-lg mx-auto">
        {{-- Header --}}
        <div class="text-center mb-8">
            @if(isset($loggedInStudent))
            <a href="{{ route('user_dashboard') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-medium mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Dashboard
            </a>
            @else
            <a href="{{ url('/') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-medium mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Home
            </a>
            @endif
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl shadow-xl mb-4">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            @if(isset($loggedInStudent))
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Your Event Tokens</h1>
            <p class="text-gray-600">View and download your event registration tokens</p>
            @else
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Verify Your Registration</h1>
            <p class="text-gray-600">Enter your phone number to view your event tokens</p>
            @endif
        </div>

        {{-- Step 1: Phone Input --}}
        <div id="step-phone" class="bg-white rounded-2xl shadow-xl border border-gray-200 p-8 fade-in">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
            <div class="relative mb-4">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <input type="tel" id="phone" placeholder="01XXXXXXXXX" class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 text-lg" maxlength="11">
            </div>
            <p id="phone-error" class="hidden text-red-600 text-sm mb-4"></p>
            <button id="btn-send-otp" onclick="sendOtp()" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold px-6 py-4 rounded-xl shadow-lg transition-all">
                Send OTP
            </button>
        </div>

        {{-- Step 2: OTP Verification --}}
        <div id="step-otp" class="hidden bg-white rounded-2xl shadow-xl border border-gray-200 p-8 fade-in">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900">OTP Sent!</h2>
                    <p class="text-sm text-gray-600">Enter the 6-digit code sent to <span id="masked-phone" class="font-semibold text-indigo-600"></span></p>
                </div>
            </div>
            <div class="flex justify-center gap-2 mb-6">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]">
            </div>
            <p id="otp-error" class="hidden text-red-600 text-sm mb-4 text-center"></p>
            <button id="btn-verify-otp" onclick="verifyOtp()" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold px-6 py-4 rounded-xl shadow-lg transition-all mb-4">
                Verify OTP
            </button>
            <div class="flex items-center justify-between text-sm">
                <button id="btn-change-phone" onclick="changePhone()" class="text-gray-600 hover:text-gray-800 font-medium">Change Number</button>
                <button id="btn-resend-otp" onclick="resendOtp()" class="text-indigo-600 hover:text-indigo-700 font-medium">Resend OTP</button>
            </div>
        </div>

        {{-- Step 3: Results --}}
        <div id="step-results" class="hidden space-y-4 fade-in">
            {{-- Student Info Card --}}
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl p-6">
                <div class="flex items-center gap-4">
                    <div id="student-avatar" class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center text-white text-2xl font-bold"></div>
                    <div class="flex-1">
                        <h2 id="student-name" class="text-xl font-bold text-white"></h2>
                        <p class="text-indigo-200"><span id="student-phone"></span> • Batch <span id="student-batch"></span></p>
                    </div>
                </div>
            </div>

            {{-- Section Header --}}
            <div class="flex items-center gap-3 pt-4">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Your Event Tokens</h2>
                    <p class="text-sm text-gray-600">Active event registrations</p>
                </div>
            </div>

            <div id="registrations-container"></div>
            
            <div id="no-registrations" class="hidden bg-white rounded-2xl shadow-xl border border-gray-200 p-8 text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">No Active Event Tokens</h3>
                <p class="text-gray-600 text-sm mb-4">You don't have any verified registrations for active events.</p>
                <a href="{{ url('/events') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Browse Events
                </a>
            </div>

            <button onclick="resetPage()" class="w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 font-semibold px-6 py-4 rounded-xl border-2 border-gray-200 mt-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Verify Another Number
            </button>
        </div>
    </div>

    {{-- Token Modal --}}
    <div id="token-modal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeTokenModal()"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-auto">
                <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="font-bold text-gray-900 text-lg">Event Token</h3>
                    <button onclick="closeTokenModal()" class="text-gray-500 hover:text-gray-700 p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div id="token-modal-content" class="p-4"></div>
                <div class="p-4 border-t border-gray-200 space-y-3">
                    <div id="download-limit-warning" class="hidden bg-amber-50 border border-amber-300 rounded-xl p-3 text-sm text-amber-800 flex items-center gap-2">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <span>Token already downloaded once.</span>
                    </div>
                    <button id="btn-download-token" onclick="downloadCurrentToken()" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold px-6 py-4 rounded-xl disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span id="download-btn-text">Download Token</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let currentPhone = '';
        let currentTokenId = null;
        let currentTokenDownloaded = false;

        // Check if logged-in user data is available
        @if(isset($loggedInStudent) && isset($loggedInRegistrations))
        const loggedInStudent = @json($loggedInStudent);
        const loggedInRegistrations = @json($loggedInRegistrations);
        
        // Auto-show results for logged-in users
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('step-phone').classList.add('hidden');
            showResults(loggedInStudent, loggedInRegistrations);
        });
        @endif

        // OTP Input handling
        document.querySelectorAll('.otp-input').forEach((input, index) => {
            input.addEventListener('keyup', (e) => {
                if (e.key >= '0' && e.key <= '9') {
                    if (index < 5) document.querySelectorAll('.otp-input')[index + 1].focus();
                } else if (e.key === 'Backspace' && index > 0 && input.value === '') {
                    document.querySelectorAll('.otp-input')[index - 1].focus();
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

        function showError(id, msg) {
            const el = document.getElementById(id);
            el.textContent = msg;
            el.classList.remove('hidden');
        }

        function hideError(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function setLoading(btnId, loading) {
            const btn = document.getElementById(btnId);
            btn.disabled = loading;
            if (loading) btn.innerHTML = '<div class="loading-spinner mx-auto"></div>';
        }

        async function sendOtp() {
            hideError('phone-error');
            const phone = document.getElementById('phone').value.trim();
            if (!/^01[3-9]\d{8}$/.test(phone)) {
                showError('phone-error', 'Please enter a valid 11-digit phone number.');
                return;
            }
            currentPhone = phone;
            setLoading('btn-send-otp', true);
            
            try {
                const response = await fetch('{{ route("verify.send_otp") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ phone })
                });
                const data = await response.json();
                if (data.success) {
                    document.getElementById('masked-phone').textContent = phone.slice(0,3) + '****' + phone.slice(-4);
                    document.getElementById('step-phone').classList.add('hidden');
                    document.getElementById('step-otp').classList.remove('hidden');
                    document.querySelectorAll('.otp-input')[0].focus();
                } else {
                    showError('phone-error', data.message || 'Failed to send OTP.');
                }
            } catch (error) {
                showError('phone-error', 'Network error. Please try again.');
            }
            setLoading('btn-send-otp', false);
            document.getElementById('btn-send-otp').innerHTML = 'Send OTP';
        }

        function changePhone() {
            document.getElementById('step-otp').classList.add('hidden');
            document.getElementById('step-phone').classList.remove('hidden');
            document.querySelectorAll('.otp-input').forEach(inp => inp.value = '');
        }

        async function resendOtp() {
            setLoading('btn-resend-otp', true);
            await sendOtp();
            setLoading('btn-resend-otp', false);
            document.getElementById('btn-resend-otp').innerHTML = 'Resend OTP';
        }

        async function verifyOtp() {
            hideError('otp-error');
            const otp = Array.from(document.querySelectorAll('.otp-input')).map(i => i.value).join('');
            if (otp.length !== 6) {
                showError('otp-error', 'Please enter all 6 digits.');
                return;
            }
            setLoading('btn-verify-otp', true);
            
            try {
                const response = await fetch('{{ route("verify.verify_otp") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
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
            document.getElementById('btn-verify-otp').innerHTML = 'Verify OTP';
        }

        function showResults(student, registrations) {
            document.getElementById('step-otp').classList.add('hidden');
            document.getElementById('step-results').classList.remove('hidden');
            document.getElementById('student-avatar').textContent = student.name.charAt(0).toUpperCase();
            document.getElementById('student-name').textContent = student.name;
            document.getElementById('student-phone').textContent = student.phone;
            document.getElementById('student-batch').textContent = student.batch || 'N/A';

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
            div.className = 'bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden fade-in';
            
            let statusBg = 'bg-amber-100', statusText = 'text-amber-700';
            if (reg.payment_status === 'paid' || reg.payment_status === 'Paid') { statusBg = 'bg-green-100'; statusText = 'text-green-700'; }
            else if (reg.payment_status === 'failed') { statusBg = 'bg-red-100'; statusText = 'text-red-700'; }
            
            div.innerHTML = `
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-5">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="bg-white/20 text-white px-3 py-1 rounded-lg text-xs font-semibold uppercase">Event Token</span>
                        <span class="${statusBg} ${statusText} px-3 py-1 rounded-lg text-xs font-semibold uppercase">${reg.payment_status}</span>
                    </div>
                    <h3 class="text-lg font-bold text-white leading-tight">${reg.event_title}</h3>
                    <div class="flex flex-wrap items-center gap-4 mt-3 text-sm text-indigo-200">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            ${reg.event_date || 'TBA'}
                        </div>
                        ${reg.event_place ? `<div class="flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>${reg.event_place}</div>` : ''}
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-gray-500 text-xs uppercase tracking-wider font-semibold mb-1">Your Token</p>
                            <p class="text-4xl font-extrabold text-indigo-600 tracking-wider font-mono">${reg.token}</p>
                        </div>
                        <button onclick="showTokenDetails(${JSON.stringify(reg).replace(/"/g, '&quot;')}, ${JSON.stringify(student).replace(/"/g, '&quot;')})" 
                            class="flex items-center gap-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 font-semibold px-4 py-3 rounded-xl transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                            View QR
                        </button>
                    </div>
                    ${(reg.guest_count > 0 || reg.total_amount > 0) ? `
                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-3">
                        ${reg.guest_count > 0 ? `<span class="inline-flex items-center gap-1.5 bg-purple-100 text-purple-700 px-3 py-1.5 rounded-lg text-sm font-medium"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>+${reg.guest_count} Guest(s)</span>` : ''}
                        ${reg.total_amount > 0 ? `<span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 px-3 py-1.5 rounded-lg text-sm font-medium">৳${reg.total_amount.toLocaleString()}</span>` : ''}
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
            
            if (currentTokenDownloaded) {
                downloadWarning.classList.remove('hidden');
                downloadBtn.disabled = true;
                downloadBtnText.textContent = 'Already Downloaded';
            } else {
                downloadWarning.classList.add('hidden');
                downloadBtn.disabled = false;
                downloadBtnText.textContent = 'Download Token';
            }
            
            let statusBg = 'bg-amber-100', statusText = 'text-amber-800';
            if (reg.payment_status === 'paid' || reg.payment_status === 'Paid') { statusBg = 'bg-green-100'; statusText = 'text-green-800'; }
            
            content.innerHTML = `
                <div id="downloadable-token-${reg.id}" class="rounded-2xl overflow-hidden border border-gray-200">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <p class="text-indigo-200 text-xs uppercase tracking-wider font-medium">EX-SGHS</p>
                                <h2 class="text-lg font-bold text-white">Event Token</h2>
                            </div>
                            <span class="${statusBg} ${statusText} rounded-lg px-3 py-1 text-sm font-semibold uppercase">${reg.payment_status}</span>
                        </div>
                        <div class="bg-white/10 rounded-xl p-4 mb-4">
                            <h3 class="text-base font-bold text-white mb-2">${reg.event_title}</h3>
                            <div class="flex flex-wrap gap-3 text-sm text-indigo-200">
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    ${reg.event_date || 'TBA'}
                                </div>
                                ${reg.event_place ? `<div class="flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>${reg.event_place}</div>` : ''}
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="bg-white/10 rounded-lg p-3">
                                <p class="text-indigo-200 text-xs uppercase tracking-wider mb-1">Attendee</p>
                                <p class="font-semibold text-white">${student.name}</p>
                            </div>
                            <div class="bg-white/10 rounded-lg p-3">
                                <p class="text-indigo-200 text-xs uppercase tracking-wider mb-1">Batch</p>
                                <p class="font-semibold text-white">${student.batch || 'N/A'}</p>
                            </div>
                            ${reg.guest_count > 0 ? `<div class="bg-white/10 rounded-lg p-3"><p class="text-indigo-200 text-xs uppercase tracking-wider mb-1">Guests</p><p class="font-semibold text-white">+${reg.guest_count}</p></div>` : ''}
                            ${reg.total_amount > 0 ? `<div class="bg-white/10 rounded-lg p-3"><p class="text-indigo-200 text-xs uppercase tracking-wider mb-1">Amount</p><p class="font-semibold text-white">৳${reg.total_amount.toLocaleString()}</p></div>` : ''}
                        </div>
                    </div>
                    <div class="bg-gray-50 p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Your Token</p>
                                <p class="text-4xl font-extrabold text-indigo-600 tracking-wider font-mono">${reg.token}</p>
                                <p class="text-gray-400 text-xs mt-2">Show this at the venue</p>
                            </div>
                            <div class="bg-white p-2 rounded-xl shadow-lg border">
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
                const canvas = await html2canvas(element, { scale: 2, backgroundColor: '#f9fafb', useCORS: true });
                const link = document.createElement('a');
                link.download = `event-token-${currentTokenId}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
                
                await fetch('{{ route("verify.record_download") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ registration_id: currentTokenId })
                });
                
                currentTokenDownloaded = true;
                document.getElementById('download-limit-warning').classList.remove('hidden');
                downloadBtnText.textContent = 'Already Downloaded';
            } catch (error) {
                console.error('Download failed:', error);
                downloadBtn.disabled = false;
                downloadBtnText.textContent = 'Download Token';
            }
        }

        function resetPage() {
            document.getElementById('step-results').classList.add('hidden');
            document.getElementById('step-otp').classList.add('hidden');
            document.getElementById('step-phone').classList.remove('hidden');
            document.getElementById('no-registrations').classList.add('hidden');
            document.getElementById('registrations-container').innerHTML = '';
            document.getElementById('phone').value = '';
            document.querySelectorAll('.otp-input').forEach(inp => inp.value = '');
            currentPhone = '';
        }
    </script>
</body>
</html>
