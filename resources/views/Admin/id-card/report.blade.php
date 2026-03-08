@extends('Admin.master')
@section('title', 'ID Card Generation Report')

@section('content')
<div class="page-header">
    <h1 class="page-title">ID Card Generation Report</h1>
    <p class="page-subtitle">Track ID card generation progress across all batches.</p>
</div>

@if(session('success'))
<div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
    {{ session('error') }}
</div>
@endif

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Members</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($summary['total_members']) }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Generated</p>
                <p class="text-2xl font-bold text-emerald-600">{{ number_format($summary['total_generated']) }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Pending</p>
                <p class="text-2xl font-bold text-amber-600">{{ number_format($summary['total_pending']) }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Completion</p>
                <p class="text-2xl font-bold text-purple-600">{{ $summary['overall_percentage'] }}%</p>
            </div>
        </div>
    </div>
</div>

<!-- Overall Progress Bar -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
    <div class="flex items-center justify-between mb-2">
        <span class="text-sm font-medium text-gray-700">Overall Generation Progress</span>
        <span class="text-sm font-semibold text-gray-900">{{ $summary['overall_percentage'] }}%</span>
    </div>
    <div class="w-full bg-gray-200 rounded-full h-3">
        <div class="bg-gradient-to-r from-emerald-500 to-emerald-400 h-3 rounded-full transition-all duration-500" 
             style="width: {{ $summary['overall_percentage'] }}%"></div>
    </div>
</div>

<!-- Batch-wise Report Table -->
<div class="card mb-6">
    <div class="card-header flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">Batch-wise Generation Status</h2>
        <div class="flex items-center gap-3">
            @if($summary['total_pending'] > 0)
            <a href="{{ route('idcard.download_pending') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-sm font-medium transition-colors"
               onclick="return confirm('This will generate and download {{ $summary['total_pending'] }} pending ID cards. Continue?')">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Download Pending ({{ $summary['total_pending'] }})
            </a>
            @endif
            <a href="{{ route('idcard.view') }}" class="btn-primary">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Generate Cards
            </a>
        </div>
    </div>
    <div class="card-body overflow-x-auto p-0">
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th>Batch</th>
                    <th class="text-center">Total Members</th>
                    <th class="text-center">Generated</th>
                    <th class="text-center">Pending</th>
                    <th>Progress</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reportData as $data)
                <tr>
                    <td>
                        <span class="badge-blue font-semibold">{{ $data['batch'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="text-gray-700 font-medium">{{ $data['total'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            {{ $data['generated'] }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($data['pending'] > 0)
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            {{ $data['pending'] }}
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-500 rounded-lg text-xs font-semibold">
                            0
                        </span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="flex-1 bg-gray-200 rounded-full h-2 min-w-[100px]">
                                <div class="h-2 rounded-full transition-all duration-300 
                                    @if($data['percentage'] == 100) bg-emerald-500
                                    @elseif($data['percentage'] >= 75) bg-blue-500
                                    @elseif($data['percentage'] >= 50) bg-yellow-500
                                    @else bg-amber-500
                                    @endif" 
                                    style="width: {{ $data['percentage'] }}%"></div>
                            </div>
                            <span class="text-xs font-semibold text-gray-600 w-10">{{ $data['percentage'] }}%</span>
                        </div>
                    </td>
                    <td class="text-center">
                        @if($data['pending'] > 0)
                        <form action="{{ route('idcard.generate') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="batch" value="{{ $data['batch'] }}">
                            <button type="submit" class="btn-primary btn-sm" 
                                    onclick="return confirm('Generate ID cards for batch {{ $data['batch'] }}?')">
                                Generate
                            </button>
                        </form>
                        @else
                        <div class="flex items-center justify-center gap-2">
                            <span class="text-emerald-600 text-xs font-semibold">
                                <svg class="w-4 h-4 inline" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Complete
                            </span>
                            <form action="{{ route('idcard.mark_incomplete') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="batch" value="{{ $data['batch'] }}">
                                <button type="submit" class="text-amber-600 hover:text-amber-800 text-xs font-medium px-2 py-1 rounded hover:bg-amber-50 transition-colors" 
                                        onclick="return confirm('Mark batch {{ $data['batch'] }} as incomplete? This will allow regenerating all ID cards with updated info.')"
                                        title="Mark as incomplete to regenerate">
                                    <svg class="w-3.5 h-3.5 inline mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    Redo
                                </button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">No batch data available.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Member-wise ID Card Status -->
<div class="card">
    <div class="card-header">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Member-wise ID Card Status</h2>
        
        <!-- Search and Filter -->
        <form action="{{ route('idcard.report') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ $search ?? '' }}" 
                       placeholder="Search by name, ID, phone, batch..." 
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <select name="filter" class="px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="all" {{ ($filter ?? 'all') == 'all' ? 'selected' : '' }}>All Members</option>
                <option value="generated" {{ ($filter ?? '') == 'generated' ? 'selected' : '' }}>Generated Only</option>
                <option value="pending" {{ ($filter ?? '') == 'pending' ? 'selected' : '' }}>Pending Only</option>
            </select>
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Search
            </button>
            @if($search || ($filter ?? 'all') != 'all')
            <a href="{{ route('idcard.report') }}" class="btn-secondary">Reset</a>
            @endif
        </form>
    </div>
    
    <div class="card-body overflow-x-auto p-0">
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Member ID</th>
                    <th>Batch</th>
                    <th>Phone</th>
                    <th class="text-center">Status</th>
                    <th>Generated Date</th>
                    <th>File Location</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $key => $member)
                @php
                    $hasCard = isset($existingCards[$member->UserId]);
                    $cardInfo = $hasCard ? $existingCards[$member->UserId] : null;
                    $isOldMember = strtotime($member->created_at) < strtotime($cutoffDate);
                    $generatedAt = $member->idcard_generated_at;
                    
                    // Determine generation date
                    if ($generatedAt) {
                        $genDate = date('d M Y, h:i A', strtotime($generatedAt));
                    } elseif ($hasCard && $cardInfo) {
                        $genDate = date('d M Y, h:i A', $cardInfo['modified']);
                    } elseif ($isOldMember) {
                        $genDate = 'Before 2025';
                    } else {
                        $genDate = '-';
                    }
                @endphp
                <tr>
                    <td class="text-gray-500 font-medium">{{ $members->firstItem() + $key }}</td>
                    <td>
                        <div class="flex items-center gap-3">
                            <img loading="lazy" src="{{ asset('Uploads/'.$member->FilePath) }}"
                                 class="w-10 h-10 rounded-lg object-cover border border-gray-200" 
                                 alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $member->FullName }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="font-mono text-sm text-gray-600">{{ $member->UserId }}</td>
                    <td><span class="badge-blue">{{ $member->Batch }}</span></td>
                    <td class="text-gray-600">{{ $member->PhoneNumber }}</td>
                    <td class="text-center">
                        @if($hasCard)
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Generated
                        </span>
                        @elseif($isOldMember || $generatedAt)
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Old Member
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            Pending
                        </span>
                        @endif
                    </td>
                    <td class="text-sm text-gray-600">{{ $genDate }}</td>
                    <td class="text-xs">
                        @if($hasCard && $cardInfo)
                        <a href="{{ asset('idcard/'.$cardInfo['folder'].'/'.$member->UserId.'.jpg') }}" 
                           target="_blank" 
                           class="text-indigo-600 hover:text-indigo-800 hover:underline">
                            {{ $cardInfo['folder'] }}
                        </a>
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-8 text-gray-500">No members found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($members->hasPages())
    <div class="card-footer">
        {{ $members->links() }}
    </div>
    @endif
</div>

<!-- Quick Links -->
<div class="mt-6 flex items-center justify-center gap-4">
    <a href="{{ route('idcard.view') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Generate by Batch
    </a>
    <span class="text-gray-300">|</span>
    <a href="{{ route('idcard.search') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        Search & Generate Single
    </a>
    <span class="text-gray-300">|</span>
    <a href="{{ route('admin.idcard_applications') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Reapply Requests
    </a>
</div>
@endsection
