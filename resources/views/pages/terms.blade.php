@extends('Home.app')
@section('title', 'Terms & Conditions')
@section('content')

<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    {{-- Hero --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-indigo-700 via-blue-700 to-blue-800">
        <div class="absolute inset-0 opacity-10" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='1' cy='1' r='1' fill='white'/%3E%3C/svg%3E&quot;);"></div>
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 relative">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-sm mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Terms & Conditions</h1>
                <p class="mt-3 text-blue-200 text-sm sm:text-base max-w-xl mx-auto">Please read these terms carefully before using the EX-SGHS platform</p>
                <p class="mt-4 text-xs text-blue-300">Last updated: March 1, 2026</p>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 sm:p-10 space-y-8 text-gray-700 leading-relaxed">

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm font-bold">1</span>
                        Acceptance of Terms
                    </h2>
                    <p>By accessing and using the EX-SGHS website and services, you agree to be bound by these Terms & Conditions. If you do not agree with any part of these terms, please do not use our platform.</p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm font-bold">2</span>
                        Membership & Registration
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-2">
                        <li>Membership is open to all ex-students of Satkhira Govt. High School.</li>
                        <li>Registration information must be accurate and truthful.</li>
                        <li>Each member is allowed one account only.</li>
                        <li>The registration fee is <strong>non-refundable</strong> and <strong>non-transferable</strong>.</li>
                        <li>Members are responsible for keeping their login credentials secure.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm font-bold">3</span>
                        Payment Policy
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-2">
                        <li>All payments are processed securely through ShurjoPay payment gateway.</li>
                        <li>A gateway processing charge of 2.5% applies to all transactions.</li>
                        <li>Registration fees, event fees, and donations are <strong>non-refundable</strong>.</li>
                        <li>Payment confirmation is sent via the platform after successful processing.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm font-bold">4</span>
                        Events & Activities
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-2">
                        <li>Event registrations are subject to availability and event-specific terms.</li>
                        <li>EX-SGHS reserves the right to modify, postpone, or cancel events.</li>
                        <li>Event fees are non-refundable unless the event is cancelled by the organiser.</li>
                        <li>Members must behave respectfully during all EX-SGHS events and programmes.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm font-bold">5</span>
                        Privacy & Data Protection
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-2">
                        <li>Your personal information is collected for membership management purposes only.</li>
                        <li>We do not sell or share your personal data with third parties.</li>
                        <li>Member photos and information may be used for ID cards and internal records.</li>
                        <li>You may request correction or deletion of your personal data by contacting us.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm font-bold">6</span>
                        Donations & CSR
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-2">
                        <li>Donations are voluntary and non-refundable.</li>
                        <li>All donated funds are used solely for EX-SGHS activities and community development.</li>
                        <li>Donation records are maintained and can be viewed by the donor from their profile.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm font-bold">7</span>
                        Limitation of Liability
                    </h2>
                    <p>EX-SGHS shall not be liable for any direct, indirect, incidental, or consequential damages resulting from the use or inability to use this platform. The platform is provided "as is" without any warranty.</p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm font-bold">8</span>
                        Changes to Terms
                    </h2>
                    <p>EX-SGHS reserves the right to update these Terms & Conditions at any time. Continued use of the platform after changes constitutes acceptance of the updated terms.</p>
                </section>

                {{-- Contact box --}}
                <div class="mt-8 p-6 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl border border-indigo-100">
                    <p class="text-sm font-semibold text-gray-800 mb-2">Questions about these terms?</p>
                    <p class="text-sm text-gray-600">Contact us at <a href="mailto:exstudents.sghs@gmail.com" class="text-indigo-600 font-medium hover:underline">exstudents.sghs@gmail.com</a> or call <a href="tel:+8801811480222" class="text-indigo-600 font-medium hover:underline">01811480222</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
