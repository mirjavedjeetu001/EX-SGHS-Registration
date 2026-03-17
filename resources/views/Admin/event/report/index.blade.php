@extends('Admin.master')
@section('title', 'Event Reports')

@push('header')
<style>
    /* ═══════════════════════════════════════════
       PREMIUM LIVE REPORT — Ultra Modern Design
       ═══════════════════════════════════════════ */

    .hero-section {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute; top: -50%; right: -10%;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, transparent 70%);
        border-radius: 50%;
        animation: float-slow 15s ease-in-out infinite;
    }
    .hero-section::after {
        content: '';
        position: absolute; bottom: -30%; left: -5%;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(168,85,247,0.12) 0%, transparent 70%);
        border-radius: 50%;
        animation: float-slow 12s ease-in-out infinite reverse;
    }
    @keyframes float-slow {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(30px, -20px) scale(1.05); }
    }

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

    .modern-input {
        width: 100%; padding: 0.625rem 0.875rem;
        font-size: 0.875rem; line-height: 1.5;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 0.75rem;
        color: #1e293b;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        outline: none;
    }
    .modern-input:focus {
        background: white;
        border-color: #818cf8;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1), 0 1px 2px rgba(0,0,0,0.05);
    }
    .modern-input::placeholder { color: #94a3b8; }

    .modern-label {
        display: block; font-size: 0.8125rem; font-weight: 600;
        color: #334155; margin-bottom: 0.375rem; letter-spacing: 0.01em;
    }

    .event-active { color: #059669; }
    .event-inactive { color: #9ca3af; }

    .dynamic-fields-container {
        opacity: 0; max-height: 0; overflow: hidden;
        transition: opacity 0.4s ease, max-height 0.5s ease;
    }
    .dynamic-fields-container.show { opacity: 1; max-height: 800px; }

    .field-spinner {
        display: inline-block; width: 18px; height: 18px;
        border: 2px solid rgba(99,102,241,0.2); border-top-color: #6366f1;
        border-radius: 50%; animation: spin 0.6s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    .info-badge {
        display: inline-flex; align-items: center; gap: 0.375rem;
        padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 500;
        background: rgba(99,102,241,0.08); color: #6366f1;
        border-radius: 2rem; border: 1px solid rgba(99,102,241,0.12);
    }

    .btn-reset {
        display: inline-flex; align-items: center; gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        background: white; color: #64748b; font-weight: 600; font-size: 0.8125rem;
        border-radius: 0.75rem; border: 1.5px solid #e2e8f0; cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-reset:hover { background: #f8fafc; border-color: #cbd5e1; color: #475569; }

    /* Live Results */
    .result-card {
        background: rgba(255,255,255,0.97); border: 1px solid rgba(226,232,240,0.8);
        border-radius: 1.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 8px 32px rgba(0,0,0,0.06);
    }
    .result-table { width: 100%; border-collapse: collapse; }
    .result-table thead th {
        padding: 0.75rem 1rem; font-size: 0.75rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.05em;
        color: #64748b; background: #f8fafc;
        border-bottom: 2px solid #e2e8f0; text-align: left;
        white-space: nowrap;
    }
    .result-table tbody td {
        padding: 0.75rem 1rem; font-size: 0.8125rem;
        color: #334155; border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .result-table tbody tr:hover { background: #f8fafc; }
    .result-table tbody tr:last-child td { border-bottom: none; }
    .badge-sm {
        display: inline-flex; align-items: center; padding: 0.125rem 0.5rem;
        font-size: 0.6875rem; font-weight: 600; border-radius: 9999px;
    }
    .badge-indigo { background: rgba(99,102,241,0.1); color: #6366f1; }
    .badge-emerald { background: rgba(16,185,129,0.1); color: #059669; }

    .loading-overlay {
        position: absolute; inset: 0; z-index: 30;
        display: flex; align-items: center; justify-content: center;
        background: rgba(255,255,255,0.85); backdrop-filter: blur(4px);
        border-radius: 1.25rem;
    }
    .loading-dots { display: flex; gap: 6px; }
    .loading-dots span {
        width: 10px; height: 10px; border-radius: 50%;
        background: #6366f1; animation: bounce 1.4s infinite ease-in-out both;
    }
    .loading-dots span:nth-child(1) { animation-delay: -0.32s; }
    .loading-dots span:nth-child(2) { animation-delay: -0.16s; }
    @keyframes bounce {
        0%, 80%, 100% { transform: scale(0); opacity: 0.5; }
        40% { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@section('content')

{{-- Hero Header --}}
<div class="hero-section rounded-2xl px-8 py-8 mb-8 relative z-10">
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Event Reports</h1>
            </div>
            <p class="text-indigo-200/70 text-sm ml-[52px]">Live dynamic reports — select an event to see results instantly</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('event.view') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/10 backdrop-blur-sm border border-white/20 text-white text-sm font-semibold rounded-xl hover:bg-white/20 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Events
            </a>
            <a href="{{ route('event.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/10 backdrop-blur-sm border border-white/20 text-white text-sm font-semibold rounded-xl hover:bg-white/20 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Event
            </a>
        </div>
    </div>
</div>

{{-- Section 1: Core Filters --}}
<div class="glass-card mb-6">
    <div class="glass-card-header">
        <div class="step-badge" style="background: linear-gradient(135deg, #6366f1, #818cf8);">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
        </div>
        <div>
            <h3 class="text-base font-bold text-slate-800">Core Filters</h3>
            <p class="text-xs text-slate-500 mt-0.5">Select event and filters — results update live</p>
        </div>
        <div class="ml-auto flex items-center gap-2">
            <button type="button" class="btn-reset" id="resetBtn">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Reset
            </button>
        </div>
    </div>
    <div class="glass-card-body">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            {{-- Event Dropdown --}}
            <div class="sm:col-span-2 lg:col-span-1">
                <label class="modern-label">
                    <svg class="w-3.5 h-3.5 inline mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Event
                </label>
                <select class="modern-input" id="event_id">
                    <option value="">All Events</option>
                    @php $hasInactive = false; @endphp
                    @foreach ($events as $event)
                        @if ($event->is_active)
                            <option value="{{ $event->id }}" class="event-active">&#9679; {{ $event->title }}</option>
                        @else
                            @if (!$hasInactive)
                                <option disabled>───── Inactive ─────</option>
                                @php $hasInactive = true; @endphp
                            @endif
                            <option value="{{ $event->id }}" class="event-inactive">{{ $event->title }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            {{-- Batch --}}
            <div>
                <label class="modern-label">
                    <svg class="w-3.5 h-3.5 inline mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Batch
                </label>
                <select class="modern-input" id="batch">
                    <option value="">All Batches</option>
                    @foreach ($batchs as $b)
                        <option value="{{ $b->Batch }}">{{ $b->Batch }}</option>
                    @endforeach
                </select>
            </div>
            {{-- Keyword --}}
            <div>
                <label class="modern-label">
                    <svg class="w-3.5 h-3.5 inline mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Keyword
                </label>
                <input type="text" class="modern-input" id="keyword" placeholder="Name, phone, or batch">
            </div>
            {{-- From Date --}}
            <div>
                <label class="modern-label">
                    <svg class="w-3.5 h-3.5 inline mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    From Date
                </label>
                <input type="text" class="modern-input" id="from_date" placeholder="YYYY-MM-DD">
            </div>
            {{-- To Date --}}
            <div>
                <label class="modern-label">
                    <svg class="w-3.5 h-3.5 inline mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    To Date
                </label>
                <input type="text" class="modern-input" id="to_date" placeholder="YYYY-MM-DD">
            </div>
        </div>
    </div>
</div>

{{-- Section 2: Dynamic Custom Fields --}}
<div class="dynamic-fields-container" id="dynamicFieldsSection">
    <div class="glass-card mb-6">
        <div class="glass-card-header">
            <div class="step-badge" style="background: linear-gradient(135deg, #8b5cf6, #a78bfa);">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2">
                    <h3 class="text-base font-bold text-slate-800">Custom Field Filters</h3>
                    <span class="info-badge" id="fieldCount">0 fields</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Filter by dynamic fields configured for this event</p>
            </div>
            <div class="field-spinner hidden" id="fieldSpinner"></div>
        </div>
        <div class="glass-card-body" id="dynamicFieldsGrid"></div>
    </div>
</div>

{{-- Section 3: Live Results --}}
<div id="liveResultsSection" style="display:none;">
    <div class="result-card relative">
        {{-- Loading overlay --}}
        <div class="loading-overlay" id="resultLoading" style="display:none;">
            <div class="flex flex-col items-center gap-3">
                <div class="loading-dots"><span></span><span></span><span></span></div>
                <p class="text-sm font-medium text-slate-500">Loading results...</p>
            </div>
        </div>

        {{-- Results header --}}
        <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">Results</h3>
                    <p class="text-xs text-slate-500" id="resultCount">0 registrations found</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" id="downloadTokensBtn" class="hidden inline-flex items-center gap-1.5 px-4 py-2 bg-teal-50 border border-teal-200 text-teal-700 text-sm font-semibold rounded-lg hover:bg-teal-100 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    Print Token Cards
                </button>
                <button type="button" id="generateIdCardsBtn" class="hidden inline-flex items-center gap-1.5 px-4 py-2 bg-purple-50 border border-purple-200 text-purple-700 text-sm font-semibold rounded-lg hover:bg-purple-100 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                    <span id="generateIdCardsText">Generate & Download ID Cards</span>
                </button>
                <button type="button" id="printBtn" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-50 border border-amber-200 text-amber-700 text-sm font-semibold rounded-lg hover:bg-amber-100 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print / PDF
                </button>
            </div>
        </div>

        {{-- Totals Summary --}}
        <div id="totalsSummary" class="hidden px-6 py-3 bg-gradient-to-r from-slate-50 to-indigo-50 border-b border-slate-100">
            <div class="flex flex-wrap items-center gap-6 text-sm">
                <div class="flex items-center gap-2">
                    <span class="text-slate-500">Total Amount:</span>
                    <span class="font-bold text-indigo-600" id="totalAmountSum">৳0</span>
                </div>
                <div class="flex items-center gap-2" id="totalGuestsContainer" style="display:none;">
                    <span class="text-slate-500">Total Guests:</span>
                    <span class="font-bold text-teal-600" id="totalGuestsSum">0</span>
                </div>
                <div class="flex items-center gap-2" id="totalTeachersContainer" style="display:none;">
                    <span class="text-slate-500">Total Teachers:</span>
                    <span class="font-bold text-purple-600" id="totalTeachersSum">0</span>
                </div>
                <div class="flex items-center gap-2" id="totalDonationContainer" style="display:none;">
                    <span class="text-slate-500">Total Donations:</span>
                    <span class="font-bold text-emerald-600" id="totalDonationSum">৳0</span>
                </div>
            </div>
        </div>

        {{-- Results table --}}
        <div class="overflow-x-auto">
            <table class="result-table" id="resultTable">
                <thead id="resultThead"></thead>
                <tbody id="resultTbody"></tbody>
            </table>
        </div>
    </div>
</div>

{{-- Empty State --}}
<div id="emptyState" class="glass-card">
    <div class="py-16 text-center">
        <div class="w-16 h-16 mx-auto bg-indigo-50 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-700 mb-1">Select an Event</h3>
        <p class="text-sm text-slate-400">Choose an event from the dropdown above to see registration data instantly</p>
    </div>
</div>

@endsection

@push('footer')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
$(function() {
    var dateFormat = "yy-mm-dd",
        from = $("#from_date").datepicker({ changeMonth: true, numberOfMonths: 2, dateFormat: 'yy-mm-dd' })
            .on("change", function() { to.datepicker("option", "minDate", getDate(this)); fetchReport(); }),
        to = $("#to_date").datepicker({ changeMonth: true, numberOfMonths: 2, dateFormat: 'yy-mm-dd' })
            .on("change", function() { from.datepicker("option", "maxDate", getDate(this)); fetchReport(); });
    function getDate(el) {
        var d; try { d = $.datepicker.parseDate(dateFormat, el.value); } catch(e) { d = null; } return d;
    }

    var fieldsUrl = "{{ url('/admin/events/report/fields') }}";
    var dataUrl = "{{ route('event.report.data') }}";
    var printUrl = "{{ url('/admin/events/report/print') }}";
    var editUrl = "{{ url('/admin/events/registration') }}";
    var deleteUrl = "{{ url('/admin/events/registration') }}";
    var csrfToken = '{{ csrf_token() }}';
    var fetchTimer = null;
    var currentEventSettings = null;
    var currentReportData = [];

    // ---- Dynamic fields loader ----
    $('#event_id').on('change', function() {
        var eventId = $(this).val();
        var section = $('#dynamicFieldsSection');
        var grid = $('#dynamicFieldsGrid');
        var spinner = $('#fieldSpinner');
        var countBadge = $('#fieldCount');

        if (!eventId) {
            section.removeClass('show');
            grid.html('');
            currentEventSettings = null;
            fetchReport();
            return;
        }

        spinner.removeClass('hidden');
        $.ajax({
            url: fieldsUrl + '/' + eventId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                spinner.addClass('hidden');
                var fields = response.fields || response; // Support both formats
                currentEventSettings = response.event_settings || null;
                
                if (fields.length === 0) {
                    section.removeClass('show');
                    grid.html('');
                    countBadge.text('0 fields');
                } else {
                    countBadge.text(fields.length + ' field' + (fields.length > 1 ? 's' : ''));
                    var html = '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">';
                    fields.forEach(function(field) {
                        html += '<div>';
                        html += '<label class="modern-label">';
                        html += '<svg class="w-3.5 h-3.5 inline mr-1 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>';
                        html += escHtml(field.label);
                        html += '</label>';
                        if (field.type === 'select' || field.type === 'radio') {
                            html += '<select class="modern-input custom-filter" data-field-id="' + field.id + '">';
                            html += '<option value="">All</option>';
                            if (field.options && field.options.length) {
                                field.options.forEach(function(opt) { html += '<option value="' + escHtml(opt) + '">' + escHtml(opt) + '</option>'; });
                            }
                            html += '</select>';
                        } else if (field.type === 'checkbox') {
                            html += '<select class="modern-input custom-filter" data-field-id="' + field.id + '">';
                            html += '<option value="">All</option><option value="1">Yes</option><option value="0">No</option>';
                            html += '</select>';
                        } else {
                            html += '<input type="text" class="modern-input custom-filter" data-field-id="' + field.id + '" placeholder="Filter by ' + escHtml(field.label.toLowerCase()) + '">';
                        }
                        html += '</div>';
                    });
                    html += '</div>';
                    grid.html(html);
                    section.addClass('show');
                    $('.custom-filter').on('change keyup', function() { debounceReport(); });
                }
                fetchReport();
            },
            error: function() {
                spinner.addClass('hidden');
                section.removeClass('show');
                grid.html('');
                currentEventSettings = null;
                fetchReport();
            }
        });
    });

    function debounceReport() {
        clearTimeout(fetchTimer);
        fetchTimer = setTimeout(fetchReport, 400);
    }

    $('#batch').on('change', function() { fetchReport(); });
    $('#keyword').on('keyup', function() { debounceReport(); });

    // ---- Fetch Report Data ----
    function fetchReport() {
        var params = {
            event_id: $('#event_id').val(),
            batch: $('#batch').val(),
            keyword: $('#keyword').val(),
            from_date: $('#from_date').val(),
            to_date: $('#to_date').val()
        };
        var customField = {};
        $('.custom-filter').each(function() {
            var fid = $(this).data('field-id');
            var val = $(this).val();
            if (val) { customField[fid] = val; }
        });
        if (Object.keys(customField).length > 0) {
            params.custom_field = customField;
        }

        $('#emptyState').hide();
        $('#liveResultsSection').show();
        $('#resultLoading').show();

        $.ajax({
            url: dataUrl,
            type: 'GET',
            data: params,
            dataType: 'json',
            success: function(res) {
                $('#resultLoading').hide();
                renderResults(res);
            },
            error: function() {
                $('#resultLoading').hide();
                $('#resultTbody').html('<tr><td colspan="20" class="text-center py-8 text-slate-400">Error loading data</td></tr>');
            }
        });
    }

    // ---- Render Results ----
    function renderResults(res) {
        var eventId = res.event_id;
        var fields = res.fields || [];
        var data = res.data || [];
        var total = res.total || 0;
        var eventSettings = res.event_settings || currentEventSettings;
        currentReportData = data;

        var showGuestColumn = eventSettings && eventSettings.guest_enabled;
        var guestLabel = eventSettings ? eventSettings.guest_label : 'Guests';
        var showDonationColumn = eventSettings && eventSettings.donation_enabled;
        var donationTitle = eventSettings ? eventSettings.donation_title : 'Donation';
        var isEventCategory = eventSettings ? (eventSettings.category == 1) : false;

        $('#resultCount').text(total + ' registration' + (total !== 1 ? 's' : '') + ' found');

        // Show/hide download tokens button (only for Event category)
        if (eventId && isEventCategory && data.some(function(r) { return r.token; })) {
            $('#downloadTokensBtn').removeClass('hidden').show();
        } else {
            $('#downloadTokensBtn').addClass('hidden').hide();
        }
        
        // Show/hide generate ID cards button (only for ID Card category = 2)
        var isIdCardCategory = eventSettings ? (eventSettings.category == 2 || eventSettings.category == '2') : false;
        if (eventId && isIdCardCategory && data.length > 0) {
            $('#generateIdCardsBtn').removeClass('hidden').show();
            $('#generateIdCardsText').text('Generate & Download ID Cards (' + data.length + ')');
        } else {
            $('#generateIdCardsBtn').addClass('hidden').hide();
        }

        // Build table header
        var thead = '<tr><th>#</th><th>Name</th><th>Batch</th><th>Member ID</th>';
        if (!eventId) { thead += '<th>Event Name</th>'; }
        thead += '<th>Phone</th>';
        if (eventId && isEventCategory) { thead += '<th>Token</th>'; }
        if (showGuestColumn) { thead += '<th>' + escHtml(guestLabel) + '</th>'; }
        if (showDonationColumn) { thead += '<th>' + escHtml(donationTitle) + '</th>'; }
        thead += '<th>Amount</th>';
        fields.forEach(function(f) { thead += '<th>' + escHtml(f.label) + '</th>'; });
        thead += '<th>Reg. Date</th><th class="text-center">Actions</th></tr>';
        $('#resultThead').html(thead);

        if (data.length === 0) {
            var cols = 8 + (!eventId ? 1 : 0) + (eventId && isEventCategory ? 1 : 0) + (showGuestColumn ? 1 : 0) + (showDonationColumn ? 1 : 0) + fields.length;
            $('#resultTbody').html(
                '<tr><td colspan="' + cols + '" class="text-center py-12">' +
                '<div class="flex flex-col items-center gap-2">' +
                '<svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' +
                '<p class="text-slate-400 font-medium">No registrations found</p>' +
                '<p class="text-slate-400 text-xs">Try adjusting your filters</p>' +
                '</div></td></tr>'
            );
            $('#totalsSummary').hide();
            return;
        }

        // Calculate totals
        var totalAmount = 0;
        var totalGuests = 0;
        var totalTeachers = 0;
        var totalDonations = 0;
        data.forEach(function(reg) {
            totalAmount += parseFloat(reg.total_amount) || 0;
            totalGuests += parseInt(reg.guest_count) || 0;
            totalTeachers += parseInt(reg.teacher_count) || 0;
            totalDonations += parseFloat(reg.donation_amount) || 0;
        });

        // Show totals summary
        $('#totalsSummary').show();
        $('#totalAmountSum').text('৳' + totalAmount.toLocaleString());
        if (showGuestColumn) {
            $('#totalGuestsContainer').show();
            $('#totalGuestsSum').text(totalGuests);
        } else {
            $('#totalGuestsContainer').hide();
        }
        // Always show teachers if any
        if (totalTeachers > 0) {
            $('#totalTeachersContainer').show();
            $('#totalTeachersSum').text(totalTeachers);
        } else {
            $('#totalTeachersContainer').hide();
        }
        if (showDonationColumn && totalDonations > 0) {
            $('#totalDonationContainer').show();
            $('#totalDonationSum').text('৳' + totalDonations.toLocaleString());
        } else {
            $('#totalDonationContainer').hide();
        }

        var html = '';
        data.forEach(function(reg, i) {
            html += '<tr>';
            html += '<td class="text-slate-400 font-mono text-xs">' + (i + 1) + '</td>';
            html += '<td class="font-semibold text-slate-800">' + escHtml(reg.FullName) + '</td>';
            html += '<td><span class="badge-sm badge-indigo">' + escHtml(reg.Batch) + '</span></td>';
            html += '<td class="text-xs text-slate-500 font-mono">' + escHtml(reg.UserId) + '</td>';
            if (!eventId) { html += '<td class="font-medium text-indigo-600">' + escHtml(reg.title) + '</td>'; }
            html += '<td class="text-slate-600">' + escHtml(reg.PhoneNumber) + '</td>';
            
            // Token column (only for Event category)
            if (eventId && isEventCategory) {
                if (reg.token) {
                    html += '<td><span class="badge-sm" style="background:rgba(20,184,166,0.1);color:#0d9488;font-family:monospace;font-weight:700;">' + escHtml(reg.token) + '</span></td>';
                } else {
                    html += '<td><span class="text-slate-400">\u2014</span></td>';
                }
            }
            
            // Guest count column
            if (showGuestColumn) {
                var gc = parseInt(reg.guest_count) || 0;
                if (gc > 0) {
                    html += '<td><span class="badge-sm badge-emerald">+' + gc + '</span></td>';
                } else {
                    html += '<td><span class="text-slate-400">0</span></td>';
                }
            }
            
            // Donation column
            if (showDonationColumn) {
                var don = parseFloat(reg.donation_amount) || 0;
                if (don > 0) {
                    html += '<td class="text-teal-600 font-medium">৳' + don.toLocaleString() + '</td>';
                } else {
                    html += '<td><span class="text-slate-400">\u2014</span></td>';
                }
            }
            
            // Amount column
            var amt = parseFloat(reg.total_amount) || 0;
            var payStatus = reg.payment_status || '';
            var isManual = (reg.remark === 'manual');
            if (payStatus === 'free') {
                html += '<td class="text-slate-400">Free</td>';
            } else {
                html += '<td class="font-semibold text-emerald-600">৳' + amt.toLocaleString();
                if (isManual) {
                    html += ' <span class="badge-sm" style="background:rgba(245,158,11,0.12);color:#d97706;font-size:0.6rem;margin-left:4px;">Manual</span>';
                }
                html += '</td>';
            }
            
            fields.forEach(function(f) {
                var val = (reg.field_values && reg.field_values[f.id] !== undefined && reg.field_values[f.id] !== null) ? reg.field_values[f.id] : '';
                if (f.type === 'checkbox') {
                    if (val === '1' || val === 1) html += '<td><span class="badge-sm badge-emerald">Yes</span></td>';
                    else if (val === '0' || val === 0) html += '<td><span class="badge-sm" style="background:rgba(239,68,68,0.1);color:#dc2626;">No</span></td>';
                    else html += '<td><span class="text-slate-400">\u2014</span></td>';
                } else {
                    html += '<td>' + (val ? escHtml(String(val)) : '<span class="text-slate-400">\u2014</span>') + '</td>';
                }
            });
            html += '<td class="text-xs text-slate-500 whitespace-nowrap">' + fmtDate(reg.created_at) + '</td>';
            html += '<td class="text-center whitespace-nowrap">';
            html += '<a href="' + editUrl + '/' + reg.id + '/edit" class="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium text-indigo-600 bg-indigo-50 rounded-md hover:bg-indigo-100 transition-all mr-1" title="Edit">';
            html += '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</a>';
            html += '<button type="button" class="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100 transition-all btn-delete-reg" data-id="' + reg.id + '" title="Delete">';
            html += '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Del</button>';
            html += '</td>';
            html += '</tr>';
        });
        $('#resultTbody').html(html);

        // Attach delete handlers
        $('.btn-delete-reg').on('click', function() {
            var regId = $(this).data('id');
            if (!confirm('Are you sure you want to delete this registration? This cannot be undone.')) return;
            $.ajax({
                url: deleteUrl + '/' + regId + '/delete',
                type: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                dataType: 'json',
                success: function(res) {
                    fetchReport();
                },
                error: function() { alert('Failed to delete. Please try again.'); }
            });
        });
    }

    // ---- Print ----
    $('#printBtn').on('click', function() {
        var params = {
            event_id: $('#event_id').val(),
            batch: $('#batch').val(),
            keyword: $('#keyword').val(),
            from_date: $('#from_date').val(),
            to_date: $('#to_date').val()
        };
        $('.custom-filter').each(function() {
            var fid = $(this).data('field-id');
            var val = $(this).val();
            if (val) params['custom_field[' + fid + ']'] = val;
        });
        window.open(printUrl + '?' + $.param(params), '_blank');
    });

    // ---- Download All Tokens ----
    $('#downloadTokensBtn').on('click', function() {
        var eventId = $('#event_id').val();
        if (!eventId) {
            alert('Please select an event first');
            return;
        }
        
        var params = {
            event_id: eventId,
            batch: $('#batch').val(),
            keyword: $('#keyword').val(),
            from_date: $('#from_date').val(),
            to_date: $('#to_date').val()
        };
        
        window.open("{{ route('event.report.print-tokens') }}?" + $.param(params), '_blank');
    });

    // ---- Generate ID Cards from Event ----
    $('#generateIdCardsBtn').on('click', function() {
        var eventId = $('#event_id').val();
        if (!eventId) {
            alert('Please select an event first');
            return;
        }
        
        var btn = $(this);
        var originalText = $('#generateIdCardsText').text();
        
        if (!confirm('This will generate ID cards for all ' + currentReportData.length + ' registrations. This may take a few minutes. Continue?')) {
            return;
        }
        
        btn.prop('disabled', true);
        $('#generateIdCardsText').text('Generating...');
        
        $.ajax({
            url: "{{ route('idcard.generate_from_event') }}",
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            data: { event_id: eventId },
            dataType: 'json',
            success: function(res) {
                btn.prop('disabled', false);
                if (res.success) {
                    $('#generateIdCardsText').text(originalText);
                    alert('Success! Generated ' + res.generated + ' ID cards. ' + (res.failed > 0 ? '(' + res.failed + ' failed)' : ''));
                    // Auto download
                    if (res.download_url) {
                        window.location.href = res.download_url;
                    }
                } else {
                    $('#generateIdCardsText').text(originalText);
                    alert('Error: ' + (res.message || 'Failed to generate ID cards'));
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false);
                $('#generateIdCardsText').text(originalText);
                alert('Error generating ID cards. Please try again.');
            }
        });
    });

    // ---- Reset ----
    $('#resetBtn').on('click', function() {
        $('#event_id').val('');
        $('#batch').val('');
        $('#keyword').val('');
        $('#from_date').val('');
        $('#to_date').val('');
        $('#dynamicFieldsSection').removeClass('show');
        $('#dynamicFieldsGrid').html('');
        $('#fieldCount').text('0 fields');
        $('#liveResultsSection').hide();
        $('#emptyState').show();
        $('#downloadTokensBtn').addClass('hidden').hide();
        $('#generateIdCardsBtn').addClass('hidden').hide();
        $('#totalsSummary').hide();
        currentEventSettings = null;
        currentReportData = [];
    });

    // ---- Helpers ----
    function escHtml(s) {
        if (!s) return '';
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    function fmtDate(dt) {
        if (!dt) return '';
        var d = new Date(dt);
        var m = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        var h = d.getHours(), mn = d.getMinutes(), ap = h >= 12 ? 'pm' : 'am';
        h = h % 12; if (h === 0) h = 12;
        return m[d.getMonth()] + ' ' + String(d.getDate()).padStart(2,'0') + ', ' + d.getFullYear() + ' ' + h + ':' + String(mn).padStart(2,'0') + ap;
    }
});
</script>
@endpush
