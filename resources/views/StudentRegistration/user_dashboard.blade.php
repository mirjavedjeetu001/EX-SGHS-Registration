@extends('Home.app')
@section('title') My Profile @endsection
@section('content')
<?php $date = explode("-", $loggeduserinfo->DoB); ?>

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ activeTab: 'profile', editing: false }">

    {{-- Alerts --}}
    @if(session('success'))
    <div class="alert-success mb-6 animate-slide-up">
        <div class="flex items-center gap-3">
            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif
    @if(session('fail'))
    <div class="alert-error mb-6 animate-slide-up">
        <div class="flex items-center gap-3">
            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <span>{{ session('fail') }}</span>
        </div>
    </div>
    @endif

    {{-- ===== PROFILE HEADER CARD ===== --}}
    <div class="relative rounded-3xl overflow-hidden mb-8 animate-fade-in">
        {{-- Gradient Background --}}
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-700"></div>
        {{-- Decorative Pattern --}}
        <div class="absolute inset-0 opacity-10" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='1' cy='1' r='1' fill='white'/%3E%3C/svg%3E&quot;);"></div>
        {{-- Decorative Blobs --}}
        <div class="absolute -top-20 -right-20 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-purple-400/20 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 right-1/4 w-40 h-40 bg-blue-300/10 rounded-full blur-2xl"></div>

        <div class="relative p-6 sm:p-8 lg:p-10">
            <div class="flex flex-col sm:flex-row items-center gap-6 lg:gap-8">
                {{-- Photo --}}
                <div class="relative group flex-shrink-0">
                    <div class="absolute -inset-1 bg-gradient-to-r from-white/30 to-white/10 rounded-2xl blur-sm group-hover:blur-md transition-all duration-500"></div>
                    <img loading="lazy" class="relative w-28 h-28 lg:w-32 lg:h-32 rounded-2xl object-cover border-4 border-white/30 shadow-2xl shadow-black/20 transition-transform duration-500 group-hover:scale-105"
                         src="{{ asset('Uploads/'.$loggeduserinfo->FilePath) }}?v={{ $loggeduserinfo->updated_at?->timestamp ?? time() }}" alt="Profile Photo"
                         onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                    {{-- Online Indicator --}}
                    <div class="absolute -bottom-1 -right-1 w-7 h-7 bg-green-400 rounded-full border-[3px] border-white shadow-lg flex items-center justify-center">
                        <div class="w-2 h-2 bg-white rounded-full"></div>
                    </div>
                </div>

                {{-- Info --}}
                <div class="text-center sm:text-left flex-1">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight">
                        {{ $loggeduserinfo->FullName }}
                    </h1>
                    <p class="text-blue-200 text-sm mt-1.5 flex items-center gap-2 justify-center sm:justify-start">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ $loggeduserinfo->Email }}
                    </p>

                    {{-- Badges --}}
                    <div class="flex flex-wrap items-center gap-2 mt-4 justify-center sm:justify-start">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-sm border border-white/20 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Batch {{ $loggeduserinfo->Batch }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-sm border border-white/20 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                            ID: {{ $loggeduserinfo->UserId }}
                        </span>

                        @if($loggeduserinfo->br_status == 1)
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-400/30 text-amber-100 border border-amber-300/30 shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                Batch Representative
                            </span>
                        @elseif($loggeduserinfo->br_status == 2)
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-purple-400/30 text-purple-100 border border-purple-300/30 shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Admin & Moderator
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-green-400/25 text-green-100 border border-green-300/20 shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Member
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Edit Button --}}
                <div class="sm:ml-auto flex-shrink-0">
                    <button @click="editing = !editing"
                            class="px-6 py-3 bg-white/15 hover:bg-white/25 text-white rounded-2xl text-sm font-bold backdrop-blur-sm transition-all duration-300 border border-white/25 shadow-lg shadow-black/10 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0">
                        <span x-show="!editing" class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit Profile
                        </span>
                        <span x-show="editing" x-cloak class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Cancel
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PROFILE VIEW ===== --}}
    <div x-show="!editing" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Personal Information (2 cols) --}}
            <div class="lg:col-span-2 animate-slide-up">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50/80 to-white">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            Personal Information
                        </h3>
                    </div>
                    <div class="p-6 lg:p-8">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                            {{-- Full Name --}}
                            <div class="group">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    Full Name
                                </dt>
                                <dd class="text-sm font-bold text-gray-900 group-hover:text-indigo-700 transition-colors duration-200">{{ $loggeduserinfo->FullName }}</dd>
                            </div>
                            {{-- Phone --}}
                            <div class="group">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    Mobile Number
                                </dt>
                                <dd class="text-sm font-bold text-gray-900">{{ $loggeduserinfo->PhoneNumber }}</dd>
                            </div>
                            {{-- Email --}}
                            <div class="group">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    Email Address
                                </dt>
                                <dd class="text-sm text-gray-900">{{ $loggeduserinfo->Email }}</dd>
                            </div>
                            {{-- DOB --}}
                            <div class="group">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Date of Birth
                                </dt>
                                <dd class="text-sm text-gray-900">{{ $loggeduserinfo->DoB }}</dd>
                            </div>
                            {{-- Blood Group --}}
                            <div class="group">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                    Blood Group
                                </dt>
                                <dd class="mt-1">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-red-50 text-red-700 border border-red-100 shadow-sm">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                                        {{ $loggeduserinfo->BloodGroup }}
                                    </span>
                                </dd>
                            </div>
                            {{-- Batch --}}
                            <div class="group">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    Batch
                                </dt>
                                <dd class="text-sm font-bold text-indigo-600">{{ $loggeduserinfo->Batch }}</dd>
                            </div>
                            {{-- Profession --}}
                            <div class="group">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    Profession
                                </dt>
                                <dd class="text-sm text-gray-900">{{ $loggeduserinfo->Profession }}</dd>
                            </div>
                            {{-- Profession Details --}}
                            <div class="group">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Profession Details
                                </dt>
                                <dd class="text-sm text-gray-900">{{ $loggeduserinfo->ProfessionDetails ?: '—' }}</dd>
                            </div>
                            {{-- Present Address --}}
                            <div class="sm:col-span-2 group">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Present Address
                                </dt>
                                <dd class="text-sm text-gray-900">{{ $loggeduserinfo->PresentAddress }}</dd>
                            </div>
                            {{-- Permanent Address --}}
                            <div class="sm:col-span-2 group">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    Permanent Address
                                </dt>
                                <dd class="text-sm text-gray-900">{{ $loggeduserinfo->ParmanentAddress }}</dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payment History (1 col) --}}
            <div class="animate-slide-up" style="animation-delay: 0.1s;">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50/80 to-white">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </span>
                            Payment History
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-50">
                        {{-- Registration Fee --}}
                        <div class="px-6 py-4 flex items-center gap-4 group hover:bg-gray-50/50 transition-colors duration-200">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-100 transition-colors duration-200">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900">Registration Fee</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ date('d M Y', strtotime($loggeduserinfo->created_at)) }}</p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-extrabold bg-green-50 text-green-700 border border-green-100 shadow-sm">
                                ৳{{ $loggeduserinfo->Amount }}
                            </span>
                        </div>

                        {{-- Donation (if exists) --}}
                        @if($loggeduserinfo->AmountExt)
                        <div class="px-6 py-4 flex items-center gap-4 group hover:bg-gray-50/50 transition-colors duration-200">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-100 transition-colors duration-200">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900">Donation</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ date('d M Y', strtotime($loggeduserinfo->created_at)) }}</p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-extrabold bg-green-50 text-green-700 border border-green-100 shadow-sm">
                                ৳{{ $loggeduserinfo->AmountExt }}
                            </span>
                        </div>
                        @endif

                        {{-- Donation Info Loop --}}
                        @foreach($donation_info as $donation)
                        @if($donation->phone == $loggeduserinfo->PhoneNumber)
                        <div class="px-6 py-4 flex items-center gap-4 group hover:bg-gray-50/50 transition-colors duration-200">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center flex-shrink-0 group-hover:bg-purple-100 transition-colors duration-200">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900">{{ $donation->category }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ date('d M Y', strtotime($donation->created_at)) }}</p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-extrabold bg-green-50 text-green-700 border border-green-100 shadow-sm">
                                ৳{{ $donation->donation_amount }}
                            </span>
                        </div>
                        @endif
                        @endforeach

                        {{-- Event Registrations --}}
                        @if(isset($event_registrations))
                        @foreach($event_registrations as $event_reg)
                        <div class="px-6 py-4 flex items-center gap-4 group hover:bg-gray-50/50 transition-colors duration-200">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center flex-shrink-0 group-hover:bg-indigo-100 transition-colors duration-200">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900">{{ $event_reg->event->title ?? 'Event Registration' }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ date('d M Y', strtotime($event_reg->created_at)) }}
                                    @if($event_reg->donation_amount > 0)
                                        <span class="text-emerald-500">• Donation: ৳{{ number_format($event_reg->donation_amount) }}</span>
                                    @endif
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-extrabold {{ $event_reg->payment_status === 'paid' ? 'bg-green-50 text-green-700 border border-green-100' : ($event_reg->payment_status === 'free' ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'bg-amber-50 text-amber-700 border border-amber-100') }} shadow-sm">
                                @if($event_reg->payment_status === 'free')
                                    Free
                                @else
                                    ৳{{ number_format($event_reg->total_amount ?? 0) }}
                                @endif
                            </span>
                        </div>
                        @endforeach
                        @endif

                        {{-- Empty State --}}
                        @if(!$loggeduserinfo->Amount && !$loggeduserinfo->AmountExt && $donation_info->where('phone', $loggeduserinfo->PhoneNumber)->count() == 0 && (!isset($event_registrations) || $event_registrations->count() == 0))
                        <div class="px-6 py-10 text-center">
                            <svg class="w-12 h-12 mx-auto text-gray-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <p class="text-sm text-gray-400">No payments yet</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== DIGITAL ID CARD ===== --}}
        <div class="mt-8 animate-slide-up" style="animation-delay: 0.2s;">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden hover:shadow-md transition-shadow duration-300">
                <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50/80 to-white">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                        </span>
                        Your Digital ID Card
                    </h3>
                </div>
                <div class="p-6 lg:p-8">
                    @if(isset($idCardPath) && $idCardPath)
                    <div class="flex flex-col items-center">
                        <div class="relative group">
                            <div class="absolute -inset-2 bg-gradient-to-r from-indigo-200 via-blue-200 to-purple-200 rounded-2xl blur-md opacity-50 group-hover:opacity-75 transition-opacity duration-300"></div>
                            <img loading="lazy" 
                                 src="{{ asset($idCardPath) }}?v={{ time() }}" 
                                 alt="Your ID Card"
                                 class="relative max-w-full h-auto rounded-xl shadow-xl border-4 border-white"
                                 style="max-height: 400px;">
                        </div>
                        <a href="{{ asset($idCardPath) }}" 
                           download="{{ $loggeduserinfo->UserId }}_idcard.jpg"
                           class="mt-6 inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 hover:shadow-xl hover:from-indigo-700 hover:to-blue-700 transition-all duration-300 hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download ID Card
                        </a>
                    </div>
                    @else
                    <div class="text-center py-8">
                        <div class="w-20 h-20 mx-auto bg-amber-50 rounded-2xl flex items-center justify-center mb-4">
                            <svg class="w-10 h-10 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-700 mb-2">ID Card Pending</h4>
                        <p class="text-sm text-gray-500 max-w-sm mx-auto">Your digital ID card is being prepared and will be available here once generated by the admin.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===== EDIT PROFILE FORM ===== --}}
    <div x-show="editing" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden">
            {{-- Edit Header --}}
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-indigo-50/80 via-blue-50/50 to-white">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </span>
                    Edit Your Profile
                </h3>
            </div>

            <div class="p-6 sm:p-8">
                <form id="my_form" enctype="multipart/form-data" action="{{ url('updateStudent') }}" method="post">
                    {!! csrf_field() !!}

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                        {{-- Column 1: Photo Upload --}}
                        <div class="text-center">
                            <div class="relative inline-block group">
                                <div class="absolute -inset-1 bg-gradient-to-r from-indigo-200 to-blue-200 rounded-2xl blur-sm opacity-50 group-hover:opacity-75 transition-opacity duration-300"></div>
                                <img loading="lazy" class="relative w-36 h-44 rounded-2xl object-cover border-2 border-white shadow-lg"
                                     src="{{ asset('Uploads/'.$loggeduserinfo->FilePath) }}?v={{ $loggeduserinfo->updated_at?->timestamp ?? time() }}" id="FilePath_Span" alt="Photo">
                            </div>
                            <div class="mt-4">
                                <label class="cursor-pointer inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-indigo-50 to-blue-50 text-indigo-700 rounded-xl text-sm font-semibold
                                             hover:from-indigo-100 hover:to-blue-100 transition-all duration-300 border border-indigo-100 shadow-sm hover:shadow group">
                                    <svg class="w-4 h-4 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Change Photo
                                    <input type="file" accept="image/*" id="src" name="FilePath" class="hidden">
                                </label>
                            </div>
                            <p class="text-xs text-gray-400 mt-2">Max 512 KB · JPG, PNG</p>
                            <img src="#" id="target" class="mt-4 w-24 h-32 object-cover rounded-xl border-2 border-indigo-100 mx-auto hidden shadow-sm" alt="Preview">
                        </div>

                        {{-- Column 2: Main Fields --}}
                        <div class="space-y-5">
                            <div>
                                <label class="form-label">Full Name</label>
                                <input type="text" name="FullName" class="form-input" value="{{ $loggeduserinfo->FullName }}">
                            </div>
                            <div>
                                <label class="form-label">Mobile Number</label>
                                <input type="text" name="PhoneNumber" class="form-input bg-gray-50 cursor-not-allowed opacity-75" value="{{ $loggeduserinfo->PhoneNumber }}" readonly>
                                <p class="form-hint mt-1">Phone number cannot be changed</p>
                            </div>
                            <div>
                                <label class="form-label">Email</label>
                                <input type="email" name="Email" class="form-input" value="{{ $loggeduserinfo->Email }}">
                            </div>
                            <div>
                                <label class="form-label">Shift</label>
                                <select name="shift" class="form-select">
                                    <option value="">Select Shift</option>
                                    <option value="NotApplicable" {{ $loggeduserinfo->shift=='NotApplicable' ? 'selected' : '' }}>Not Applicable</option>
                                    <option value="Morning" {{ $loggeduserinfo->shift=='Morning' ? 'selected' : '' }}>Morning</option>
                                    <option value="Day" {{ $loggeduserinfo->shift=='Day' ? 'selected' : '' }}>Day</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Present Address</label>
                                <input type="text" name="PresentAddress" class="form-input" value="{{ $loggeduserinfo->PresentAddress }}">
                            </div>
                            <div>
                                <label class="form-label">Permanent Address</label>
                                <input type="text" name="ParmanentAddress" class="form-input" value="{{ $loggeduserinfo->ParmanentAddress }}">
                            </div>
                        </div>

                        {{-- Column 3: Extra Fields --}}
                        <div class="space-y-5">
                            <div>
                                <label class="form-label">Profession</label>
                                <select name="Profession" class="form-select">
                                    <option value="{{ $loggeduserinfo->Profession }}" selected>{{ $loggeduserinfo->Profession }}</option>
                                    <option value="">Select Profession</option>
                                    @foreach(['Accountant','Advocate','Advocate (High Court Division)','Advocate (Appellate Division)','Advisor','Armed Forces (Navy)','Armed Forces (Air Force)','Armed Forces (Army)','Assistant Professor','Associate Professor','Architect','Artist','Author','Banker','Barrister at Law','BCS Cadre Administration','BGB','Brand Adviser','Business','Chartered Accountant','Dentist','Dependent','Doctor','Engineer','Executive/ officer international organization','Executive / Officer NGO','Farmer','Government Service','Journalist','Judge','Justice (High Court Division)','Justice (Appellate Division)','Lecturer','Mariner','Merchandiser','Pharmacist','Police','Politician','Private Service','Professor','Researcher','Retired(Government Service)','Retired(Private Service)','Scientist','Self Employed','Semi Government Service','Senior Advocate','Student','Teacher (BCS Cadre)','Teacher (College)','Teacher (Primary School)','Teacher (High School)','Teacher (Madrasa)','Unemployed','Veterinary doctor (Vet)','IT','Freelancer','Others'] as $prof)
                                    <option value="{{ $prof }}">{{ $prof }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Profession Details</label>
                                <input type="text" name="ProfessionDetails" class="form-input" value="{{ $loggeduserinfo->ProfessionDetails }}">
                            </div>
                            <div>
                                <label class="form-label">Blood Group</label>
                                <select name="BloodGroup" class="form-select">
                                    <option value="">Select Group</option>
                                    @foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg)
                                    <option value="{{ $bg }}" {{ $loggeduserinfo->BloodGroup==$bg ? 'selected' : '' }}>{{ $bg }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="DoB" class="form-input" value="{{ $loggeduserinfo->DoB }}">
                            </div>
                            <div>
                                <label class="form-label">Batch</label>
                                <input type="text" name="Batch" class="form-input bg-gray-50 cursor-not-allowed opacity-75" value="{{ $loggeduserinfo->Batch }}" readonly>
                                <p class="form-hint mt-1">Batch cannot be changed</p>
                            </div>
                            <div>
                                <label class="form-label">Password</label>
                                <input type="text" name="password" class="form-input" value="{{ $loggeduserinfo->password }}">
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="type" value="">

                    {{-- Action Buttons --}}
                    <div class="flex flex-col sm:flex-row items-center gap-3 mt-8 pt-6 border-t border-gray-100">
                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl text-sm font-bold
                                       shadow-lg shadow-indigo-500/25 hover:shadow-xl hover:shadow-indigo-500/30
                                       hover:-translate-y-0.5 active:translate-y-0
                                       transition-all duration-300 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Save Changes
                        </button>
                        <button type="button" @click="editing = false"
                                class="w-full sm:w-auto px-8 py-3 bg-gray-100 text-gray-700 rounded-xl text-sm font-bold
                                       hover:bg-gray-200 transition-all duration-200 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('footer')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
    var src = document.getElementById("src");
    var target = document.getElementById("target");
    var mainImg = document.getElementById("FilePath_Span");
    if(src){
        src.addEventListener("change", function(){
            var fr = new FileReader();
            fr.onload = function(e){ 
                // Show preview
                target.src = e.target.result; 
                target.classList.remove('hidden');
                // Also update the main form image
                if(mainImg) {
                    mainImg.src = e.target.result;
                }
            };
            fr.readAsDataURL(src.files[0]);
        });
    }
});
</script>
@endpush
@stop
