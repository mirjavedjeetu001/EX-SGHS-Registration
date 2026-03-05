@extends('Admin.master')
@section('title')BR Selection@endsection

@section('content')
<style>
    .br-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .br-card:hover {
        box-shadow: 0 10px 40px -10px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    .role-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .role-member { background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); color: #6b7280; }
    .role-br { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
    .role-admin { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; }
    
    .search-box {
        background: white;
        border-radius: 16px;
        border: 2px solid #e5e7eb;
        padding: 16px 20px;
        transition: all 0.3s ease;
    }
    .search-box:focus-within {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    .search-box input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        font-size: 16px;
    }
    
    .filter-chip {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        border: 2px solid transparent;
        cursor: pointer;
        transition: all 0.2s;
    }
    .filter-chip.active {
        background: #3b82f6;
        color: white;
    }
    .filter-chip:not(.active) {
        background: #f3f4f6;
        color: #6b7280;
    }
    .filter-chip:not(.active):hover {
        background: #e5e7eb;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #e5e7eb;
        position: relative;
        overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    .stat-card.br::before { background: linear-gradient(90deg, #10b981, #059669); }
    .stat-card.admin::before { background: linear-gradient(90deg, #8b5cf6, #7c3aed); }
    .stat-card.member::before { background: linear-gradient(90deg, #6b7280, #4b5563); }
    
    .member-avatar {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        object-fit: cover;
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
    }
    
    .quick-select {
        display: flex;
        gap: 8px;
    }
    .quick-select button {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        border: 2px solid;
        transition: all 0.2s;
        cursor: pointer;
    }
    .quick-select .btn-member {
        background: white;
        border-color: #d1d5db;
        color: #6b7280;
    }
    .quick-select .btn-member:hover, .quick-select .btn-member.active {
        background: #f3f4f6;
        border-color: #9ca3af;
    }
    .quick-select .btn-br {
        background: white;
        border-color: #10b981;
        color: #10b981;
    }
    .quick-select .btn-br:hover, .quick-select .btn-br.active {
        background: #10b981;
        color: white;
    }
    .quick-select .btn-admin {
        background: white;
        border-color: #8b5cf6;
        color: #8b5cf6;
    }
    .quick-select .btn-admin:hover, .quick-select .btn-admin.active {
        background: #8b5cf6;
        color: white;
    }
    
    .toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        padding: 16px 24px;
        border-radius: 12px;
        color: white;
        font-weight: 500;
        z-index: 100;
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.3s;
    }
    .toast.show {
        transform: translateY(0);
        opacity: 1;
    }
    .toast.success { background: linear-gradient(135deg, #10b981, #059669); }
    .toast.error { background: linear-gradient(135deg, #ef4444, #dc2626); }
</style>

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">BR Selection</h1>
        <p class="text-gray-500 mt-2">Manage Batch Representatives & Administrators</p>
    </div>

    <!-- Stats Cards -->
    @php
        $brCount = \App\Models\students::where('status', 1)->where('br_status', 1)->count();
        $adminCount = \App\Models\students::where('status', 1)->where('br_status', 2)->count();
        $memberCount = \App\Models\students::where('status', 1)->where('br_status', 0)->count();
        $totalCount = $brCount + $adminCount + $memberCount;
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="stat-card member">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Members</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalCount) }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="stat-card br">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Batch Representatives</p>
                    <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $brCount }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="stat-card admin">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Admins & Moderators</p>
                    <p class="text-3xl font-bold text-purple-600 mt-1">{{ $adminCount }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Regular Members</p>
                    <p class="text-3xl font-bold text-gray-600 mt-1">{{ number_format($memberCount) }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
        <form action="" method="GET" class="space-y-4">
            <div class="flex flex-col lg:flex-row gap-4">
                <!-- Search Input -->
                <div class="flex-1">
                    <div class="search-box flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ $search ?? '' }}" 
                               placeholder="Search by phone, name, batch, or email..." 
                               class="flex-1">
                        @if($search)
                        <a href="{{ route('student_detail') }}" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>
                
                <!-- Filter Chips -->
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-sm text-gray-500 font-medium mr-2">Filter:</span>
                    <button type="submit" name="status" value="" 
                            class="filter-chip {{ ($status_filter ?? '') === '' ? 'active' : '' }}">All</button>
                    <button type="submit" name="status" value="1" 
                            class="filter-chip {{ ($status_filter ?? '') === '1' ? 'active' : '' }}">
                        <span class="inline-flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> BR
                        </span>
                    </button>
                    <button type="submit" name="status" value="2" 
                            class="filter-chip {{ ($status_filter ?? '') === '2' ? 'active' : '' }}">
                        <span class="inline-flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-purple-500"></span> Admin
                        </span>
                    </button>
                    <button type="submit" name="status" value="0" 
                            class="filter-chip {{ ($status_filter ?? '') === '0' ? 'active' : '' }}">
                        <span class="inline-flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-gray-400"></span> Members
                        </span>
                    </button>
                </div>
            </div>
            
            @if($search || ($status_filter ?? '') !== '')
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>Showing {{ $all_students->total() }} results</span>
                @if($search)
                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-lg">Search: "{{ $search }}"</span>
                @endif
            </div>
            @endif
        </form>
    </div>

    <!-- Members List -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Member</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Batch</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Current Role</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Change Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($all_students as $key => $member)
                    <tr class="hover:bg-gray-50 transition-colors" id="member-{{ $member->id }}">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $all_students->firstItem() + $key }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('Uploads/'.$member->FilePath) }}" 
                                     class="member-avatar" 
                                     onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $member->FullName }}</p>
                                    <p class="text-sm text-gray-500">{{ $member->UserId }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-50 text-blue-700 text-sm font-semibold">
                                {{ $member->Batch }}
                            </span>
                            @if($member->shift)
                            <span class="text-xs text-gray-400 ml-1">{{ $member->shift }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-900">{{ $member->PhoneNumber }}</p>
                            <p class="text-xs text-gray-500">{{ $member->Email }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="role-badge {{ $member->br_status == 1 ? 'role-br' : ($member->br_status == 2 ? 'role-admin' : 'role-member') }}" id="role-badge-{{ $member->id }}">
                                {{ $member->br_status == 1 ? 'BR' : ($member->br_status == 2 ? 'Admin' : 'Member') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="quick-select justify-center" data-member-id="{{ $member->id }}" data-member-name="{{ $member->FullName }}" data-member-phone="{{ $member->PhoneNumber }}" data-member-batch="{{ $member->Batch }}">
                                <button type="button" class="btn-member {{ $member->br_status == 0 ? 'active' : '' }}" data-role="0" title="Set as Member">
                                    <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </button>
                                <button type="button" class="btn-br {{ $member->br_status == 1 ? 'active' : '' }}" data-role="1" title="Set as BR">BR</button>
                                <button type="button" class="btn-admin {{ $member->br_status == 2 ? 'active' : '' }}" data-role="2" title="Set as Admin">Admin</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-lg font-medium">No members found</p>
                                <p class="text-sm">Try adjusting your search or filters</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $all_students->links() }}
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="toast"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quick role selection
    document.querySelectorAll('.quick-select button').forEach(btn => {
        btn.addEventListener('click', function() {
            const container = this.closest('.quick-select');
            const memberId = container.dataset.memberId;
            const memberName = container.dataset.memberName;
            const memberPhone = container.dataset.memberPhone;
            const memberBatch = container.dataset.memberBatch;
            const newRole = this.dataset.role;
            const currentActive = container.querySelector('.active');
            
            if (currentActive && currentActive.dataset.role === newRole) {
                return; // Already selected
            }
            
            // Confirm if making BR or Admin
            if (newRole !== '0') {
                const roleText = newRole === '1' ? 'Batch Representative (BR)' : 'Admin';
                if (!confirm(`Are you sure you want to make ${memberName} a ${roleText}?\n\nAn SMS notification will be sent.`)) {
                    return;
                }
            }
            
            // Show loading state
            const buttons = container.querySelectorAll('button');
            buttons.forEach(b => b.disabled = true);
            this.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>';
            
            // AJAX update
            fetch('{{ url("/update-br-status-ajax") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id: memberId,
                    br_status: newRole,
                    phone: memberPhone,
                    name: memberName,
                    batch: memberBatch
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update UI
                    if (currentActive) currentActive.classList.remove('active');
                    this.classList.add('active');
                    
                    // Update badge
                    const badge = document.querySelector(`#role-badge-${memberId}`);
                    if (badge) {
                        badge.className = 'role-badge ' + (newRole === '1' ? 'role-br' : (newRole === '2' ? 'role-admin' : 'role-member'));
                        badge.textContent = newRole === '1' ? 'BR' : (newRole === '2' ? 'Admin' : 'Member');
                    }
                    
                    showToast('Role updated successfully!', 'success');
                } else {
                    showToast(data.message || 'Failed to update role', 'error');
                }
            })
            .catch(error => {
                showToast('Network error. Please try again.', 'error');
            })
            .finally(() => {
                buttons.forEach(b => b.disabled = false);
                // Restore button content
                const roleContents = {
                    '0': '<svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>',
                    '1': 'BR',
                    '2': 'Admin'
                };
                this.innerHTML = roleContents[newRole];
            });
        });
    });
    
    function showToast(message, type) {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = 'toast ' + type + ' show';
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }
});
</script>
@endsection
