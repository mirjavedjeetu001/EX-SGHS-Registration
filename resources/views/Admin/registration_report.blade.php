@extends('Admin.master')
@section('title', 'Registration Report')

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
    .stat-card.primary {
        background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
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
        padding: 4px 10px;
        background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%);
        color: #3730a3;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }
    .blood-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        background: #fef2f2;
        color: #dc2626;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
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
    }
    .action-btn.edit {
        background: #f0f9ff;
        color: #0369a1;
    }
    .action-btn.edit:hover {
        background: #0ea5e9;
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
    .member-card-actions a {
        flex: 1;
        text-align: center;
        padding: 10px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }
    .member-card-actions .edit-btn {
        background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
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
    /* Pagination Styles */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        padding: 20px;
    }
    .pagination-wrapper nav {
        display: flex;
        gap: 4px;
    }
    .pagination-wrapper .page-link {
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
    }
</style>

<!-- Page Header -->
<div class="mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Registration Report</h1>
            <p class="text-gray-500 mt-1">Manage all {{ $totalMembers ?? $all_registration_info->total() }} registered members</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-semibold">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                {{ $all_registration_info->total() }} Results
            </span>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="stat-card">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Total Members</p>
                <p class="text-xl lg:text-2xl font-bold text-gray-900">{{ $totalMembers ?? $all_registration_info->total() }}</p>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Registration</p>
                <p class="text-xl lg:text-2xl font-bold text-gray-900">৳{{ number_format($totalAmount) }}</p>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-pink-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Donations</p>
                <p class="text-xl lg:text-2xl font-bold text-gray-900">৳{{ number_format($totalDonation) }}</p>
            </div>
        </div>
    </div>
    <div class="stat-card primary">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-indigo-200 font-semibold uppercase tracking-wide">Grand Total</p>
                <p class="text-xl lg:text-2xl font-bold text-white">৳{{ number_format($total) }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Search Box -->
<div class="search-container">
    <form action="" method="GET" class="flex flex-col lg:flex-row gap-3">
        <div class="relative flex-1">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="search" name="search" class="search-input" 
                   placeholder="Search by Name, Phone, Email, Batch, Blood Group, Profession, Address..." 
                   value="{{ $search }}">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex items-center justify-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Search
            </button>
            @if($search)
            <a href="{{ url('/Registration-report') }}" class="flex items-center justify-center gap-2 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Clear
            </a>
            @endif
        </div>
    </form>
    @if($search)
    <p class="mt-3 text-sm text-gray-500">
        Showing <strong>{{ $all_registration_info->total() }}</strong> results for "<strong>{{ $search }}</strong>"
    </p>
    @endif
</div>

<!-- Alerts -->
@if ($errors->any())
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4">
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if(session('success'))
<div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
    </svg>
    {{ session('success') }}
</div>
@endif
@if(session('fail'))
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4">{{ session('fail') }}</div>
@endif

<!-- Desktop Table View -->
<div class="table-container bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Contact</th>
                    <th>Batch</th>
                    <th>Profession</th>
                    <th>Blood</th>
                    <th>Member ID</th>
                    <th>Password</th>
                    <th>ID Card</th>
                    <th>Donation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($all_registration_info as $key => $registration_info)
                <tr>
                    <td class="text-gray-500 font-medium">{{ $all_registration_info->firstItem() + $key }}</td>
                    <td>
                        <div class="flex items-center gap-3">
                            <img loading="lazy" src="{{ asset('Uploads/'.$registration_info->FilePath) }}"
                                class="member-avatar" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $registration_info->FullName }}</p>
                                <p class="text-sm text-gray-500">{{ Str::limit($registration_info->PresentAddress, 25) }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <p class="font-medium text-gray-800">{{ $registration_info->PhoneNumber }}</p>
                        <p class="text-sm text-gray-500">{{ Str::limit($registration_info->Email, 20) }}</p>
                    </td>
                    <td><span class="batch-badge">{{ $registration_info->Batch }}</span></td>
                    <td class="text-gray-600">{{ Str::limit($registration_info->Profession, 15) }}</td>
                    <td><span class="blood-badge">{{ $registration_info->BloodGroup }}</span></td>
                    <td class="font-mono text-sm text-gray-600">{{ $registration_info->UserId }}</td>
                    <td class="font-mono text-sm text-gray-600">{{ $registration_info->password }}</td>
                    <td>
                        @if(isset($idCardStatus[$registration_info->id]) && $idCardStatus[$registration_info->id] === 'generated')
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Generated
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                            Pending
                        </span>
                        @endif
                    </td>
                    <td class="font-semibold text-gray-800">৳{{ number_format($memberDonations[$registration_info->id] ?? 0) }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <a href="{{ url('/registered-student-edit') }}/{{ $registration_info->id }}" class="action-btn edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit
                            </a>
                            <a href="{{ url('/registered-student-delete') }}/{{ $registration_info->id }}" 
                               class="action-btn delete"
                               onclick="return confirm('Are you sure you want to DELETE this member?\n\nName: {{ $registration_info->FullName }}\nBatch: {{ $registration_info->Batch }}\n\nThis action cannot be undone!')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Delete
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center py-12">
                        <div class="text-gray-400">
                            <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-lg font-medium">No members found</p>
                            <p class="text-sm">Try adjusting your search criteria</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Mobile Card View -->
<div class="cards-container">
    @forelse($all_registration_info as $key => $registration_info)
    <div class="member-card">
        <div class="member-card-header">
            <img loading="lazy" src="{{ asset('Uploads/'.$registration_info->FilePath) }}"
                class="member-card-avatar" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
            <div class="member-card-info flex-1">
                <h3>{{ $registration_info->FullName }}</h3>
                <p>{{ $registration_info->Profession }}</p>
            </div>
            <span class="batch-badge">{{ $registration_info->Batch }}</span>
        </div>
        <div class="member-card-details">
            <div class="member-card-item">
                <label>Phone</label>
                <span>{{ $registration_info->PhoneNumber }}</span>
            </div>
            <div class="member-card-item">
                <label>Blood Group</label>
                <span class="blood-badge">{{ $registration_info->BloodGroup }}</span>
            </div>
            <div class="member-card-item">
                <label>Member ID</label>
                <span class="font-mono">{{ $registration_info->UserId }}</span>
            </div>
            <div class="member-card-item">
                <label>Donation</label>
                <span>৳{{ number_format($memberDonations[$registration_info->id] ?? 0) }}</span>
            </div>
            <div class="member-card-item">
                <label>ID Card</label>
                @if(isset($idCardStatus[$registration_info->id]) && $idCardStatus[$registration_info->id] === 'generated')
                <span class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    Generated
                </span>
                @else
                <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                    Pending
                </span>
                @endif
            </div>
        </div>
        <div class="member-card-actions">
            <a href="{{ url('/registered-student-edit') }}/{{ $registration_info->id }}" class="edit-btn">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <a href="{{ url('/registered-student-delete') }}/{{ $registration_info->id }}" class="delete-btn"
               onclick="return confirm('Are you sure you want to DELETE this member?\n\nName: {{ $registration_info->FullName }}\nBatch: {{ $registration_info->Batch }}\n\nThis action cannot be undone!')">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Delete
            </a>
        </div>
    </div>
    @empty
    <div class="member-card text-center py-8">
        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-lg font-medium text-gray-500">No members found</p>
        <p class="text-sm text-gray-400">Try adjusting your search criteria</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($all_registration_info->hasPages())
<div class="mt-6 flex justify-center">
    <div class="bg-white rounded-xl px-4 py-3 shadow-sm border border-gray-100">
        {{ $all_registration_info->links() }}
    </div>
</div>
@endif

<!-- Quick Stats Footer -->
<div class="mt-6 bg-gradient-to-r from-gray-50 to-slate-50 rounded-2xl p-4 border border-gray-100">
    <div class="flex flex-wrap items-center justify-center gap-6 text-sm text-gray-600">
        <span>Showing <strong>{{ $all_registration_info->firstItem() ?? 0 }}</strong> to <strong>{{ $all_registration_info->lastItem() ?? 0 }}</strong> of <strong>{{ $all_registration_info->total() }}</strong> members</span>
        <span class="hidden lg:inline">•</span>
        <span>Page <strong>{{ $all_registration_info->currentPage() }}</strong> of <strong>{{ $all_registration_info->lastPage() }}</strong></span>
    </div>
</div>
@endsection
