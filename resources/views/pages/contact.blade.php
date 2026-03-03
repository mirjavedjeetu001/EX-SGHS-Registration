@extends('Home.app')
@section('title', 'Contact Us')
@section('content')

<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    {{-- Hero --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-emerald-700 via-teal-700 to-teal-800">
        <div class="absolute inset-0 opacity-10" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='1' cy='1' r='1' fill='white'/%3E%3C/svg%3E&quot;);"></div>
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 relative">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-sm mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Contact Us</h1>
                <p class="mt-3 text-emerald-200 text-sm sm:text-base max-w-xl mx-auto">We'd love to hear from you. Reach out through any of the channels below.</p>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- Phone --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Phone</h3>
                <p class="text-sm text-gray-500 mb-4">Call us for any queries</p>
                <a href="tel:+8801811480222" class="text-lg font-bold text-emerald-600 hover:text-emerald-700 transition-colors">01811-480222</a>
            </div>

            {{-- Email --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Email</h3>
                <p class="text-sm text-gray-500 mb-4">Send us an email anytime</p>
                <a href="mailto:exstudents.sghs@gmail.com" class="text-base font-bold text-blue-600 hover:text-blue-700 transition-colors break-all">exstudents.sghs@gmail.com</a>
            </div>

            {{-- Social Media --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center hover:shadow-md hover:-translate-y-1 transition-all duration-300 group md:col-span-2 lg:col-span-1">
                <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Social Media</h3>
                <p class="text-sm text-gray-500 mb-4">Follow us for updates</p>
                <a href="https://www.facebook.com/exstudentsghs" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-xl font-semibold text-sm hover:bg-blue-700 transition-colors shadow-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    Facebook Page
                </a>
            </div>
        </div>

        {{-- Organisation Info --}}
        <div class="mt-12 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 sm:p-10">
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    <img src="{{ asset('Uploads/Banner/1704208549.png') }}" alt="EX-SGHS Logo" 
                         class="w-20 h-20 rounded-2xl shadow-md" loading="lazy">
                    <div class="text-center sm:text-left">
                        <h2 class="text-xl font-bold text-gray-900">EX-SGHS</h2>
                        <p class="text-gray-500 text-sm mt-1">Ex-Students' Association of Satkhira Govt. High School</p>
                        <p class="text-gray-400 text-xs mt-2">A non-profit organisation dedicated to members, families, and SGHS. United forever in service of education and community.</p>
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="flex items-start gap-4 p-5 bg-gray-50 rounded-xl">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Location</p>
                            <p class="text-sm text-gray-500 mt-1">Satkhira, Khulna Division, Bangladesh</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-5 bg-gray-50 rounded-xl">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Website</p>
                            <p class="text-sm text-gray-500 mt-1"><a href="https://ex-students-sghs.org" class="text-blue-600 hover:underline">ex-students-sghs.org</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Batch Representative note --}}
        <div class="mt-8 p-6 bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl border border-amber-100">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-amber-800">Need help with your batch?</p>
                    <p class="text-sm text-amber-700 mt-1">Contact your <a href="{{ route('public_br') }}" class="font-semibold underline hover:text-amber-900">Batch Representative (BR)</a> for batch-specific queries, registration issues, or any other support.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
