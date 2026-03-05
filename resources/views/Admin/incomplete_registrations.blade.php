@extends('Admin.master')
@section('title', 'Incomplete Registrations')

@section('content')
<style>
    /* Premium Admin Styles */
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.1);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    .stat-card.warning {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        border: none;
    }
    .stat-card.danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: none;
    }
    .search-container {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
        margin-bottom: 24px;
    }
    .search-input {
        width: 100%;
        padding: 12px 16px 12px 44px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.2s;
        background: #f8fafc;
    }
    .search-input:focus {
        outline: none;
        border-color: #6366f1;
        background: white;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }
    .data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .data-table thead th {
        background: #f8fafc;
        padding: 14px 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }
    .data-table tbody td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .data-table tbody tr:hover {
        background: #f8fafc;
    }
    .data-table tbody tr:last-child td {
        border-bottom: none;
    }
    .member-avatar {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        object-fit: cover;
        border: 2px solid #e2e8f0;
    }
    .batch-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
    }
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
        border: none;
    }
    .action-btn.sms {
        background: #ecfdf5;
        color: #059669;
    }
    .action-btn.sms:hover {
        background: #10b981;
        color: white;
    }
    .action-btn.delete {
        background: #fef2f2;
        color: #dc2626;
    }
    .action-btn.delete:hover {
        background: #dc2626;
        color: white;
    }
    /* Mobile Card View */
    .member-card {
        background: white;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
    }
    .member-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .member-card-avatar {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        object-fit: cover;
        border: 2px solid #e2e8f0;
    }
    .member-card-info h3 {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin: 0 0 4px 0;
    }
    .member-card-info p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }
    .member-card-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 12px;
    }
    .member-card-item {
        background: #f8fafc;
        padding: 10px 12px;
        border-radius: 10px;
    }
    .member-card-item label {
        display: block;
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 2px;
    }
    .member-card-item span {
        font-size: 14px;
        color: #334155;
        font-weight: 500;
    }
    .member-card-actions {
        display: flex;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }
    .member-card-actions a, .member-card-actions button {
        flex: 1;
        text-align: center;
        padding: 10px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }
    .member-card-actions .sms-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
    .member-card-actions .delete-btn {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }
    /* Desktop Table Container */
    .table-container {
        display: none;
    }
    /* Mobile Cards Container */
    .cards-container {
        display: block;
    }
    @media (min-width: 1024px) {
        .table-container {
            display: block;
        }
        .cards-container {
            display: none;
        }
    }
    /* Modal Styles */
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 50;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .modal-backdrop.hidden {
        display: none !important;
    }
    .modal-content {
        background: white;
        border-radius: 20px;
        max-width: 480px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
    }
    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
    }
    .modal-body {
        padding: 24px;
    }
    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }
    /* Pagination Styles */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        padding: 20px;
    }
    /* Bulk Actions */
    .bulk-actions {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 16px;
        display: none;
    }
    .bulk-actions.show {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }
</style>

<!-- Page Header -->
<div class="mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Incomplete Registrations</h1>
            <p class="text-gray-500 mt-1">Users who started registration but didn't complete payment</p>
        </div>
        @if($smsEnabled && $smsApiKey)
        <button onclick="openBulkSmsModal()" class="btn-primary flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
            Send Bulk SMS
        </button>
        @endif
    </div>
</div>

<!-- Alert Messages -->
@if(session('success'))
<div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
    <div class="flex items-center gap-2 text-green-800">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
</div>
@endif

@if(session('error'))
<div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
    <div class="flex items-center gap-2 text-red-800">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('error') }}
    </div>
</div>
@endif

<!-- SMS Warning -->
@if(!$smsEnabled || !$smsApiKey)
<div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
    <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <div>
            <p class="text-amber-800 font-medium">SMS Gateway Not Configured</p>
            <p class="text-amber-600 text-sm">Please <a href="{{ route('admin.settings') }}" class="underline font-semibold">configure SMS settings</a> to send reminder messages.</p>
        </div>
    </div>
</div>
@endif

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="stat-card warning">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/80 text-sm font-medium">Total Incomplete</p>
                <p class="text-white text-3xl font-bold mt-1">{{ $totalIncomplete }}</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
    <div class="stat-card danger">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/80 text-sm font-medium">Potential Revenue Loss</p>
                <p class="text-white text-3xl font-bold mt-1">৳{{ number_format($totalAmount) }}</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">SMS Status</p>
                <p class="text-2xl font-bold mt-1 {{ $smsEnabled ? 'text-green-600' : 'text-gray-400' }}">
                    {{ $smsEnabled ? 'Active' : 'Inactive' }}
                </p>
            </div>
            <div class="w-14 h-14 rounded-2xl {{ $smsEnabled ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center">
                <svg class="w-7 h-7 {{ $smsEnabled ? 'text-green-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Search -->
<div class="search-container">
    <form action="{{ route('admin.incomplete_registrations') }}" method="GET" class="flex gap-4">
        <div class="relative flex-1">
            <svg class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name, phone, batch, email..." class="search-input">
        </div>
        <button type="submit" class="btn-primary px-6">Search</button>
        @if($search)
        <a href="{{ route('admin.incomplete_registrations') }}" class="btn-secondary px-6">Clear</a>
        @endif
    </form>
</div>

<!-- Bulk Actions Bar -->
<div id="bulkActionsBar" class="bulk-actions">
    <div class="flex items-center gap-3">
        <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()" class="w-5 h-5 rounded border-gray-300">
        <span class="text-gray-700 font-medium"><span id="selectedCount">0</span> selected</span>
    </div>
    @if($smsEnabled && $smsApiKey)
    <button onclick="openBulkSmsModal()" class="btn-primary flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
        Send SMS to Selected
    </button>
    @endif
</div>

<!-- Data Table -->
<div class="table-container bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    @if($incompleteRegistrations->count() > 0)
    <table class="data-table">
        <thead>
            <tr>
                <th class="w-12">
                    <input type="checkbox" id="selectAllTable" onchange="toggleSelectAll()" class="w-4 h-4 rounded border-gray-300">
                </th>
                <th>Member</th>
                <th>Contact</th>
                <th>Batch</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incompleteRegistrations as $member)
            <tr>
                <td>
                    <input type="checkbox" class="member-checkbox w-4 h-4 rounded border-gray-300" 
                           data-id="{{ $member->id }}" 
                           data-phone="{{ $member->PhoneNumber }}"
                           data-name="{{ $member->FullName }}"
                           onchange="updateSelectedCount()">
                </td>
                <td>
                    <div class="flex items-center gap-3">
                        @if($member->FilePath)
                        <img src="/Uploads/{{ $member->FilePath }}" alt="" class="member-avatar">
                        @else
                        <div class="member-avatar bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center text-gray-500 text-lg font-bold">
                            {{ substr($member->FullName, 0, 1) }}
                        </div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900">{{ $member->FullName }}</p>
                            <p class="text-sm text-gray-500">{{ $member->Profession }}</p>
                        </div>
                    </div>
                </td>
                <td>
                    <p class="font-medium text-gray-900">{{ $member->PhoneNumber }}</p>
                    <p class="text-sm text-gray-500">{{ $member->Email }}</p>
                </td>
                <td>
                    <span class="batch-badge">{{ $member->Batch }}</span>
                </td>
                <td>
                    <span class="font-semibold text-gray-900">৳{{ number_format($member->Amount) }}</span>
                </td>
                <td>
                    <p class="text-gray-600">{{ \Carbon\Carbon::parse($member->created_at)->format('M d, Y') }}</p>
                    <p class="text-sm text-gray-400">{{ \Carbon\Carbon::parse($member->created_at)->diffForHumans() }}</p>
                </td>
                <td>
                    <div class="flex items-center gap-2">
                        @if($smsEnabled && $smsApiKey)
                        <button onclick="openSmsModal('{{ $member->PhoneNumber }}', '{{ addslashes($member->FullName) }}')" class="action-btn sms">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            SMS
                        </button>
                        @if($member->sms_sent_at)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700" title="SMS sent {{ \Carbon\Carbon::parse($member->sms_sent_at)->diffForHumans() }}">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Sent
                        </span>
                        @endif
                        @endif
                        <a href="{{ route('admin.delete_incomplete', $member->id) }}" 
                           onclick="return confirm('Are you sure you want to delete this incomplete registration?')"
                           class="action-btn delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="text-center py-16">
        <div class="w-20 h-20 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-4">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-900">No Incomplete Registrations</h3>
        <p class="text-gray-500 mt-1">All registrations have been completed successfully!</p>
    </div>
    @endif
</div>

<!-- Mobile Cards -->
<div class="cards-container">
    @forelse($incompleteRegistrations as $member)
    <div class="member-card">
        <div class="member-card-header">
            <input type="checkbox" class="member-checkbox-mobile w-5 h-5 rounded border-gray-300 mr-2" 
                   data-id="{{ $member->id }}" 
                   data-phone="{{ $member->PhoneNumber }}"
                   data-name="{{ $member->FullName }}"
                   onchange="updateSelectedCount()">
            @if($member->FilePath)
            <img src="/Uploads/{{ $member->FilePath }}" alt="" class="member-card-avatar">
            @else
            <div class="member-card-avatar bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center text-gray-500 text-xl font-bold">
                {{ substr($member->FullName, 0, 1) }}
            </div>
            @endif
            <div class="member-card-info flex-1">
                <h3>{{ $member->FullName }}</h3>
                <p>{{ $member->Profession }}</p>
            </div>
        </div>
        <div class="member-card-details">
            <div class="member-card-item">
                <label>Phone</label>
                <span>{{ $member->PhoneNumber }}</span>
            </div>
            <div class="member-card-item">
                <label>Batch</label>
                <span>{{ $member->Batch }}</span>
            </div>
            <div class="member-card-item">
                <label>Amount</label>
                <span>৳{{ number_format($member->Amount) }}</span>
            </div>
            <div class="member-card-item">
                <label>Date</label>
                <span>{{ \Carbon\Carbon::parse($member->created_at)->diffForHumans() }}</span>
            </div>
        </div>
        <div class="member-card-actions">
            @if($smsEnabled && $smsApiKey)
            <button onclick="openSmsModal('{{ $member->PhoneNumber }}', '{{ addslashes($member->FullName) }}')" class="sms-btn">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                Send SMS
            </button>
            @if($member->sms_sent_at)
            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                SMS Sent
            </span>
            @endif
            @endif
            <a href="{{ route('admin.delete_incomplete', $member->id) }}" 
               onclick="return confirm('Are you sure you want to delete this incomplete registration?')"
               class="delete-btn">Delete</a>
        </div>
    </div>
    @empty
    <div class="text-center py-16 bg-white rounded-2xl">
        <div class="w-20 h-20 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-4">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-900">No Incomplete Registrations</h3>
        <p class="text-gray-500 mt-1">All registrations have been completed!</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($incompleteRegistrations->hasPages())
<div class="pagination-wrapper mt-6">
    {{ $incompleteRegistrations->links() }}
</div>
@endif

<!-- Single SMS Modal -->
<div id="smsModal" class="modal-backdrop hidden" onclick="closeSmsModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 class="text-lg font-bold text-gray-900">Send SMS Reminder</h3>
            <p class="text-sm text-gray-500 mt-1" id="smsRecipient">To: </p>
        </div>
        <div class="modal-body">
            <input type="hidden" id="smsPhone">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Message Template</label>
                <select id="smsTemplate" onchange="applyTemplate()" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Select Template --</option>
                    <option value="প্রিয় {name}, আপনার সাতক্ষীরা সরকারি উচ্চ বিদ্যালয়ের প্রাক্তন ছাত্র সংসদের সদস্যপদ রেজিস্ট্রেশন অসম্পূর্ণ রয়েছে। অনুগ্রহ করে reg.ex-students-sghs.org এ গিয়ে রেজিস্ট্রেশন সম্পূর্ণ করুন।">Incomplete Registration (Bangla)</option>
                    <option value="Dear {name}, Your EX-SGHS membership registration is incomplete. Please visit reg.ex-students-sghs.org to complete your registration.">Incomplete Registration (English)</option>
                    <option value="প্রিয় {name}, আপনার পেমেন্ট সফল হয়নি। অনুগ্রহ করে পুনরায় চেষ্টা করুন: reg.ex-students-sghs.org">Payment Failed (Bangla)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Message <span class="text-red-500">*</span></label>
                <textarea id="smsMessage" rows="4" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Type your message here..."></textarea>
                <p class="text-xs text-gray-500 mt-1"><span id="charCount">0</span>/500 characters</p>
            </div>
        </div>
        <div class="modal-footer">
            <button onclick="closeSmsModal()" class="btn-secondary">Cancel</button>
            <button onclick="sendSms()" class="btn-primary flex items-center gap-2" id="sendSmsBtn">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Send SMS
            </button>
        </div>
    </div>
</div>

<!-- Bulk SMS Modal -->
<div id="bulkSmsModal" class="modal-backdrop hidden" onclick="closeBulkSmsModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 class="text-lg font-bold text-gray-900">Send Bulk SMS</h3>
            <p class="text-sm text-gray-500 mt-1">Send to <span id="bulkRecipientCount">0</span> selected members</p>
        </div>
        <div class="modal-body">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Message Template</label>
                <select id="bulkSmsTemplate" onchange="applyBulkTemplate()" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Select Template --</option>
                    <option value="প্রিয় সদস্য, আপনার সাতক্ষীরা সরকারি উচ্চ বিদ্যালয়ের প্রাক্তন ছাত্র সংসদের সদস্যপদ রেজিস্ট্রেশন অসম্পূর্ণ রয়েছে। অনুগ্রহ করে reg.ex-students-sghs.org এ গিয়ে রেজিস্ট্রেশন সম্পূর্ণ করুন।">Incomplete Registration (Bangla)</option>
                    <option value="Dear Member, Your EX-SGHS membership registration is incomplete. Please visit reg.ex-students-sghs.org to complete your registration.">Incomplete Registration (English)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Message <span class="text-red-500">*</span></label>
                <textarea id="bulkSmsMessage" rows="4" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Type your message here..."></textarea>
                <p class="text-xs text-gray-500 mt-1"><span id="bulkCharCount">0</span>/500 characters</p>
            </div>
        </div>
        <div class="modal-footer">
            <button onclick="closeBulkSmsModal()" class="btn-secondary">Cancel</button>
            <button onclick="sendBulkSms()" class="btn-primary flex items-center gap-2" id="sendBulkSmsBtn">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Send to All
            </button>
        </div>
    </div>
</div>

@push('footer')
<script>
let currentSmsName = '';

function openSmsModal(phone, name) {
    document.getElementById('smsPhone').value = phone;
    document.getElementById('smsRecipient').textContent = 'To: ' + name + ' (' + phone + ')';
    currentSmsName = name;
    document.getElementById('smsMessage').value = '';
    document.getElementById('smsTemplate').value = '';
    document.getElementById('charCount').textContent = '0';
    document.getElementById('smsModal').classList.remove('hidden');
}

function closeSmsModal(event) {
    if (event && event.target !== event.currentTarget) return;
    document.getElementById('smsModal').classList.add('hidden');
}

function applyTemplate() {
    const template = document.getElementById('smsTemplate').value;
    if (template) {
        const message = template.replace('{name}', currentSmsName);
        document.getElementById('smsMessage').value = message;
        document.getElementById('charCount').textContent = message.length;
    }
}

function sendSms() {
    const phone = document.getElementById('smsPhone').value;
    const message = document.getElementById('smsMessage').value.trim();
    
    if (!message) {
        alert('Please enter a message');
        return;
    }
    
    const btn = document.getElementById('sendSmsBtn');
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Sending...';
    
    fetch('{{ route("admin.send_sms_reminder") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ phone: phone, message: message })
    })
    .then(response => response.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Send SMS';
        
        if (data.success) {
            alert('SMS sent successfully!');
            closeSmsModal();
        } else {
            alert('Failed to send SMS: ' + data.message);
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Send SMS';
        alert('Error sending SMS');
    });
}

// Bulk SMS functionality
function getSelectedIds() {
    const checkboxes = document.querySelectorAll('.member-checkbox:checked, .member-checkbox-mobile:checked');
    const ids = [];
    checkboxes.forEach(cb => {
        if (!ids.includes(parseInt(cb.dataset.id))) {
            ids.push(parseInt(cb.dataset.id));
        }
    });
    return ids;
}

function updateSelectedCount() {
    const count = getSelectedIds().length;
    document.getElementById('selectedCount').textContent = count;
    document.getElementById('bulkActionsBar').classList.toggle('show', count > 0);
    
    // Sync checkboxes
    const tableCheckbox = document.getElementById('selectAllTable');
    const allTableCheckboxes = document.querySelectorAll('.member-checkbox');
    if (tableCheckbox) {
        tableCheckbox.checked = count > 0 && count === allTableCheckboxes.length;
    }
}

function toggleSelectAll() {
    const tableCheckbox = document.getElementById('selectAllTable');
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const isChecked = tableCheckbox ? tableCheckbox.checked : selectAllCheckbox.checked;
    
    document.querySelectorAll('.member-checkbox, .member-checkbox-mobile').forEach(cb => {
        cb.checked = isChecked;
    });
    
    updateSelectedCount();
}

function openBulkSmsModal() {
    const count = getSelectedIds().length;
    if (count === 0) {
        alert('Please select at least one member');
        return;
    }
    document.getElementById('bulkRecipientCount').textContent = count;
    document.getElementById('bulkSmsMessage').value = '';
    document.getElementById('bulkSmsTemplate').value = '';
    document.getElementById('bulkCharCount').textContent = '0';
    document.getElementById('bulkSmsModal').classList.remove('hidden');
}

function closeBulkSmsModal(event) {
    if (event && event.target !== event.currentTarget) return;
    document.getElementById('bulkSmsModal').classList.add('hidden');
}

function applyBulkTemplate() {
    const template = document.getElementById('bulkSmsTemplate').value;
    if (template) {
        document.getElementById('bulkSmsMessage').value = template;
        document.getElementById('bulkCharCount').textContent = template.length;
    }
}

function sendBulkSms() {
    const ids = getSelectedIds();
    const message = document.getElementById('bulkSmsMessage').value.trim();
    
    if (!message) {
        alert('Please enter a message');
        return;
    }
    
    if (ids.length === 0) {
        alert('No members selected');
        return;
    }
    
    const btn = document.getElementById('sendBulkSmsBtn');
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Sending...';
    
    fetch('{{ route("admin.send_bulk_sms_reminder") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ ids: ids, message: message })
    })
    .then(response => response.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Send to All';
        
        alert(data.message);
        if (data.success) {
            closeBulkSmsModal();
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Send to All';
        alert('Error sending SMS');
    });
}

// Character count
document.getElementById('smsMessage').addEventListener('input', function() {
    document.getElementById('charCount').textContent = this.value.length;
});

document.getElementById('bulkSmsMessage').addEventListener('input', function() {
    document.getElementById('bulkCharCount').textContent = this.value.length;
});
</script>
@endpush
@endsection
