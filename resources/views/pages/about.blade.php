@extends('Home.app')
@section('title', 'About Us')
@section('content')

<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    {{-- Hero --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-purple-700 via-indigo-700 to-blue-800">
        <div class="absolute inset-0 opacity-10" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='1' cy='1' r='1' fill='white'/%3E%3C/svg%3E&quot;);"></div>
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-purple-400/10 rounded-full blur-3xl"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 relative">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-white/10 backdrop-blur-sm mb-6 shadow-lg">
                    <img src="{{ asset('Uploads/Banner/1704208549.png') }}" alt="EX-SGHS" class="w-14 h-14 rounded-xl" loading="lazy">
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">About EX-SGHS</h1>
                <p class="mt-3 text-purple-200 text-sm sm:text-base max-w-2xl mx-auto">Ex-Students' Association of Satkhira Govt. High School — Reuniting generations, building futures.</p>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-10">

        {{-- Mission --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
            <div class="p-6 sm:p-10">
                <div class="flex items-start gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-100 to-indigo-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-3">Our Mission</h2>
                        <p class="text-gray-600 leading-relaxed">EX-SGHS is a non-profit organisation dedicated to reuniting ex-students of Satkhira Govt. High School — one of the most prestigious educational institutions in the Satkhira district. We aim to foster a strong alumni network that supports education, community development, and lifelong connections among graduates spanning over six decades.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- What We Do --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
            <div class="p-6 sm:p-10">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </span>
                    What We Do
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-5 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-sm mb-1">Alumni Network</h3>
                        <p class="text-sm text-gray-600">Connect with classmates, Batch Representatives, and fellow alumni across Bangladesh and beyond.</p>
                    </div>
                    <div class="p-5 bg-gradient-to-br from-emerald-50 to-green-50 rounded-xl border border-emerald-100">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-sm mb-1">Events & Reunions</h3>
                        <p class="text-sm text-gray-600">Regular events, gatherings, and reunions to celebrate our shared heritage and memories.</p>
                    </div>
                    <div class="p-5 bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl border border-amber-100">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-sm mb-1">CSR & Donations</h3>
                        <p class="text-sm text-gray-600">Community service activities, donations, and support for education-related causes.</p>
                    </div>
                    <div class="p-5 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl border border-purple-100">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-sm mb-1">Digital ID Cards</h3>
                        <p class="text-sm text-gray-600">Official digital membership cards for all registered ex-students.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistics --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition-shadow duration-300">
                <p class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-blue-600 bg-clip-text text-transparent">2,243+</p>
                <p class="text-xs font-semibold text-gray-500 mt-1 uppercase tracking-wide">Members</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition-shadow duration-300">
                <p class="text-3xl font-extrabold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">60+</p>
                <p class="text-xs font-semibold text-gray-500 mt-1 uppercase tracking-wide">Batches</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition-shadow duration-300">
                <p class="text-3xl font-extrabold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">11+</p>
                <p class="text-xs font-semibold text-gray-500 mt-1 uppercase tracking-wide">Events</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition-shadow duration-300">
                <p class="text-3xl font-extrabold bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">1962</p>
                <p class="text-xs font-semibold text-gray-500 mt-1 uppercase tracking-wide">Since</p>
            </div>
        </div>

        {{-- School History --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
            <div class="p-6 sm:p-10">
                <div class="flex items-start gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-100 to-orange-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-3">About Satkhira Govt. High School</h2>
                        <p class="text-gray-600 leading-relaxed mb-3">Satkhira Govt. High School is one of the oldest and most reputed educational institutions in Satkhira district, established to provide quality education to the youth of the region. Over the decades, it has produced countless graduates who have excelled in various fields nationally and internationally.</p>
                        <p class="text-gray-600 leading-relaxed">The EX-SGHS association was formed to keep the spirit of the school alive among its graduates, fostering connections and giving back to the institution and community that shaped us.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Technology --}}
        <div class="p-6 bg-gradient-to-r from-gray-900 to-gray-800 rounded-2xl text-white">
            <div class="flex items-start gap-5">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </div>
                <div>
                    <p class="font-bold text-sm mb-1">Designed & Developed by</p>
                    <a href="https://metasoftinfo.com/" target="_blank" rel="noopener" class="text-blue-400 font-bold hover:text-blue-300 transition-colors">Metasoft Info</a>
                    <p class="text-gray-400 text-xs mt-2">Built with modern technology to serve the EX-SGHS community efficiently</p>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
