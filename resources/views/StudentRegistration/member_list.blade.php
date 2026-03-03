@extends('Home.app')
@section('title') Member List @endsection
@section('content')
<style>
    /* Premium Member List Styles */
    .search-box {
        background: white;
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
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
    .stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
        color: white;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
    }
    /* Desktop Table */
    .member-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .member-table thead th {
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
    .member-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .member-table tbody tr:hover {
        background: #f8fafc;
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
    /* Mobile Card */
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
    }
    .member-card-avatar {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        object-fit: cover;
        border: 2px solid #e2e8f0;
        flex-shrink: 0;
    }
    .member-card-info {
        flex: 1;
        min-width: 0;
    }
    .member-card-info h3 {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin: 0 0 2px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .member-card-info p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }
    .member-card-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }
    .member-card-item {
        background: #f8fafc;
        padding: 8px 10px;
        border-radius: 8px;
    }
    .member-card-item label {
        display: block;
        font-size: 10px;
        color: #94a3b8;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 2px;
    }
    .member-card-item span {
        font-size: 13px;
        color: #334155;
        font-weight: 500;
    }
    /* Responsive */
    .table-container { display: none; }
    .cards-container { display: block; }
    @media (min-width: 1024px) {
        .table-container { display: block; }
        .cards-container { display: none; }
    }
</style>

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Member Directory</h1>
            <p class="text-sm text-gray-500 mt-1">All registered EX-SGHS members</p>
        </div>
        <div class="stat-pill">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            {{ $total_registration }} Members
        </div>
    </div>

    {{-- Search Box --}}
    <div class="search-box mb-6">
        <form action="" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="search" name="search" class="search-input" 
                       placeholder="Search by Name, Phone, Batch, Profession, Blood Group..." 
                       value="{{ $search }}">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex items-center justify-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold transition-all text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Search
                </button>
                @if($search)
                <a href="{{ url('/Member-List') }}" class="flex items-center justify-center gap-2 px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-semibold transition-all text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Clear
                </a>
                @endif
            </div>
        </form>
        @if($search)
        <p class="mt-3 text-sm text-gray-500">
            Found <strong>{{ $all_member->total() }}</strong> results for "<strong>{{ $search }}</strong>"
        </p>
        @endif
    </div>

    {{-- Desktop Table View --}}
    <div class="table-container bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="member-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Member</th>
                        <th>Batch</th>
                        <th>Phone</th>
                        <th>Profession</th>
                        <th>Blood</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($all_member as $key => $member)
                    <tr>
                        <td class="text-gray-500 font-medium">{{ $all_member->firstItem() + $key }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <img loading="lazy" src="{{ asset('Uploads/'.$member->FilePath) }}"
                                    class="member-avatar" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $member->FullName }}</p>
                                    <p class="text-sm text-gray-500">{{ $member->Email }}</p>
                                </div>
                            </div>
                        </td>
                        <td><span class="batch-badge">{{ $member->Batch }}</span></td>
                        <td class="text-gray-700">{{ $member->PhoneNumber }}</td>
                        <td class="text-gray-600">{{ Str::limit($member->Profession, 20) }}</td>
                        <td><span class="blood-badge">{{ $member->BloodGroup }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12">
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

    {{-- Mobile Card View --}}
    <div class="cards-container">
        @forelse($all_member as $key => $member)
        <div class="member-card">
            <div class="member-card-header">
                <img loading="lazy" src="{{ asset('Uploads/'.$member->FilePath) }}"
                    class="member-card-avatar" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                <div class="member-card-info">
                    <h3>{{ $member->FullName }}</h3>
                    <p>{{ Str::limit($member->Profession, 25) }}</p>
                </div>
                <span class="batch-badge">{{ $member->Batch }}</span>
            </div>
            <div class="member-card-details">
                <div class="member-card-item">
                    <label>Phone</label>
                    <span>{{ $member->PhoneNumber }}</span>
                </div>
                <div class="member-card-item">
                    <label>Blood Group</label>
                    <span class="blood-badge">{{ $member->BloodGroup }}</span>
                </div>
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

    {{-- Pagination --}}
    @if($all_member->hasPages())
    <div class="mt-6">
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-gray-600">
                    Showing <strong>{{ $all_member->firstItem() ?? 0 }}</strong> to <strong>{{ $all_member->lastItem() ?? 0 }}</strong> of <strong>{{ $all_member->total() }}</strong> members
                </p>
                <div class="flex items-center gap-1">
                    {{-- Previous --}}
                    @if($all_member->onFirstPage())
                    <span class="px-3 py-2 text-gray-400 bg-gray-100 rounded-lg text-sm cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                    @else
                    <a href="{{ $all_member->previousPageUrl() }}" class="px-3 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    @endif

                    {{-- Page Numbers --}}
                    @php
                        $start = max($all_member->currentPage() - 2, 1);
                        $end = min($all_member->currentPage() + 2, $all_member->lastPage());
                    @endphp
                    
                    @if($start > 1)
                    <a href="{{ $all_member->url(1) }}" class="px-3 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm transition-colors">1</a>
                    @if($start > 2)
                    <span class="px-2 text-gray-400">...</span>
                    @endif
                    @endif
                    
                    @for($i = $start; $i <= $end; $i++)
                    <a href="{{ $all_member->url($i) }}" 
                       class="px-3 py-2 rounded-lg text-sm transition-colors {{ $i == $all_member->currentPage() ? 'bg-indigo-600 text-white' : 'text-gray-700 bg-gray-100 hover:bg-gray-200' }}">
                        {{ $i }}
                    </a>
                    @endfor
                    
                    @if($end < $all_member->lastPage())
                    @if($end < $all_member->lastPage() - 1)
                    <span class="px-2 text-gray-400">...</span>
                    @endif
                    <a href="{{ $all_member->url($all_member->lastPage()) }}" class="px-3 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm transition-colors">{{ $all_member->lastPage() }}</a>
                    @endif

                    {{-- Next --}}
                    @if($all_member->hasMorePages())
                    <a href="{{ $all_member->nextPageUrl() }}" class="px-3 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    @else
                    <span class="px-3 py-2 text-gray-400 bg-gray-100 rounded-lg text-sm cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
