@extends('Admin.master')
@section('title')Dashboard@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Welcome back! Here's what's happening today.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Total Registrations</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ $total_registration }}</p>
            </div>
            <div class="stat-icon bg-blue-100">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="badge-blue">All Time</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Today's Registrations</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ $todayRegCount }}</p>
            </div>
            <div class="stat-icon bg-green-100">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="badge-green">Today</span>
        </div>
    </div>
</div>

<div class="mt-8 card">
    <div class="card-header">
        <h2 class="text-lg font-semibold text-gray-800">Quick Overview</h2>
    </div>
    <div class="card-body">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="flex items-center p-4 bg-blue-50 rounded-xl border border-blue-100">
                <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-full bg-blue-600">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-blue-600 font-medium">Total Members</p>
                    <p class="text-2xl font-bold text-blue-800">{{ $total_registration }}</p>
                </div>
            </div>
            <div class="flex items-center p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-full bg-emerald-600">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-emerald-600 font-medium">Registered Today</p>
                    <p class="text-2xl font-bold text-emerald-800">{{ $todayRegCount }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
