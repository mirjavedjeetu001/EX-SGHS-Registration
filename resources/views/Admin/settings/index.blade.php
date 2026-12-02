@extends('Admin.master')
@section('title', 'Site Settings')

@section('content')
<div class="max-w-5xl mx-auto">
    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="page-title">Site Settings</h1>
        <p class="page-subtitle">Configure registration, payment gateway, SMS notifications, and other site-wide settings</p>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
    <div class="alert-success mb-6 animate-slide-up">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="alert-error mb-6 animate-slide-up">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" x-data="settingsForm()">
        @csrf

        {{-- Tab Navigation --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-6 p-1.5">
            <div class="flex flex-wrap gap-1">
                <button type="button" @click="activeTab = 'registration'" 
                        :class="activeTab === 'registration' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'text-gray-600 hover:bg-gray-100'"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Registration
                </button>
                <button type="button" @click="activeTab = 'payment'" 
                        :class="activeTab === 'payment' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'text-gray-600 hover:bg-gray-100'"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    Payment Gateway
                </button>
                <button type="button" @click="activeTab = 'sms'" 
                        :class="activeTab === 'sms' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'text-gray-600 hover:bg-gray-100'"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    SMS Gateway
                </button>
            </div>
        </div>

        {{-- ==================== REGISTRATION TAB ==================== --}}
        <div x-show="activeTab === 'registration'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="card mb-6">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/25">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-base">Membership Registration</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Control registration availability and pricing</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg transition-colors" :class="registrationEnabled == '1' ? 'bg-green-100' : 'bg-red-100'">
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg x-show="registrationEnabled == '1'" class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <svg x-show="registrationEnabled != '1'" class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Registration Status</p>
                                <p class="text-xs text-gray-500">
                                    <span x-show="registrationEnabled == '1'" class="text-green-600 font-semibold">Registration is OPEN</span>
                                    <span x-show="registrationEnabled != '1'" class="text-red-600 font-semibold">Registration is CLOSED</span>
                                </p>
                            </div>
                        </div>
                        <select name="registration_enabled" x-model="registrationEnabled" class="form-select w-40 text-sm">
                            <option value="1">Enabled</option>
                            <option value="0">Disabled</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Product Name <span class="text-red-500">*</span></label>
                            <input type="text" name="registration_product" value="{{ $settings['registration_product'] }}"
                                   class="form-input" placeholder="e.g. ID Card" required>
                            <p class="form-hint">This will appear on the registration form</p>
                        </div>
                        <div>
                            <label class="form-label">Registration Amount (BDT) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 font-medium">৳</span>
                                <input type="number" name="registration_amount" value="{{ $settings['registration_amount'] }}"
                                       class="form-input pl-8" min="0" step="1" required>
                            </div>
                            <p class="form-hint">Membership fee displayed on pricing page</p>
                        </div>
                        <div>
                            <label class="form-label">Gateway Processing Charge (%) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" name="gateway_charge" value="{{ $settings['gateway_charge'] }}"
                                       class="form-input pr-8" min="0" max="100" step="0.1" required>
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 font-medium">%</span>
                            </div>
                            <p class="form-hint">This is displayed on pricing page as processing fee</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ==================== PAYMENT GATEWAY TAB ==================== --}}
        <div x-show="activeTab === 'payment'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="card mb-6">
                <div class="card-header">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-lg shadow-amber-500/25">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 text-base">ShurjoPay</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Enable or disable ShurjoPay for membership registration</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium" :class="paymentEnabled == '1' ? 'text-green-600' : 'text-gray-400'">
                                <span x-show="paymentEnabled == '1'">Active</span>
                                <span x-show="paymentEnabled != '1'">Inactive</span>
                            </span>
                            <select name="payment_enabled" x-model="paymentEnabled" class="form-select w-28 text-sm">
                                <option value="1">Enabled</option>
                                <option value="0">Disabled</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div x-show="paymentEnabled != '1'" class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <p class="text-sm text-amber-800">Payment gateway is disabled. Users will not be able to make online payments.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Merchant Username</label>
                            <input type="text" name="payment_username" value="{{ $settings['payment_username'] }}"
                                   class="form-input" placeholder="e.g. exsatkhira">
                            <p class="form-hint">Your ShurjoPay merchant username (used where package configuration supports it)</p>
                        </div>
                        <div>
                            <label class="form-label">Merchant Password</label>
                            <div class="relative" x-data="{ showPassword: false }">
                                <input :type="showPassword ? 'text' : 'password'" name="payment_password" value="{{ $settings['payment_password'] }}"
                                       class="form-input pr-10" placeholder="••••••••">
                                <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                            <p class="form-hint">Your ShurjoPay merchant password</p>
                        </div>
                        <div>
                            <label class="form-label">Order Prefix</label>
                            <input type="text" name="payment_prefix" value="{{ $settings['payment_prefix'] }}"
                                   class="form-input" placeholder="Enter the prefix issued by ShurjoPay" maxlength="5">
                            <p class="form-hint">Enter your merchant prefix from ShurjoPay (up to 5 characters). This value is now sent in the live payment request.</p>
                        </div>
                        <div>
                            <label class="form-label">Gateway Mode</label>
                            <select name="payment_mode" class="form-select">
                                <option value="live" {{ $settings['payment_mode'] == 'live' ? 'selected' : '' }}>Live (Production)</option>
                                <option value="sandbox" {{ $settings['payment_mode'] == 'sandbox' ? 'selected' : '' }}>Sandbox (Testing)</option>
                            </select>
                            <p class="form-hint">Use Sandbox for testing payments</p>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div class="text-sm text-blue-800">
                                <p class="font-semibold mb-1">Note: Return URLs are handled automatically</p>
                                <p class="text-blue-600">Success URL and Cancel URL are configured in the application code.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-6">
                <div class="card-header flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">MetaSoft Pay</h3>
                        <p class="text-xs text-gray-500 mt-1">Use your MetaSoft merchant API key for online payments across the site.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <label for="metasoft_enabled" class="text-sm font-medium text-gray-600">Gateway</label>
                        <select id="metasoft_enabled" name="metasoft_enabled" class="form-select w-32">
                            <option value="1" {{ $settings['metasoft_enabled'] ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ !$settings['metasoft_enabled'] ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">API Base URL</label>
                            <input type="url" name="metasoft_api_base_url" value="{{ $settings['metasoft_api_base_url'] }}" class="form-input" required>
                            <p class="form-hint">Default: https://pay.metasoftinfo.com/api/v1</p>
                        </div>
                        <div>
                            <label class="form-label">MetaSoft Merchant API Key</label>
                            <input type="password" name="metasoft_api_key" class="form-input" autocomplete="new-password" placeholder="{{ $settings['metasoft_api_key_configured'] ? 'Saved; leave blank to keep current key' : 'Paste your secret API key' }}">
                            <p class="form-hint">Stored encrypted. Leave blank to keep the current key.</p>
                        </div>
                        <div>
                            <label class="form-label">Payment Provider Inside MetaSoft</label>
                            <select name="metasoft_gateway" class="form-select">
                                @foreach(['shurjopay' => 'ShurjoPay', 'eps' => 'EPS', 'paystation' => 'PayStation'] as $gatewayId => $gatewayName)
                                    <option value="{{ $gatewayId }}" {{ $settings['metasoft_gateway'] === $gatewayId ? 'selected' : '' }}>{{ $gatewayName }} (through MetaSoft)</option>
                                @endforeach
                            </select>
                            <p class="form-hint">Choose a provider enabled on your MetaSoft merchant account. This is separate from the direct ShurjoPay switch above; disabling direct ShurjoPay does not disable ShurjoPay inside MetaSoft.</p>
                        </div>
                        <div>
                            <label class="form-label">Preferred Online Payment Gateway</label>
                            <select name="registration_payment_gateway" class="form-select">
                                <option value="shurjopay" {{ $settings['registration_payment_gateway'] === 'shurjopay' ? 'selected' : '' }}>ShurjoPay</option>
                                <option value="metasoft" {{ $settings['registration_payment_gateway'] === 'metasoft' ? 'selected' : '' }}>MetaSoft Pay</option>
                            </select>
                            <p class="form-hint">Used across online payments. If both gateways are enabled, this one is preferred; if only one is enabled, all supported online payment flows use it automatically.</p>
                        </div>
                    </div>
                    <div class="mt-5 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
                        <p>Enable MetaSoft Pay and choose a provider enabled on your MetaSoft merchant account. This provider choice is separate from the direct ShurjoPay switch. If only one gateway is enabled, all online payment pages use it. If both are enabled, the preferred gateway above is used.</p>
                        <p class="mt-2">Register this exact website host and callback URL with MetaSoft: <code class="break-all">https://ex-students-sghs.org/metasoft-payment-return</code>. Payment is verified server-to-server before registration is activated; no webhook is required for this checkout flow.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ==================== SMS GATEWAY TAB ==================== --}}
        <div x-show="activeTab === 'sms'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="card mb-6">
                <div class="card-header">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-green-500/25">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 text-base">SMS Gateway</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Send SMS notifications to members</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium" :class="smsEnabled == '1' ? 'text-green-600' : 'text-gray-400'">
                                <span x-show="smsEnabled == '1'">Active</span>
                                <span x-show="smsEnabled != '1'">Inactive</span>
                            </span>
                            <select name="sms_enabled" x-model="smsEnabled" class="form-select w-28 text-sm">
                                <option value="1">Enabled</option>
                                <option value="0">Disabled</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div x-show="smsEnabled != '1'" class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            <p class="text-sm text-gray-600">SMS notifications are currently disabled.</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="form-label">SMS Provider</label>
                        <select name="sms_provider" class="form-select">
                            <option value="bulksmsbd" {{ $settings['sms_provider'] == 'bulksmsbd' ? 'selected' : '' }}>BulkSMS BD</option>
                            <option value="smsq" {{ $settings['sms_provider'] == 'smsq' ? 'selected' : '' }}>SMSQ</option>
                            <option value="greenweb" {{ $settings['sms_provider'] == 'greenweb' ? 'selected' : '' }}>Green Web BD</option>
                            <option value="elitbuzz" {{ $settings['sms_provider'] == 'elitbuzz' ? 'selected' : '' }}>Elitbuzz</option>
                            <option value="ssl" {{ $settings['sms_provider'] == 'ssl' ? 'selected' : '' }}>SSL Wireless</option>
                            <option value="custom" {{ $settings['sms_provider'] == 'custom' ? 'selected' : '' }}>Custom API</option>
                        </select>
                        <p class="form-hint">Select your SMS service provider</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">API Key / Token</label>
                            <div class="relative" x-data="{ showKey: false }">
                                <input :type="showKey ? 'text' : 'password'" name="sms_api_key" value="{{ $settings['sms_api_key'] }}"
                                       class="form-input pr-10" placeholder="Enter your API key">
                                <button type="button" @click="showKey = !showKey" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <svg x-show="!showKey" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showKey" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                            <p class="form-hint">Your SMS provider API key or token</p>
                        </div>
                        <div>
                            <label class="form-label">Sender ID</label>
                            <input type="text" name="sms_sender_id" value="{{ $settings['sms_sender_id'] }}"
                                   class="form-input" placeholder="e.g. EXSGHS" maxlength="11">
                            <p class="form-hint">Sender ID for outgoing SMS (max 11 chars)</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="font-semibold text-gray-900 mb-4">SMS Notifications</h4>
                        <div class="space-y-4">
                            <label class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl cursor-pointer hover:bg-gray-100 transition-colors">
                                <input type="checkbox" name="sms_on_registration" value="1" {{ $settings['sms_on_registration'] ? 'checked' : '' }}
                                       class="w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                <div>
                                    <p class="font-medium text-gray-900">On Registration</p>
                                    <p class="text-xs text-gray-500">Send SMS when a new member completes registration</p>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl cursor-pointer hover:bg-gray-100 transition-colors">
                                <input type="checkbox" name="sms_on_payment" value="1" {{ $settings['sms_on_payment'] ? 'checked' : '' }}
                                       class="w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                <div>
                                    <p class="font-medium text-gray-900">On Payment Success</p>
                                    <p class="text-xs text-gray-500">Send SMS when payment is successfully completed</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Submit Button --}}
        <div class="flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
            <p class="text-sm text-gray-500">
                <svg class="w-4 h-4 inline mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Changes will take effect immediately after saving
            </p>
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard_index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Save All Settings
                </button>
            </div>
        </div>
    </form>
</div>

@push('footer')
<script>
function settingsForm() {
    return {
        activeTab: 'registration',
        registrationEnabled: '{{ $settings['registration_enabled'] ? '1' : '0' }}',
        paymentEnabled: '{{ $settings['payment_enabled'] ? '1' : '0' }}',
        smsEnabled: '{{ $settings['sms_enabled'] ? '1' : '0' }}'
    }
}
</script>
@endpush
@endsection
