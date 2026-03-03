@extends('Admin.master')
@section('title', 'Edit Registration')

@push('header')
<style>
    .edit-hero {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
        overflow: hidden; border-radius: 1rem;
    }
    .edit-hero::before {
        content: ''; position: absolute; top: -50%; right: -10%;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(99,102,241,0.12) 0%, transparent 70%);
        border-radius: 50%;
    }
    .edit-card {
        background: rgba(255,255,255,0.97); border: 1px solid rgba(226,232,240,0.8);
        border-radius: 1.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 8px 32px rgba(0,0,0,0.06);
    }
    .field-label {
        display: block; font-size: 0.8125rem; font-weight: 600;
        color: #334155; margin-bottom: 0.375rem;
    }
    .field-input {
        width: 100%; padding: 0.625rem 0.875rem;
        font-size: 0.875rem; background: #f8fafc;
        border: 1.5px solid #e2e8f0; border-radius: 0.75rem;
        color: #1e293b; transition: all 0.2s;
        outline: none;
    }
    .field-input:focus {
        background: white; border-color: #818cf8;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
    }
    .info-row { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 0; border-bottom: 1px solid #f1f5f9; }
    .info-row:last-child { border-bottom: none; }
    .info-label { font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; min-width: 100px; }
    .info-value { font-size: 0.875rem; color: #1e293b; font-weight: 500; }
    .badge-sm { display: inline-flex; align-items: center; padding: 0.125rem 0.5rem; font-size: 0.6875rem; font-weight: 600; border-radius: 9999px; }
    .badge-indigo { background: rgba(99,102,241,0.1); color: #6366f1; }
</style>
@endpush

@section('content')

{{-- Hero --}}
<div class="edit-hero px-8 py-6 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white tracking-tight flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Registration #{{ $registration->id }}
            </h1>
            <p class="text-indigo-200 text-sm mt-1 ml-7">{{ $registration->event->title ?? 'Unknown Event' }}</p>
        </div>
        <a href="{{ route('event.report.view') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white/10 border border-white/20 text-white text-sm font-medium rounded-lg hover:bg-white/20 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Report
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-6 px-5 py-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Member Info (read-only) --}}
    <div class="edit-card">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Member Info
            </h3>
        </div>
        <div class="px-6 py-4">
            @if($registration->student)
            <div class="info-row"><span class="info-label">Name</span><span class="info-value">{{ $registration->student->FullName }}</span></div>
            <div class="info-row"><span class="info-label">Batch</span><span class="info-value"><span class="badge-sm badge-indigo">{{ $registration->student->Batch }}</span></span></div>
            <div class="info-row"><span class="info-label">Member ID</span><span class="info-value font-mono text-xs">{{ $registration->student->UserId }}</span></div>
            <div class="info-row"><span class="info-label">Phone</span><span class="info-value">{{ $registration->student->PhoneNumber }}</span></div>
            <div class="info-row"><span class="info-label">Email</span><span class="info-value text-sm">{{ $registration->student->Email ?? '—' }}</span></div>
            @else
            <p class="text-slate-400 text-sm">Student data not found</p>
            @endif
            <div class="info-row"><span class="info-label">Event</span><span class="info-value text-indigo-600">{{ $registration->event->title ?? '—' }}</span></div>
            <div class="info-row"><span class="info-label">Registered</span><span class="info-value text-xs">{{ $registration->created_at->format('M d, Y h:i A') }}</span></div>
        </div>
    </div>

    {{-- Editable Fields --}}
    <div class="lg:col-span-2">
        <form action="{{ route('event.registration.update', $registration->id) }}" method="POST">
            @csrf
            <div class="edit-card">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Registration Fields
                    </h3>
                </div>
                <div class="px-6 py-5 space-y-5">
                    @if($registration->event && $registration->event->activeFields->count() > 0)
                        @foreach($registration->event->activeFields as $field)
                            @php $currentValue = $fieldValues->has($field->id) ? $fieldValues[$field->id]->value : ''; @endphp
                            <div>
                                <label class="field-label">{{ $field->label }} @if($field->is_required)<span class="text-red-400">*</span>@endif</label>

                                @if($field->type === 'textarea')
                                    <textarea name="fields[{{ $field->id }}]" class="field-input" rows="3" placeholder="{{ $field->placeholder }}">{{ $currentValue }}</textarea>

                                @elseif($field->type === 'select')
                                    <select name="fields[{{ $field->id }}]" class="field-input">
                                        <option value="">— Select —</option>
                                        @foreach($field->options ?? [] as $opt)
                                            <option value="{{ $opt }}" {{ $currentValue == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>

                                @elseif($field->type === 'radio')
                                    <div class="flex flex-wrap gap-4 mt-1">
                                        @foreach($field->options ?? [] as $opt)
                                            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                                                <input type="radio" name="fields[{{ $field->id }}]" value="{{ $opt }}" {{ $currentValue == $opt ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                                                {{ $opt }}
                                            </label>
                                        @endforeach
                                    </div>

                                @elseif($field->type === 'checkbox')
                                    <label class="inline-flex items-center gap-2 text-sm cursor-pointer mt-1">
                                        <input type="hidden" name="fields[{{ $field->id }}]" value="0">
                                        <input type="checkbox" name="fields[{{ $field->id }}]" value="1" {{ $currentValue == '1' ? 'checked' : '' }} class="rounded text-indigo-600 focus:ring-indigo-500">
                                        Yes
                                    </label>

                                @elseif($field->type === 'date')
                                    <input type="date" name="fields[{{ $field->id }}]" value="{{ $currentValue }}" class="field-input">

                                @elseif($field->type === 'number')
                                    <input type="number" name="fields[{{ $field->id }}]" value="{{ $currentValue }}" class="field-input" placeholder="{{ $field->placeholder }}">

                                @elseif($field->type === 'email')
                                    <input type="email" name="fields[{{ $field->id }}]" value="{{ $currentValue }}" class="field-input" placeholder="{{ $field->placeholder }}">

                                @else
                                    <input type="text" name="fields[{{ $field->id }}]" value="{{ $currentValue }}" class="field-input" placeholder="{{ $field->placeholder }}">
                                @endif
                            </div>
                        @endforeach
                    @else
                        <p class="text-sm text-slate-400 py-4 text-center">No custom fields for this event</p>
                    @endif

                    {{-- Remark --}}
                    <div>
                        <label class="field-label">Admin Remark</label>
                        <textarea name="remark" class="field-input" rows="2" placeholder="Optional admin note...">{{ $registration->remark }}</textarea>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('event.report.view') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-50 border border-slate-200 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-100 transition-all">Cancel</a>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 shadow-sm shadow-indigo-200 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Update Registration
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
