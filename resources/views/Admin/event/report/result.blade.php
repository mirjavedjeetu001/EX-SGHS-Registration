@extends('Admin.master')
@section('title', 'Event Report Results')

@push('header')
<style>
    .result-hero {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
        overflow: hidden; border-radius: 1rem;
    }
    .result-hero::before {
        content: ''; position: absolute; top: -50%; right: -10%;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(99,102,241,0.12) 0%, transparent 70%);
        border-radius: 50%;
    }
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
    .stat-pill {
        display: inline-flex; align-items: center; gap: 0.375rem;
        padding: 0.375rem 0.875rem; border-radius: 0.625rem;
        font-size: 0.8125rem; font-weight: 600;
    }
</style>
@endpush

@section('content')

{{-- Hero --}}
<div class="result-hero px-8 py-6 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white tracking-tight flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Event Report Results
            </h1>
            <div class="flex items-center gap-3 mt-2 ml-7">
                <span class="stat-pill bg-white/10 text-indigo-200">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ $registrations->total() }} registrations
                </span>
                @if($eventFields->isNotEmpty())
                <span class="stat-pill bg-purple-500/15 text-purple-200">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    {{ $eventFields->count() }} custom fields
                </span>
                @endif
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('event.report.view') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-white/10 border border-white/20 text-white text-sm font-medium rounded-lg hover:bg-white/20 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back
            </a>
            <a target="_blank" href="{{ route('event.report.print', [request()->getQueryString()]) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-500/20 border border-amber-400/30 text-amber-200 text-sm font-medium rounded-lg hover:bg-amber-500/30 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print / PDF
            </a>
        </div>
    </div>
</div>

{{-- Results Table --}}
<div class="result-card">
    <div class="overflow-x-auto">
        <table class="result-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Batch</th>
                    <th>Member ID</th>
                    @if(!$event_id)
                        <th>Event Name</th>
                    @endif
                    <th>Phone</th>
                    @foreach($eventFields as $field)
                        <th>{{ $field->label }}</th>
                    @endforeach
                    <th>Guests</th>
                    <th>Donation</th>
                    <th>Total</th>
                    <th>Reg. Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations as $key => $reg)
                <tr>
                    <td class="text-slate-400 font-mono text-xs">{{ $key + $registrations->firstItem() }}</td>
                    <td class="font-semibold text-slate-800">{{ $reg->FullName }}</td>
                    <td><span class="badge-sm badge-indigo">{{ $reg->Batch }}</span></td>
                    <td class="text-xs text-slate-500 font-mono">{{ $reg->UserId }}</td>
                    @if(!$event_id)
                        <td class="font-medium text-indigo-600">{{ $reg->title }}</td>
                    @endif
                    <td class="text-slate-600">{{ $reg->PhoneNumber }}</td>
                    @foreach($eventFields as $field)
                        <td>
                            @php
                                $val = isset($reg->field_values) ? ($reg->field_values[$field->id]->value ?? '—') : '—';
                            @endphp
                            @if($field->type === 'checkbox')
                                @if($val === '1')
                                    <span class="badge-sm badge-emerald">Yes</span>
                                @elseif($val === '0')
                                    <span class="badge-sm" style="background:rgba(239,68,68,0.1);color:#dc2626;">No</span>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            @else
                                {{ $val }}
                            @endif
                        </td>
                    @endforeach
                    <td class="text-xs text-slate-600">{{ $reg->guest_count ?? 0 }}</td>
                    <td class="text-xs text-emerald-600 font-medium">{{ $reg->donation_amount ? '৳' . number_format($reg->donation_amount) : '—' }}</td>
                    <td class="text-xs text-slate-700 font-semibold">৳{{ number_format($reg->total_amount ?? 0) }}</td>
                    <td class="text-xs text-slate-500 whitespace-nowrap">{{ date('M d, Y h:ia', strtotime($reg->created_at)) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ 9 + ($event_id ? 0 : 1) + $eventFields->count() }}" class="text-center py-12">
                        <div class="flex flex-col items-center gap-2">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-slate-400 font-medium">No registrations found</p>
                            <p class="text-slate-400 text-xs">Try adjusting your filters</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($registrations->hasPages())
    <div class="px-6 py-4 border-t border-slate-100 flex justify-center">
        {{ $registrations->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
