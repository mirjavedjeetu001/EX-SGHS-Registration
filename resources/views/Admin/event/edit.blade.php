@extends('Admin.master')
@section('title', 'Edit Event')

@push('header')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    /* Modern Form Styles */
    .premium-input {
        @apply w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 text-sm
               transition-all duration-200 ease-in-out
               focus:bg-white focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 focus:outline-none;
    }
    .premium-input:hover:not(:focus) {
        @apply border-gray-300 bg-gray-100/50;
    }
    .premium-input.error {
        @apply border-red-400 bg-red-50 focus:border-red-400 focus:ring-red-100;
    }
    .premium-label {
        @apply block text-sm font-semibold text-gray-700 mb-2;
    }
    .premium-label .required {
        @apply text-red-500 ml-0.5;
    }
    .field-icon {
        @apply absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none transition-colors duration-200;
    }
    .premium-input:focus ~ .field-icon {
        @apply text-indigo-500;
    }
    
    /* Toggle Switch */
    .toggle-switch {
        @apply relative inline-flex h-7 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent 
               transition-colors duration-200 ease-in-out focus:outline-none focus:ring-4 focus:ring-indigo-100;
    }
    .toggle-switch[data-state="on"] {
        @apply bg-indigo-600;
    }
    .toggle-switch[data-state="off"] {
        @apply bg-gray-200;
    }
    .toggle-knob {
        @apply pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow-lg ring-0 
               transition duration-200 ease-in-out;
    }
    .toggle-switch[data-state="on"] .toggle-knob {
        @apply translate-x-5;
    }
    .toggle-switch[data-state="off"] .toggle-knob {
        @apply translate-x-0;
    }
    
    /* Image Upload */
    .image-upload-zone {
        @apply relative border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center cursor-pointer
               transition-all duration-200 hover:border-indigo-400 hover:bg-indigo-50/30;
    }
    .image-upload-zone.dragover {
        @apply border-indigo-500 bg-indigo-50;
    }
    .image-upload-zone.has-file {
        @apply border-solid border-green-400 bg-green-50/50;
    }
    
    /* Summernote Custom */
    .note-editor.note-frame {
        @apply border border-gray-200 rounded-xl overflow-hidden shadow-sm;
    }
    .note-editor .note-toolbar {
        @apply bg-gray-50 border-b border-gray-200 px-2 py-2;
    }
    .note-editor .note-editing-area {
        @apply bg-white;
    }
    .note-editor .note-editing-area .note-editable {
        @apply px-4 py-3 text-gray-800;
    }
    .note-btn {
        @apply bg-white border border-gray-200 rounded-lg text-gray-600 hover:bg-gray-100 hover:border-gray-300 !important;
    }
    .note-btn.active {
        @apply bg-indigo-100 border-indigo-300 text-indigo-700 !important;
    }
    
    /* Section Card */
    .section-card {
        @apply bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden;
    }
    .section-header {
        @apply flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100;
    }
    .section-icon {
        @apply w-10 h-10 rounded-xl flex items-center justify-center text-white;
    }
    .section-body {
        @apply p-6;
    }
    
    /* Date picker custom */
    .ui-datepicker {
        @apply bg-white rounded-xl shadow-xl border border-gray-200 p-3 !important;
    }
    .ui-datepicker-header {
        @apply bg-indigo-600 text-white rounded-lg mb-2 !important;
    }
    .ui-datepicker td a {
        @apply rounded-lg hover:bg-indigo-100 !important;
    }
    .ui-datepicker td a.ui-state-active {
        @apply bg-indigo-600 text-white !important;
    }
    
    /* Current image preview */
    .current-image-preview {
        @apply relative rounded-xl overflow-hidden border border-gray-200;
    }
    .current-image-preview img {
        @apply w-full h-40 object-cover;
    }
    .current-image-badge {
        @apply absolute top-2 left-2 px-2 py-1 bg-black/60 text-white text-xs rounded-lg;
    }
</style>
@endpush

@section('content')
{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
            <a href="{{ route('event.view') }}" class="hover:text-indigo-600 transition-colors">Events</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-700 font-medium">Edit</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Edit Event</h1>
        <p class="text-gray-500 text-sm mt-1">Update event details for "{{ $event->title }}"</p>
    </div>
    <a href="{{ route('event.view') }}" 
       class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl font-medium text-sm hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Events
    </a>
</div>

<form action="{{ route('event.edit', [$event->id]) }}" method="POST" enctype="multipart/form-data" id="eventForm">
    @csrf
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column - Main Details --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Basic Information Section --}}
            <div class="section-card">
                <div class="section-header">
                    <div class="section-icon bg-gradient-to-br from-indigo-500 to-indigo-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Basic Information</h3>
                        <p class="text-xs text-gray-500">Event title and location details</p>
                    </div>
                </div>
                <div class="section-body space-y-5">
                    {{-- Title --}}
                    <div>
                        <label class="premium-label" for="title">Event Title <span class="required">*</span></label>
                        <div class="relative">
                            <input type="text" id="title" name="title" value="{{ $event->title ?? old('title') }}"
                                   class="premium-input pl-11 @error('title') error @enderror"
                                   placeholder="Enter event title...">
                            <svg class="field-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                        </div>
                        @error('title')<p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Place --}}
                        <div>
                            <label class="premium-label" for="place">Event Venue <span class="required">*</span></label>
                            <div class="relative">
                                <input type="text" id="place" name="place" value="{{ $event->place ?? old('place') }}"
                                       class="premium-input pl-11 @error('place') error @enderror"
                                       placeholder="Enter venue...">
                                <svg class="field-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            @error('place')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        
                        {{-- Sequence --}}
                        <div>
                            <label class="premium-label" for="sequence">Display Order</label>
                            <div class="relative">
                                <input type="number" min="0" id="sequence" name="sequence" value="{{ $event->sequence ?? old('sequence') }}"
                                       class="premium-input pl-11 @error('sequence') error @enderror"
                                       placeholder="0">
                                <svg class="field-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                            </div>
                            @error('sequence')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Date & Time Section --}}
            <div class="section-card">
                <div class="section-header">
                    <div class="section-icon bg-gradient-to-br from-emerald-500 to-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Date & Schedule</h3>
                        <p class="text-xs text-gray-500">When will this event take place?</p>
                    </div>
                </div>
                <div class="section-body">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- From Date --}}
                        <div>
                            <label class="premium-label" for="from_date">Start Date <span class="required">*</span></label>
                            <div class="relative">
                                <input type="text" id="from_date" name="from_date" 
                                       value="{{ $event->from_date ? $event->from_date->format('Y-m-d') : old('from_date') }}"
                                       class="premium-input pl-11 @error('from_date') error @enderror"
                                       placeholder="Select start date..." readonly>
                                <svg class="field-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            @error('from_date')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        
                        {{-- To Date --}}
                        <div>
                            <label class="premium-label" for="to_date">End Date <span class="required">*</span></label>
                            <div class="relative">
                                <input type="text" id="to_date" name="to_date" 
                                       value="{{ $event->to_date ? $event->to_date->format('Y-m-d') : old('to_date') }}"
                                       class="premium-input pl-11 @error('to_date') error @enderror"
                                       placeholder="Select end date..." readonly>
                                <svg class="field-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            @error('to_date')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    
                    {{-- Duration Info --}}
                    <div id="durationInfo" class="mt-4 p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                        <div class="flex items-center gap-2 text-emerald-700 text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Event Duration: <strong id="durationText">-</strong></span>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Registration & Size Section --}}
            <div class="section-card">
                <div class="section-header">
                    <div class="section-icon bg-gradient-to-br from-amber-500 to-amber-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Registration Settings</h3>
                        <p class="text-xs text-gray-500">Fee and size options for attendees</p>
                    </div>
                </div>
                <div class="section-body">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Registration Fee --}}
                        <div>
                            <label class="premium-label" for="registration_fee">Registration Fee</label>
                            <div class="relative">
                                <input type="number" min="0" id="registration_fee" name="registration_fee" 
                                       value="{{ $event->registration_fee ?? old('registration_fee') }}"
                                       class="premium-input pl-11 @error('registration_fee') error @enderror"
                                       placeholder="0">
                                <span class="field-icon text-lg font-bold">৳</span>
                            </div>
                            @error('registration_fee')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        
                        {{-- Size Name --}}
                        <div>
                            <label class="premium-label" for="size_name">Size Label</label>
                            <div class="relative">
                                <input type="text" id="size_name" name="size_name" 
                                       value="{{ $event->size_name ?? old('size_name') }}"
                                       class="premium-input pl-11 @error('size_name') error @enderror"
                                       placeholder="e.g. T-Shirt Size">
                                <svg class="field-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            </div>
                            @error('size_name')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Description Section --}}
            <div class="section-card">
                <div class="section-header">
                    <div class="section-icon bg-gradient-to-br from-purple-500 to-purple-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Event Description</h3>
                        <p class="text-xs text-gray-500">Detailed information about the event</p>
                    </div>
                </div>
                <div class="section-body">
                    <textarea id="description" name="description" class="@error('description') error @enderror">{{ $event->description ?? old('description') }}</textarea>
                    @error('description')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
        
        {{-- Right Column - Image & Settings --}}
        <div class="space-y-6">
            
            {{-- Event Image Section --}}
            <div class="section-card">
                <div class="section-header">
                    <div class="section-icon bg-gradient-to-br from-pink-500 to-pink-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Event Image</h3>
                        <p class="text-xs text-gray-500">Update event banner</p>
                    </div>
                </div>
                <div class="section-body">
                    {{-- Current Image --}}
                    @if($event->image)
                    <div class="current-image-preview mb-4">
                        <img src="{{ asset('/storage/event/' . $event->image) }}" 
                             alt="{{ $event->title }}"
                             onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                        <span class="current-image-badge">Current Image</span>
                    </div>
                    @endif
                    
                    <div class="image-upload-zone" id="imageUploadZone">
                        <input type="file" id="image" name="image" accept="image/*" class="hidden">
                        <div id="uploadPlaceholder">
                            <div class="w-14 h-14 mx-auto mb-3 rounded-xl bg-gradient-to-br from-pink-100 to-purple-100 flex items-center justify-center">
                                <svg class="w-7 h-7 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-gray-700 mb-1">{{ $event->image ? 'Upload new image' : 'Click to upload' }}</p>
                            <p class="text-xs text-gray-500">or drag and drop</p>
                            <p class="text-xs text-gray-400 mt-2">PNG, JPG up to 2MB</p>
                        </div>
                        <div id="imagePreview" class="hidden">
                            <img id="previewImg" src="" alt="Preview" class="w-full h-36 object-cover rounded-xl mb-3">
                            <p id="fileName" class="text-sm font-medium text-gray-700 truncate"></p>
                            <button type="button" id="removeImage" class="mt-2 text-xs text-red-500 hover:text-red-700 font-medium">
                                Cancel new image
                            </button>
                        </div>
                    </div>
                    @error('image')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
                </div>
            </div>
            
            {{-- Visibility Settings --}}
            <div class="section-card">
                <div class="section-header">
                    <div class="section-icon bg-gradient-to-br from-cyan-500 to-cyan-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Settings</h3>
                        <p class="text-xs text-gray-500">Visibility options</p>
                    </div>
                </div>
                <div class="section-body space-y-4">
                    {{-- Is Active Toggle --}}
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Active Status</p>
                            <p class="text-xs text-gray-500">Enable event for registration</p>
                        </div>
                        <button type="button" class="toggle-switch" data-state="{{ $event->is_active == 1 ? 'on' : 'off' }}" data-field="is_active" role="switch">
                            <span class="toggle-knob"></span>
                        </button>
                        <input type="hidden" name="is_active" id="is_active" value="{{ $event->is_active ?? 1 }}">
                    </div>
                    
                    {{-- Show on Website Toggle --}}
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Show on Website</p>
                            <p class="text-xs text-gray-500">Display on public site</p>
                        </div>
                        <button type="button" class="toggle-switch" data-state="{{ $event->is_view_on_web == 1 ? 'on' : 'off' }}" data-field="is_view_on_web" role="switch">
                            <span class="toggle-knob"></span>
                        </button>
                        <input type="hidden" name="is_view_on_web" id="is_view_on_web" value="{{ $event->is_view_on_web ?? 1 }}">
                    </div>
                    
                    {{-- Show Size on Form Toggle --}}
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Show Size Option</p>
                            <p class="text-xs text-gray-500">Display on registration form</p>
                        </div>
                        <button type="button" class="toggle-switch" data-state="{{ $event->is_view_on_size == 1 ? 'on' : 'off' }}" data-field="is_view_on_size" role="switch">
                            <span class="toggle-knob"></span>
                        </button>
                        <input type="hidden" name="is_view_on_size" id="is_view_on_size" value="{{ $event->is_view_on_size ?? 0 }}">
                    </div>
                </div>
            </div>
            
            {{-- Submit Actions --}}
            <div class="section-card">
                <div class="p-6 space-y-3">
                    <button type="submit" 
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-xl font-semibold text-sm hover:from-indigo-700 hover:to-indigo-800 focus:ring-4 focus:ring-indigo-200 transition-all duration-200 shadow-lg shadow-indigo-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Event
                    </button>
                    <a href="{{ route('event.view') }}" 
                       class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium text-sm hover:bg-gray-200 focus:ring-4 focus:ring-gray-100 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </a>
                </div>
            </div>
            
            {{-- Event Info Card --}}
            <div class="section-card bg-gradient-to-br from-slate-50 to-slate-100">
                <div class="p-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Event Info
                    </h4>
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-gray-600">
                            <span>Event ID:</span>
                            <span class="font-mono font-medium">#{{ $event->id }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Created:</span>
                            <span class="font-medium">{{ $event->created_at ? $event->created_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Last Updated:</span>
                            <span class="font-medium">{{ $event->updated_at ? $event->updated_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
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
    // Datepicker initialization
    $("#from_date, #to_date").datepicker({ 
        dateFormat: 'yy-mm-dd', 
        changeMonth: true, 
        changeYear: true,
        onSelect: function() {
            calculateDuration();
        }
    });
    
    // Calculate event duration
    function calculateDuration() {
        const fromDate = $('#from_date').val();
        const toDate = $('#to_date').val();
        if (fromDate && toDate) {
            const start = new Date(fromDate);
            const end = new Date(toDate);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            $('#durationText').text(diffDays + (diffDays === 1 ? ' Day' : ' Days'));
        }
    }
    
    // Initial duration calculation
    calculateDuration();
    
    // Summernote initialization
    $('#description').summernote({
        placeholder: 'Write a detailed description of your event...',
        tabsize: 2,
        height: 200,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'picture']],
            ['view', ['codeview', 'help']]
        ],
        styleTags: ['p', 'h3', 'h4', 'h5'],
        callbacks: {
            onInit: function() {
                $('.note-editor').addClass('border-0');
            }
        }
    });
    
    // Toggle switches
    $('.toggle-switch').on('click', function() {
        const currentState = $(this).attr('data-state');
        const newState = currentState === 'on' ? 'off' : 'on';
        const fieldName = $(this).data('field');
        
        $(this).attr('data-state', newState);
        $('#' + fieldName).val(newState === 'on' ? 1 : 0);
    });
    
    // Image upload handling
    const uploadZone = $('#imageUploadZone');
    const fileInput = $('#image');
    const uploadPlaceholder = $('#uploadPlaceholder');
    const imagePreview = $('#imagePreview');
    const previewImg = $('#previewImg');
    const fileName = $('#fileName');
    
    uploadZone.on('click', function() {
        fileInput.click();
    });
    
    // Drag and drop
    uploadZone.on('dragover', function(e) {
        e.preventDefault();
        $(this).addClass('dragover');
    });
    
    uploadZone.on('dragleave drop', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');
    });
    
    uploadZone.on('drop', function(e) {
        const files = e.originalEvent.dataTransfer.files;
        if (files.length) {
            fileInput[0].files = files;
            handleFileSelect(files[0]);
        }
    });
    
    fileInput.on('change', function() {
        if (this.files && this.files[0]) {
            handleFileSelect(this.files[0]);
        }
    });
    
    function handleFileSelect(file) {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.attr('src', e.target.result);
                fileName.text(file.name);
                uploadPlaceholder.addClass('hidden');
                imagePreview.removeClass('hidden');
                uploadZone.addClass('has-file');
            };
            reader.readAsDataURL(file);
        }
    }
    
    $('#removeImage').on('click', function(e) {
        e.stopPropagation();
        fileInput.val('');
        uploadPlaceholder.removeClass('hidden');
        imagePreview.addClass('hidden');
        uploadZone.removeClass('has-file');
    });
});
</script>
@endpush
