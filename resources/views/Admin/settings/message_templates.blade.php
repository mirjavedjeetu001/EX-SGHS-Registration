@extends('Admin.master')
@section('title', 'Message Templates')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="page-title">Message Templates</h1>
        <p class="page-subtitle">These are the actual SMS and Email templates used in the system. You can edit and save them.</p>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.message_templates.update') }}" method="POST">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                <h3 class="font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    SMS Templates
                </h3>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="text-green-600">✓</span> Registration Success SMS (সদস্যপদ রেজিস্ট্রেশন সফল)
                    </label>
                    <textarea name="sms_registration_success" rows="4" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm">{{ $settings['sms_registration_success'] ?? '' }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Variables: {name}, {phone}, {batch}, {user_id}, {password}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="text-green-600">✓</span> Event Registration SMS (ইভেন্ট রেজিস্ট্রেশন)
                    </label>
                    <textarea name="sms_event_registration" rows="3" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm">{{ $settings['sms_event_registration'] ?? '' }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Variables: {name}, {event_name}, {token}, {amount}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="text-green-600">✓</span> Donation Received SMS (ডোনেশন গ্রহণ)
                    </label>
                    <textarea name="sms_donation_received" rows="3" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm">{{ $settings['sms_donation_received'] ?? '' }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Variables: {name}, {phone}, {amount}, {category}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="text-green-600">✓</span> Forgot Password SMS (পাসওয়ার্ড ভুলে গেছেন)
                    </label>
                    <textarea name="sms_forgot_password" rows="4" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm">{{ $settings['sms_forgot_password'] ?? '' }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Variables: {name}, {phone}, {password}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="text-blue-600">○</span> Payment Reminder SMS (পেমেন্ট রিমাইন্ডার)
                    </label>
                    <textarea name="sms_payment_reminder" rows="3" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm">{{ $settings['sms_payment_reminder'] ?? '' }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Variables: {name}, {phone}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="text-blue-600">○</span> Phone Update SMS (ফোন নম্বর আপডেট)
                    </label>
                    <textarea name="sms_phone_update" rows="3" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm">{{ $settings['sms_phone_update'] ?? '' }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Variables: {old_phone}, {new_phone}, {name}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="text-blue-600">○</span> Payment Success SMS (পেমেন্ট সফল)
                    </label>
                    <textarea name="sms_payment_success" rows="3" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm">{{ $settings['sms_payment_success'] ?? '' }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Variables: {name}, {phone}, {amount}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-pink-50">
                <h3 class="font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Email Templates
                </h3>
            </div>
            <div class="p-6 space-y-6">
                <!-- Registration Email -->
                <div class="border-b border-gray-100 pb-6">
                    <h4 class="font-medium text-gray-800 mb-4">Registration Email (সদস্যপদ রেজিস্ট্রেশন ইমেইল)</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                            <input type="text" name="email_registration_subject" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500" value="{{ $settings['email_registration_subject'] ?? '' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Body (HTML)</label>
                            <textarea name="email_registration_body" rows="5" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 font-mono text-sm">{{ $settings['email_registration_body'] ?? '' }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Variables: {name}, {phone}, {batch}, {user_id}, {password}, {amount}</p>
                        </div>
                    </div>
                </div>

                <!-- Event Registration Email -->
                <div class="border-b border-gray-100 pb-6">
                    <h4 class="font-medium text-gray-800 mb-4">Event Registration Email (ইভেন্ট রেজিস্ট্রেশন ইমেইল)</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                            <input type="text" name="email_event_registration_subject" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500" value="{{ $settings['email_event_registration_subject'] ?? '' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Body (HTML)</label>
                            <textarea name="email_event_registration_body" rows="5" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 font-mono text-sm">{{ $settings['email_event_registration_body'] ?? '' }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Variables: {name}, {event_name}, {token}, {amount}</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Success Email -->
                <div class="border-b border-gray-100 pb-6">
                    <h4 class="font-medium text-gray-800 mb-4">Payment Success Email (পেমেন্ট সফল ইমেইল)</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                            <input type="text" name="email_payment_success_subject" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500" value="{{ $settings['email_payment_success_subject'] ?? '' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Body (HTML)</label>
                            <textarea name="email_payment_success_body" rows="5" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 font-mono text-sm">{{ $settings['email_payment_success_body'] ?? '' }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Variables: {name}, {phone}, {amount}</p>
                        </div>
                    </div>
                </div>

                <!-- Donation Email -->
                <div>
                    <h4 class="font-medium text-gray-800 mb-4">Donation Email (ডোনেশন ইমেইল)</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                            <input type="text" name="email_donation_subject" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500" value="{{ $settings['email_donation_subject'] ?? '' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Body (HTML)</label>
                            <textarea name="email_donation_body" rows="5" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 font-mono text-sm">{{ $settings['email_donation_body'] ?? '' }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Variables: {name}, {phone}, {amount}, {category}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm text-amber-800 font-medium">Note</p>
                    <p class="text-sm text-amber-700">
                        <span class="text-green-600">✓</span> = Currently active in system | 
                        <span class="text-blue-600">○</span> = Available but may need code integration
                    </p>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-lg shadow-md hover:from-blue-700 hover:to-indigo-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all">
                <span class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Templates
                </span>
            </button>
        </div>
    </form>
</div>
@endsection
