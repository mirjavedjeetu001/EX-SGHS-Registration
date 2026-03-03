@extends('Admin.master')
@section('title', 'Edit Event')

@push('header')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    /* ═══════════════════════════════════════════
       PREMIUM EVENT FORM — Ultra Modern Design
       ═══════════════════════════════════════════ */

    /* Animated Background */
    .hero-section {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, transparent 70%);
        border-radius: 50%;
        animation: float-slow 15s ease-in-out infinite;
    }
    .hero-section::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(168,85,247,0.12) 0%, transparent 70%);
        border-radius: 50%;
        animation: float-slow 12s ease-in-out infinite reverse;
    }
    @keyframes float-slow {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(30px, -20px) scale(1.05); }
    }

    /* Glass Card */
    .glass-card {
        background: rgba(255, 255, 255, 0.97);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(226,232,240,0.8);
        border-radius: 1.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 8px 32px rgba(0,0,0,0.06);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .glass-card:hover {
        box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 12px 40px rgba(0,0,0,0.08);
        transform: translateY(-1px);
    }
    .glass-card-header {
        display: flex; align-items: center; gap: 1rem;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        position: relative;
    }
    .glass-card-header::after {
        content: '';
        position: absolute; bottom: 0; left: 1.5rem; right: 1.5rem; height: 1px;
        background: linear-gradient(90deg, transparent, rgba(99,102,241,0.15), transparent);
    }
    .glass-card-body { padding: 1.5rem; }

    /* Step Badge */
    .step-badge {
        width: 2.75rem; height: 2.75rem; border-radius: 0.875rem;
        display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 700; font-size: 0.875rem;
        position: relative; flex-shrink: 0;
    }
    .step-badge::before {
        content: ''; position: absolute; inset: -2px;
        border-radius: 1rem; background: inherit; opacity: 0.2; filter: blur(6px);
    }

    /* Inputs */
    .form-field { position: relative; }
    .form-field > label {
        display: block; font-size: 0.8125rem; font-weight: 600;
        color: #374151; margin-bottom: 0.5rem; letter-spacing: -0.01em;
    }
    .form-field > label .req { color: #ef4444; margin-left: 2px; }
    .form-field > label .hint { font-size: 0.75rem; color: #9ca3af; font-weight: 400; margin-left: 0.25rem; }
    .fi {
        width: 100%; padding: 0.75rem 1rem 0.75rem 2.75rem;
        background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 0.75rem;
        color: #1e293b; font-size: 0.875rem; transition: all 0.2s ease; outline: none;
    }
    .fi:hover { border-color: #cbd5e1; background: #f1f5f9; }
    .fi:focus { border-color: #818cf8; background: #fff; box-shadow: 0 0 0 4px rgba(99,102,241,0.08); }
    .fi.has-error { border-color: #fca5a5; background: #fef2f2; }
    .fi.has-error:focus { border-color: #f87171; box-shadow: 0 0 0 4px rgba(239,68,68,0.08); }
    .fi-plain { padding-left: 1rem; }
    .fi-icon {
        position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%);
        color: #94a3b8; pointer-events: none; transition: color 0.2s;
    }
    .fi:focus ~ .fi-icon { color: #6366f1; }

    /* Toggle */
    .toggle-row {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1rem 1.25rem; border-radius: 0.875rem;
        transition: all 0.2s; border: 1.5px solid transparent;
    }
    .toggle-row:hover { background: #f8fafc; }
    .toggle-switch-v2 {
        position: relative; width: 3.25rem; height: 1.75rem; border-radius: 999px;
        cursor: pointer; transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
        flex-shrink: 0; border: none; outline: none;
    }
    .toggle-switch-v2[data-state="on"] { background: #4f46e5; }
    .toggle-switch-v2[data-state="off"] { background: #d1d5db; }
    .toggle-switch-v2:focus-visible { box-shadow: 0 0 0 3px rgba(79,70,229,0.2); }
    .toggle-dot {
        position: absolute; top: 2px; left: 2px; width: 1.5rem; height: 1.5rem;
        background: white; border-radius: 50%; box-shadow: 0 1px 3px rgba(0,0,0,0.15);
        transition: transform 0.25s cubic-bezier(0.4,0,0.2,1);
    }
    .toggle-switch-v2[data-state="on"] .toggle-dot { transform: translateX(1.5rem); }
    .toggle-switch-v2[data-state="on"].toggle-green { background: #16a34a; }
    .toggle-switch-v2[data-state="on"].toggle-blue { background: #2563eb; }
    .toggle-switch-v2[data-state="on"].toggle-amber { background: #d97706; }
    .toggle-switch-v2[data-state="on"].toggle-pink { background: #db2777; }
    .toggle-switch-v2[data-state="on"].toggle-teal { background: #0d9488; }
    .toggle-switch-v2[data-state="on"].toggle-emerald { background: #10b981; }

    /* Upload */
    .upload-zone {
        position: relative; border: 2px dashed #d1d5db; border-radius: 1rem;
        padding: 2rem 1.5rem; text-align: center; cursor: pointer;
        transition: all 0.25s; background: linear-gradient(135deg, #fefefe, #f8fafc);
    }
    .upload-zone:hover { border-color: #818cf8; background: linear-gradient(135deg, #eef2ff, #f5f3ff); }
    .upload-zone.drag-active { border-color: #6366f1; background: #eef2ff; transform: scale(1.01); }
    .upload-zone.has-file { border-style: solid; border-color: #34d399; background: linear-gradient(135deg, #ecfdf5, #f0fdf4); }

    /* Current Image */
    .current-img-box {
        position: relative; border-radius: 1rem; overflow: hidden;
        border: 1.5px solid #e2e8f0; margin-bottom: 1rem;
    }
    .current-img-box img { width: 100%; height: 11rem; object-fit: cover; }
    .current-img-badge {
        position: absolute; top: 0.625rem; left: 0.625rem;
        padding: 0.25rem 0.75rem; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);
        color: white; font-size: 0.6875rem; font-weight: 600; border-radius: 0.5rem;
    }

    /* Summernote */
    .note-editor.note-frame { border: 1.5px solid #e2e8f0 !important; border-radius: 0.75rem !important; overflow: hidden !important; box-shadow: none !important; }
    .note-editor .note-toolbar { background: #f8fafc !important; border-bottom: 1px solid #e2e8f0 !important; padding: 0.5rem !important; }
    .note-editor .note-editing-area .note-editable { padding: 1rem 1.25rem !important; color: #1e293b !important; font-size: 0.875rem !important; }
    .note-btn { background: white !important; border: 1px solid #e2e8f0 !important; border-radius: 0.5rem !important; color: #475569 !important; }
    .note-btn:hover { background: #f1f5f9 !important; }
    .note-btn.active { background: #eef2ff !important; border-color: #a5b4fc !important; color: #4338ca !important; }

    /* Date Picker */
    .ui-datepicker { background: white !important; border-radius: 0.75rem !important; box-shadow: 0 20px 60px rgba(0,0,0,0.12) !important; border: 1px solid #e2e8f0 !important; padding: 0.75rem !important; }
    .ui-datepicker-header { background: linear-gradient(135deg, #4f46e5, #7c3aed) !important; color: white !important; border-radius: 0.5rem !important; margin-bottom: 0.5rem !important; }
    .ui-datepicker td a { border-radius: 0.5rem !important; }
    .ui-datepicker td a:hover { background: #eef2ff !important; }
    .ui-datepicker td a.ui-state-active { background: #4f46e5 !important; color: white !important; }

    /* Custom Field Card */
    .cf-card {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border: 1.5px solid #e2e8f0; border-radius: 0.875rem;
        padding: 1.25rem; position: relative; transition: all 0.2s;
    }
    .cf-card:hover { border-color: #c7d2fe; box-shadow: 0 4px 12px rgba(99,102,241,0.06); }
    .cf-handle { position: absolute; top: 0.75rem; right: 0.75rem; display: flex; align-items: center; gap: 0.5rem; }
    .cf-badge { font-size: 0.625rem; font-weight: 700; color: #94a3b8; font-family: monospace; letter-spacing: 0.05em; padding: 0.125rem 0.5rem; background: white; border-radius: 0.375rem; border: 1px solid #e2e8f0; }
    .cf-del {
        width: 1.75rem; height: 1.75rem; border-radius: 0.5rem;
        background: #fef2f2; color: #ef4444; border: 1px solid #fecaca;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; opacity: 0; transition: all 0.2s;
    }
    .cf-card:hover .cf-del { opacity: 1; }
    .cf-del:hover { background: #fee2e2; border-color: #fca5a5; }

    /* Floating Bar */
    .floating-bar {
        position: sticky; bottom: 1rem; z-index: 40;
        background: rgba(255,255,255,0.85); backdrop-filter: blur(16px) saturate(180%);
        border: 1px solid rgba(226,232,240,0.8); border-radius: 1rem;
        box-shadow: 0 8px 32px rgba(0,0,0,0.08), 0 0 0 1px rgba(255,255,255,0.6) inset;
        padding: 1rem 1.5rem;
    }

    /* Animations */
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .animate-card { animation: slideUp 0.4s ease-out backwards; }
    .delay-1 { animation-delay: 0.05s; } .delay-2 { animation-delay: 0.1s; }
    .delay-3 { animation-delay: 0.15s; } .delay-4 { animation-delay: 0.2s; }
    .delay-5 { animation-delay: 0.25s; } .delay-6 { animation-delay: 0.3s; }

    @media (max-width: 1023px) { .floating-bar { position: relative; bottom: auto; } }
</style>
@endpush

@section('content')
{{-- HERO HEADER --}}
<div class="hero-section rounded-2xl p-6 sm:p-8 mb-8 animate-card">
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-indigo-300/80 text-sm mb-2">
                <a href="{{ route('event.view') }}" class="hover:text-white transition-colors">Events</a>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-white/90">Edit</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Edit Event</h1>
            <p class="text-indigo-200/70 text-sm mt-1.5">Updating &ldquo;{{ Str::limit($event->title, 40) }}&rdquo;</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="hidden sm:flex items-center gap-3 bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2.5 border border-white/10">
                <span class="text-white font-mono font-bold text-xs">#{{ $event->id }}</span>
                <span class="w-px h-5 bg-white/20"></span>
                <span class="text-indigo-200/70 text-xs">{{ $event->created_at ? $event->created_at->format('M d, Y') : '' }}</span>
            </div>
            <a href="{{ route('event.view') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/10 backdrop-blur-sm text-white border border-white/20 rounded-xl text-sm font-medium hover:bg-white/20 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back
            </a>
        </div>
    </div>
</div>

@if(Session::has('success'))
<div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3 animate-card">
    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0">
        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    </div>
    <p class="text-emerald-800 font-medium text-sm">{{ Session::get('success') }}</p>
</div>
@endif

<form action="{{ route('event.edit', [$event->id]) }}" method="POST" enctype="multipart/form-data" id="eventForm">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">

        {{-- LEFT COLUMN --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- 1. BASIC INFO --}}
            <div class="glass-card animate-card delay-1">
                <div class="glass-card-header">
                    <div class="step-badge bg-gradient-to-br from-indigo-500 to-indigo-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Basic Information</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Event title, venue & ordering</p>
                    </div>
                    <span class="ml-auto text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-lg">Step 1</span>
                </div>
                <div class="glass-card-body space-y-5">
                    <div class="form-field">
                        <label for="title">Event Title <span class="req">*</span></label>
                        <div class="relative">
                            <input type="text" id="title" name="title" value="{{ $event->title ?? old('title') }}" class="fi {{ $errors->has('title') ? 'has-error' : '' }}" placeholder="e.g. Annual Reunion 2026">
                            <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        </div>
                        @error('title')<p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                    </div>
                    <div class="form-field">
                        <label for="category">Category <span class="req">*</span></label>
                        <div class="relative">
                            <select id="category" name="category" class="fi {{ $errors->has('category') ? 'has-error' : '' }}">
                                <option value="1" {{ ($event->category ?? old('category', 1)) == 1 ? 'selected' : '' }}>Event</option>
                                <option value="2" {{ ($event->category ?? old('category')) == 2 ? 'selected' : '' }}>General</option>
                            </select>
                            <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        </div>
                        <p class="text-xs text-gray-400 mt-1"><strong>Event</strong> = shows on public events page. <strong>General</strong> = only accessible via direct link, not listed publicly.</p>
                        @error('category')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="form-field">
                            <label for="place">Event Venue <span class="req">*</span></label>
                            <div class="relative">
                                <input type="text" id="place" name="place" value="{{ $event->place ?? old('place') }}" class="fi {{ $errors->has('place') ? 'has-error' : '' }}" placeholder="e.g. School Auditorium">
                                <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            @error('place')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-field">
                            <label for="sequence">Display Order <span class="hint">(optional)</span></label>
                            <div class="relative">
                                <input type="number" min="0" id="sequence" name="sequence" value="{{ $event->sequence ?? old('sequence') }}" class="fi {{ $errors->has('sequence') ? 'has-error' : '' }}" placeholder="0">
                                <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                            </div>
                            @error('sequence')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. DATE & SCHEDULE --}}
            <div class="glass-card animate-card delay-2">
                <div class="glass-card-header">
                    <div class="step-badge bg-gradient-to-br from-emerald-500 to-teal-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Date & Schedule</h3>
                        <p class="text-xs text-gray-400 mt-0.5">When will this event take place?</p>
                    </div>
                    <span class="ml-auto text-xs font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-lg">Step 2</span>
                </div>
                <div class="glass-card-body">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="form-field">
                            <label for="from_date">Start Date <span class="req">*</span></label>
                            <div class="relative">
                                <input type="text" id="from_date" name="from_date" value="{{ $event->from_date ? $event->from_date->format('Y-m-d') : old('from_date') }}" class="fi {{ $errors->has('from_date') ? 'has-error' : '' }}" placeholder="Select date..." readonly>
                                <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            @error('from_date')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-field">
                            <label for="from_time">Start Time</label>
                            <div class="relative">
                                <input type="time" id="from_time" name="from_time" value="{{ $event->from_time ? \Carbon\Carbon::parse($event->from_time)->format('H:i') : old('from_time') }}" class="fi {{ $errors->has('from_time') ? 'has-error' : '' }}">
                                <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            @error('from_time')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-field">
                            <label for="to_date">End Date <span class="req">*</span></label>
                            <div class="relative">
                                <input type="text" id="to_date" name="to_date" value="{{ $event->to_date ? $event->to_date->format('Y-m-d') : old('to_date') }}" class="fi {{ $errors->has('to_date') ? 'has-error' : '' }}" placeholder="Select date..." readonly>
                                <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            @error('to_date')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-field">
                            <label for="to_time">End Time</label>
                            <div class="relative">
                                <input type="time" id="to_time" name="to_time" value="{{ $event->to_time ? \Carbon\Carbon::parse($event->to_time)->format('H:i') : old('to_time') }}" class="fi {{ $errors->has('to_time') ? 'has-error' : '' }}">
                                <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            @error('to_time')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div id="durationInfo" class="mt-5">
                        <div class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 rounded-xl">
                            <div class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="text-emerald-800 text-sm font-semibold">Duration: <span id="durationText" class="text-emerald-600">-</span></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. REGISTRATION FEE --}}
            <div class="glass-card animate-card delay-3">
                <div class="glass-card-header">
                    <div class="step-badge bg-gradient-to-br from-amber-500 to-orange-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Registration Fee</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Set the fee attendees will pay</p>
                    </div>
                    <span class="ml-auto text-xs font-semibold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-lg">Step 3</span>
                </div>
                <div class="glass-card-body">
                    <div class="max-w-xs">
                        <div class="form-field">
                            <label for="registration_fee">Amount (BDT)</label>
                            <div class="relative">
                                <input type="number" min="0" id="registration_fee" name="registration_fee" value="{{ $event->registration_fee ?? old('registration_fee') }}" class="fi {{ $errors->has('registration_fee') ? 'has-error' : '' }}" placeholder="0">
                                <span class="fi-icon text-base font-bold text-slate-400">৳</span>
                            </div>
                            @error('registration_fee')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <p class="text-xs text-gray-400 mt-2 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Set 0 for free events. Toggle payment requirement in Settings.
                        </p>
                    </div>
                </div>
            </div>

            {{-- 4. DESCRIPTION --}}
            <div class="glass-card animate-card delay-4">
                <div class="glass-card-header">
                    <div class="step-badge bg-gradient-to-br from-violet-500 to-purple-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Event Description</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Provide detailed information about the event</p>
                    </div>
                    <span class="ml-auto text-xs font-semibold text-violet-600 bg-violet-50 px-2.5 py-1 rounded-lg">Step 4</span>
                </div>
                <div class="glass-card-body">
                    <textarea id="description" name="description" class="{{ $errors->has('description') ? 'has-error' : '' }}">{{ $event->description ?? old('description') }}</textarea>
                    @error('description')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- GUEST SETTINGS --}}
            <div class="glass-card animate-card delay-4">
                <div class="glass-card-header">
                    <div class="step-badge bg-gradient-to-br from-teal-500 to-cyan-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Extra Guest Settings</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Allow attendees to bring additional guests</p>
                    </div>
                </div>
                <div class="glass-card-body">
                    <div class="flex items-center justify-between mb-4 p-4 bg-gradient-to-r from-teal-50 to-cyan-50 rounded-xl border border-teal-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-500 to-cyan-600 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Enable Extra Guests</p>
                                <p class="text-xs text-gray-500">Let members add guests with additional fee</p>
                            </div>
                        </div>
                        <button type="button" class="toggle-switch-v2 toggle-teal" data-state="{{ old('guest_enabled', $event->guest_enabled ?? 0) ? 'on' : 'off' }}" data-field="guest_enabled" role="switch"><span class="toggle-dot"></span></button>
                        <input type="hidden" name="guest_enabled" id="guest_enabled" value="{{ old('guest_enabled', $event->guest_enabled ?? 0) }}">
                    </div>
                    
                    <div id="guestSettingsPanel" class="{{ old('guest_enabled', $event->guest_enabled ?? 0) ? '' : 'hidden' }}">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="form-field">
                                <label for="guest_fee">Fee per Guest (৳)</label>
                                <div class="relative">
                                    <input type="number" min="0" step="0.01" id="guest_fee" name="guest_fee" value="{{ old('guest_fee', $event->guest_fee ?? 0) }}" class="fi {{ $errors->has('guest_fee') ? 'has-error' : '' }}" placeholder="500">
                                    <span class="fi-icon text-base font-bold text-slate-400">৳</span>
                                </div>
                                @error('guest_fee')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="max_guests">Maximum Guests</label>
                                <div class="relative">
                                    <input type="number" min="1" max="50" id="max_guests" name="max_guests" value="{{ old('max_guests', $event->max_guests ?? 10) }}" class="fi {{ $errors->has('max_guests') ? 'has-error' : '' }}" placeholder="10">
                                    <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                @error('max_guests')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="guest_label">Label Text</label>
                                <div class="relative">
                                    <input type="text" id="guest_label" name="guest_label" value="{{ old('guest_label', $event->guest_label ?? 'Extra Guests') }}" class="fi {{ $errors->has('guest_label') ? 'has-error' : '' }}" placeholder="Extra Guests">
                                    <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                </div>
                                @error('guest_label')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-xl">
                            <p class="text-xs text-amber-700 flex items-start gap-2">
                                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span><strong>How it works:</strong> Members can add guests using +/- buttons. Total fee = Registration Fee + (Guest Count × Fee per Guest)</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DONATION SETTINGS --}}
            <div class="glass-card animate-card delay-4">
                <div class="glass-card-header">
                    <div class="step-badge bg-gradient-to-br from-emerald-500 to-green-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Donation Settings</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Allow optional donations during registration</p>
                    </div>
                </div>
                <div class="glass-card-body">
                    <div class="flex items-center justify-between mb-4 p-4 bg-gradient-to-r from-emerald-50 to-green-50 rounded-xl border border-emerald-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Enable Donation Option</p>
                                <p class="text-xs text-gray-500">Let members contribute an optional donation</p>
                            </div>
                        </div>
                        <button type="button" class="toggle-switch-v2 toggle-emerald" data-state="{{ old('donation_enabled', $event->donation_enabled ?? 0) ? 'on' : 'off' }}" data-field="donation_enabled" role="switch"><span class="toggle-dot"></span></button>
                        <input type="hidden" name="donation_enabled" id="donation_enabled" value="{{ old('donation_enabled', $event->donation_enabled ?? 0) }}">
                    </div>
                    
                    <div id="donationSettingsPanel" class="{{ old('donation_enabled', $event->donation_enabled ?? 0) ? '' : 'hidden' }}">
                        <div class="form-field">
                            <label for="donation_title">Donation Section Title</label>
                            <div class="relative">
                                <input type="text" id="donation_title" name="donation_title" value="{{ old('donation_title', $event->donation_title ?? 'Support Our Cause') }}" class="fi {{ $errors->has('donation_title') ? 'has-error' : '' }}" placeholder="Support Our Cause" maxlength="200">
                                <svg class="fi-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            </div>
                            @error('donation_title')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div class="mt-4 p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                            <p class="text-xs text-emerald-700 flex items-start gap-2">
                                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span><strong>How it works:</strong> Members can enter any amount they wish to donate. Donation is optional and adds to the total payment amount.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 5. CUSTOM FIELDS --}}
            <div class="glass-card animate-card delay-5">
                <div class="glass-card-header">
                    <div class="step-badge bg-gradient-to-br from-rose-500 to-pink-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Custom Registration Fields</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Manage dynamic fields for the registration form</p>
                    </div>
                    <span class="ml-auto text-xs font-semibold text-rose-600 bg-rose-50 px-2.5 py-1 rounded-lg">Step 5</span>
                </div>
                <div class="glass-card-body">
                    <div id="fieldsContainer" class="space-y-4"></div>
                    <button type="button" id="addFieldBtn" class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-3.5 border-2 border-dashed border-gray-200 text-gray-400 rounded-xl text-sm font-semibold hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50/40 transition-all duration-200 group">
                        <span class="w-7 h-7 rounded-lg bg-gray-100 group-hover:bg-indigo-100 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        </span>
                        Add Custom Field
                    </button>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN --}}
        <div class="space-y-6">
            {{-- IMAGE --}}
            <div class="glass-card animate-card delay-2">
                <div class="glass-card-header">
                    <div class="step-badge bg-gradient-to-br from-pink-500 to-rose-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Event Banner</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Update the cover image</p>
                    </div>
                </div>
                <div class="glass-card-body">
                    @if($event->image)
                    <div class="current-img-box">
                        <img loading="lazy" src="{{ asset('storage/event/' . $event->image) }}" alt="{{ $event->title }}" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                        <span class="current-img-badge">Current Image</span>
                    </div>
                    @endif
                    <div class="upload-zone" id="imageUploadZone">
                        <input type="file" id="image" name="image" accept="image/*" class="hidden">
                        <div id="uploadPlaceholder">
                            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-pink-100 to-violet-100 flex items-center justify-center">
                                <svg class="w-7 h-7 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-700 mb-0.5">{{ $event->image ? 'Upload new image' : 'Click to upload' }}</p>
                            <p class="text-xs text-gray-400">or drag and drop</p>
                            <div class="mt-3 inline-flex items-center gap-1 px-3 py-1 bg-gray-100 rounded-full">
                                <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="text-xs text-gray-500">PNG, JPG up to 4MB</span>
                            </div>
                        </div>
                        <div id="imagePreview" class="hidden">
                            <img id="previewImg" src="" alt="Preview" class="w-full h-48 object-cover rounded-xl mb-3">
                            <p id="fileName" class="text-sm font-medium text-gray-700 truncate"></p>
                            <button type="button" id="removeImage" class="mt-2 inline-flex items-center gap-1 text-xs text-red-500 hover:text-red-700 font-semibold transition-colors">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Cancel new image
                            </button>
                        </div>
                    </div>
                    @error('image')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- SETTINGS --}}
            <div class="glass-card animate-card delay-3">
                <div class="glass-card-header">
                    <div class="step-badge bg-gradient-to-br from-cyan-500 to-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Settings</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Visibility & payment options</p>
                    </div>
                </div>
                <div class="glass-card-body space-y-1">
                    <div class="toggle-row">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Active Status</p>
                                <p class="text-xs text-gray-400">Enable for registration</p>
                            </div>
                        </div>
                        <button type="button" class="toggle-switch-v2 toggle-green" data-state="{{ $event->is_active == 1 ? 'on' : 'off' }}" data-field="is_active" role="switch"><span class="toggle-dot"></span></button>
                        <input type="hidden" name="is_active" id="is_active" value="{{ $event->is_active ?? 1 }}">
                    </div>
                    <div class="toggle-row">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Show on Website</p>
                                <p class="text-xs text-gray-400">Display on public pages</p>
                            </div>
                        </div>
                        <button type="button" class="toggle-switch-v2 toggle-blue" data-state="{{ $event->is_view_on_web == 1 ? 'on' : 'off' }}" data-field="is_view_on_web" role="switch"><span class="toggle-dot"></span></button>
                        <input type="hidden" name="is_view_on_web" id="is_view_on_web" value="{{ $event->is_view_on_web ?? 1 }}">
                    </div>
                    <div class="toggle-row">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Payment Required</p>
                                <p class="text-xs text-gray-400">Charge fee for registration</p>
                            </div>
                        </div>
                        <button type="button" class="toggle-switch-v2 toggle-amber" data-state="{{ $event->is_payment_required == 1 ? 'on' : 'off' }}" data-field="is_payment_required" role="switch"><span class="toggle-dot"></span></button>
                        <input type="hidden" name="is_payment_required" id="is_payment_required" value="{{ $event->is_payment_required ?? 1 }}">
                    </div>
                </div>
            </div>

            {{-- EVENT INFO --}}
            <div class="glass-card animate-card delay-4">
                <div class="p-5">
                    <h4 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Event Details
                    </h4>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-500">Event ID</span>
                            <span class="font-mono font-bold text-gray-800 bg-gray-100 px-2 py-0.5 rounded">#{{ $event->id }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-500">Created</span>
                            <span class="font-medium text-gray-700">{{ $event->created_at ? $event->created_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-500">Last Updated</span>
                            <span class="font-medium text-gray-700">{{ $event->updated_at ? $event->updated_at->format('M d, Y h:i A') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FLOATING SUBMIT --}}
    <div class="floating-bar mt-8 animate-card delay-6">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-900">Save your changes?</p>
                    <p class="text-xs text-gray-400">Review event details before updating</p>
                </div>
            </div>
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <a href="{{ route('event.view') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-gray-100 text-gray-600 rounded-xl font-semibold text-sm hover:bg-gray-200 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Cancel
                </a>
                <button type="submit" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-8 py-2.5 bg-gradient-to-r from-indigo-600 via-indigo-600 to-violet-600 text-white rounded-xl font-bold text-sm hover:from-indigo-700 hover:to-violet-700 focus:ring-4 focus:ring-indigo-200 transition-all duration-200 shadow-lg shadow-indigo-200/50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Update Event
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('footer')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
$(document).ready(function() {
    // Datepickers (no minDate for edit)
    $("#from_date, #to_date").datepicker({
        dateFormat: 'yy-mm-dd', changeMonth: true, changeYear: true,
        onSelect: function() { calculateDuration(); }
    });
    function calculateDuration() {
        const f = $('#from_date').val(), t = $('#to_date').val();
        if (f && t) {
            const days = Math.ceil(Math.abs(new Date(t) - new Date(f)) / 864e5) + 1;
            $('#durationText').text(days + (days === 1 ? ' Day' : ' Days'));
        }
    }
    calculateDuration();

    // Summernote
    $('#description').summernote({
        placeholder: 'Write a detailed description of your event...',
        tabsize: 2, height: 220,
        toolbar: [['style',['style']],['font',['bold','italic','underline','clear']],['para',['ul','ol','paragraph']],['insert',['link','picture']],['view',['codeview','help']]],
        styleTags: ['p','h3','h4','h5'],
        callbacks: { onInit: function(){$('.note-editor').addClass('border-0');} }
    });

    // Toggles
    $('.toggle-switch-v2').on('click', function() {
        const s = $(this).attr('data-state') === 'on' ? 'off' : 'on';
        $(this).attr('data-state', s);
        $('#' + $(this).data('field')).val(s === 'on' ? 1 : 0);
        
        // Toggle guest settings panel
        if ($(this).data('field') === 'guest_enabled') {
            if (s === 'on') {
                $('#guestSettingsPanel').removeClass('hidden').hide().slideDown(200);
            } else {
                $('#guestSettingsPanel').slideUp(200, function() { $(this).addClass('hidden'); });
            }
        }
        // Toggle donation settings panel
        if ($(this).data('field') === 'donation_enabled') {
            if (s === 'on') {
                $('#donationSettingsPanel').removeClass('hidden').hide().slideDown(200);
            } else {
                $('#donationSettingsPanel').slideUp(200, function() { $(this).addClass('hidden'); });
            }
        }
    });

    // Image Upload
    const uz=$('#imageUploadZone'), fi=$('#image'), up=$('#uploadPlaceholder'), ip=$('#imagePreview'), pi=$('#previewImg'), fn=$('#fileName');
    uz.on('click',function(){fi.click();});
    uz.on('dragover',function(e){e.preventDefault();$(this).addClass('drag-active');});
    uz.on('dragleave drop',function(e){e.preventDefault();$(this).removeClass('drag-active');});
    uz.on('drop',function(e){const f=e.originalEvent.dataTransfer.files;if(f.length){fi[0].files=f;showPrev(f[0]);}});
    fi.on('change',function(){if(this.files[0])showPrev(this.files[0]);});
    function showPrev(file){
        if(!file.type.startsWith('image/'))return;
        const r=new FileReader();
        r.onload=function(e){pi.attr('src',e.target.result);fn.text(file.name+' ('+(file.size/1024).toFixed(0)+' KB)');up.addClass('hidden');ip.removeClass('hidden');uz.addClass('has-file');};
        r.readAsDataURL(file);
    }
    $('#removeImage').on('click',function(e){e.stopPropagation();fi.val('');up.removeClass('hidden');ip.addClass('hidden');uz.removeClass('has-file');});

    // Dynamic Fields
    let fieldIndex=0;
    const fieldTypes=[
        {value:'text',label:'Text',icon:'Aa'},{value:'number',label:'Number',icon:'#'},
        {value:'email',label:'Email',icon:'@'},{value:'textarea',label:'Textarea',icon:'¶'},
        {value:'select',label:'Dropdown',icon:'▾'},{value:'radio',label:'Radio',icon:'◉'},
        {value:'checkbox',label:'Checkbox',icon:'☑'},{value:'file',label:'File Upload',icon:'📎'},
        {value:'date',label:'Date',icon:'📅'},{value:'guest_counter',label:'Guest Counter (+Fee)',icon:'👥'},
    ];
    function createFieldCard(idx,data={}){
        const opts=fieldTypes.map(t=>`<option value="${t.value}" ${(data.type||'text')===t.value?'selected':''}>${t.icon} ${t.label}</option>`).join('');
        const showOpts=['select','radio','checkbox'].includes(data.type||'');
        const showGuest=(data.type||'')==='guest_counter';
        const hiddenId=data.id?`<input type="hidden" name="fields[${idx}][id]" value="${data.id}">`:'';
        return `<div class="cf-card" data-index="${idx}">
            ${hiddenId}
            <div class="cf-handle"><span class="cf-badge">FIELD ${idx+1}</span>
                <button type="button" class="cf-del" title="Remove"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pr-24">
                <div class="form-field"><label>Label <span class="req">*</span></label><input type="text" name="fields[${idx}][label]" value="${data.label||''}" class="fi fi-plain text-sm" placeholder="e.g. Blood Group" required></div>
                <div class="form-field"><label>Type</label><select name="fields[${idx}][type]" class="fi fi-plain text-sm field-type-sel">${opts}</select></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-3">
                <div class="form-field"><label>Placeholder</label><input type="text" name="fields[${idx}][placeholder]" value="${data.placeholder||''}" class="fi fi-plain text-sm" placeholder="Hint text..."></div>
                <div class="flex items-end"><label class="flex items-center gap-2.5 w-full p-3 bg-white rounded-xl border border-gray-200 cursor-pointer hover:border-indigo-300 transition-colors"><input type="checkbox" name="fields[${idx}][is_required]" value="1" ${data.is_required?'checked':''} class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"><span class="text-sm font-medium text-gray-700">Required</span></label></div>
            </div>
            <div class="field-opts-row mt-3 ${showOpts?'':'hidden'}">
                <div class="form-field"><label>Options <span class="hint">(comma separated)</span></label><input type="text" name="fields[${idx}][options]" value="${data.options||''}" class="fi fi-plain text-sm" placeholder="Option 1, Option 2, Option 3"></div>
            </div>
            <div class="field-guest-row mt-3 ${showGuest?'':'hidden'}">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="form-field"><label>Fee per Guest (৳) <span class="req">*</span></label><input type="number" name="fields[${idx}][fee_per_guest]" value="${data.fee_per_guest||''}" class="fi fi-plain text-sm" placeholder="e.g. 500" min="0"></div>
                    <div class="form-field"><label>Max Guests</label><input type="number" name="fields[${idx}][max_guests]" value="${data.max_guests||10}" class="fi fi-plain text-sm" placeholder="e.g. 5" min="1" max="50"></div>
                </div>
                <p class="text-xs text-gray-400 mt-2"><span class="text-amber-600">💡</span> This adds +/- buttons for extra guests. Total fee = Base Fee + (Guest Count × Fee per Guest)</p>
            </div>
        </div>`;
    }

    // Load existing fields
    @if(isset($event) && $event->fields->count() > 0)
    const existingFields = @json($event->fields);
    existingFields.forEach(function(f) {
        let opts = '';
        let feePerGuest = '';
        let maxGuests = 10;
        
        if (f.type === 'guest_counter' && f.options) {
            feePerGuest = f.options.fee_per_guest || '';
            maxGuests = f.options.max_guests || 10;
        } else {
            opts = Array.isArray(f.options) ? f.options.join(', ') : (f.options || '');
        }
        
        $(createFieldCard(fieldIndex, {
            id: f.id, label: f.label, type: f.type,
            placeholder: f.placeholder || '', is_required: f.is_required, 
            options: opts, fee_per_guest: feePerGuest, max_guests: maxGuests
        })).appendTo('#fieldsContainer');
        fieldIndex++;
    });
    @endif

    $('#addFieldBtn').on('click',function(){$(createFieldCard(fieldIndex)).css('opacity',0).appendTo('#fieldsContainer').animate({opacity:1},300);fieldIndex++;});
    $(document).on('click','.cf-del',function(){$(this).closest('.cf-card').slideUp(200,function(){$(this).remove();});});
    $(document).on('change','.field-type-sel',function(){
        const card=$(this).closest('.cf-card');
        const optsRow=card.find('.field-opts-row');
        const guestRow=card.find('.field-guest-row');
        const val=$(this).val();
        ['select','radio','checkbox'].includes(val)?optsRow.removeClass('hidden'):optsRow.addClass('hidden');
        val==='guest_counter'?guestRow.removeClass('hidden'):guestRow.addClass('hidden');
    });
});
</script>
@endpush
