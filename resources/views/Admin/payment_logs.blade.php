@extends('Admin.master')
@section('title', 'Payment Logs')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="relative overflow-hidden rounded-2xl p-6 sm:p-8 shadow-xl" style="background: linear-gradient(135deg, #db2777 0%, #e11d48 50%, #dc2626 100%);">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-10 -right-10 w-56 h-56 rounded-full blur-2xl" style="background: rgba(255,255,255,0.05);"></div>
            <div class="absolute bottom-0 left-0 w-40 h-40 rounded-full blur-2xl" style="background: rgba(251,113,133,0.1);"></div>
        </div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold mb-2" style="color: #ffffff; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Payment Logs</h1>
                <p class="text-sm font-medium" style="color: rgba(255,255,255,0.9);">Track all payment attempts for membership, events, and donations</p>
            </div>
            <button onclick="document.getElementById('quickAddModal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-5 py-2.5 font-semibold rounded-xl transition-all duration-200 shadow-lg" style="background: #ffffff; color: #e11d48;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Quick Add Registration
            </button>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="group relative bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-blue-500/10 to-blue-600/5 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Transactions</p>
                    <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
        </div>
        <div class="group relative bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-emerald-500/10 to-emerald-600/5 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Successful</p>
                    <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ number_format($stats['success']) }}</p>
                </div>
                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="group relative bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-red-500/10 to-red-600/5 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Failed</p>
                    <p class="mt-2 text-3xl font-extrabold text-red-600">{{ number_format($stats['failed']) }}</p>
                </div>
                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center shadow-lg shadow-red-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="group relative bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-amber-500/10 to-amber-600/5 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Collected</p>
                    <p class="mt-2 text-2xl font-extrabold text-gray-900">৳{{ number_format($stats['total_amount'], 2) }}</p>
                </div>
                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <h2 class="text-sm font-bold text-gray-700 flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Filter Logs
            </h2>
        </div>
        <form method="GET" action="{{ route('admin.payment_logs') }}" class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Status</label>
                    <select name="status" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                        <option value="">All Status</option>
                        <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Type</label>
                    <select name="type" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                        <option value="">All Types</option>
                        <option value="membership" {{ request('type') == 'membership' ? 'selected' : '' }}>Membership</option>
                        <option value="event" {{ request('type') == 'event' ? 'selected' : '' }}>Event</option>
                        <option value="donation" {{ request('type') == 'donation' ? 'selected' : '' }}>Donation</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Phone</label>
                    <input type="text" name="phone" value="{{ request('phone') }}" placeholder="Search phone..." class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-rose-600 to-pink-600 text-white text-sm font-semibold rounded-xl hover:from-rose-700 hover:to-pink-700 transition-all shadow-lg shadow-rose-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Filter
                    </button>
                    <a href="{{ route('admin.payment_logs') }}" class="px-3 py-2.5 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition-all" title="Reset">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="text-sm font-bold text-gray-700 flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Payment Transactions
                <span class="ml-2 text-xs font-semibold text-rose-600 bg-rose-100 px-2 py-0.5 rounded-full">{{ $logs->total() }} records</span>
            </h2>
            <a href="{{ route('admin.payment_logs.export', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 text-sm font-semibold rounded-xl hover:bg-emerald-100 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50/80">
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Phone</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Batch</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Reg</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $log->id }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <div class="font-medium">{{ $log->created_at->format('d M Y') }}</div>
                            <div class="text-xs text-gray-400">{{ $log->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm font-mono text-gray-700">{{ $log->order_id ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $log->full_name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $log->phone_number ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $log->batch ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm font-bold text-gray-900">৳{{ number_format($log->amount ?? 0, 2) }}</td>
                        <td class="px-4 py-3">
                            @if($log->payment_type == 'event')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">Event</span>
                            @elseif($log->payment_type == 'membership')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Membership</span>
                            @elseif($log->payment_type == 'donation')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Donation</span>
                            @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">{{ ucfirst($log->payment_type ?? '-') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($log->payment_status == 'success')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Success
                            </span>
                            @elseif($log->payment_status == 'failed')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                Failed
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                                Pending
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($log->payment_type == 'event')
                                @if($log->registration_created)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Yes</span>
                                @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">No</span>
                                @endif
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <button onclick="showLogDetails({{ $log->id }})" class="p-1.5 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="View Details">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                @if($log->payment_type == 'event' && $log->payment_status == 'success' && !$log->registration_created)
                                <button onclick="recoverPayment({{ $log->id }})" class="p-1.5 text-amber-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all" title="Recover Registration">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    
                    {{-- Hidden data for modal --}}
                    <script>
                        window.logData = window.logData || {};
                        window.logData[{{ $log->id }}] = {!! json_encode([
                            'id' => $log->id,
                            'full_name' => $log->full_name,
                            'phone_number' => $log->phone_number,
                            'email' => $log->email,
                            'batch' => $log->batch,
                            'student_id' => $log->student_id,
                            'order_id' => $log->order_id,
                            'transaction_id' => $log->transaction_id,
                            'amount' => $log->amount,
                            'payment_type' => $log->payment_type,
                            'payment_method' => $log->payment_method,
                            'payment_status' => $log->payment_status,
                            'sp_code' => $log->sp_code,
                            'sp_message' => $log->sp_message,
                            'bank_status' => $log->bank_status,
                            'card_type' => $log->card_type,
                            'ip_address' => $log->ip_address,
                            'error_message' => $log->error_message,
                            'registration_created' => $log->registration_created,
                            'created_at' => $log->created_at->format('d M Y H:i:s'),
                            'gateway_response' => $log->gateway_response,
                        ]) !!};
                    </script>
                    @empty
                    <tr>
                        <td colspan="11" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <p class="text-gray-500 font-medium mb-1">No payment logs found</p>
                                <p class="text-sm text-gray-400">Payment transactions will appear here once recorded</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($logs->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Quick Add Modal --}}
<div id="quickAddModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="document.getElementById('quickAddModal').classList.add('hidden')"></div>
        <div class="relative inline-block bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-2xl sm:w-full">
            <div class="bg-gradient-to-r from-emerald-600 to-green-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Quick Add Event Registration
                    </h3>
                    <button onclick="document.getElementById('quickAddModal').classList.add('hidden')" class="text-white/80 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <p class="text-emerald-100 text-sm mt-1">Manually add registration when payment succeeded but registration failed</p>
            </div>
            <form id="quickAddForm" class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">User ID (Member ID) <span class="text-red-500">*</span></label>
                        <input type="text" name="user_id" placeholder="e.g. EXSGHS20005" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Event <span class="text-red-500">*</span></label>
                        <select name="event_id" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                            @foreach(\App\Models\Event::orderBy('id', 'desc')->get() as $event)
                            <option value="{{ $event->id }}">{{ $event->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Amount Paid (BDT) <span class="text-red-500">*</span></label>
                        <input type="number" name="amount" step="0.01" placeholder="e.g. 500" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Guest Count</label>
                        <input type="number" name="guest_count" value="0" min="0" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Donation Amount (BDT)</label>
                        <input type="number" name="donation_amount" step="0.01" value="0" min="0" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">T-Shirt Size</label>
                        <select name="size" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                            <option value="">-- Select Size --</option>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                            <option value="XXL">XXL</option>
                            <option value="XXXL">XXXL</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Order ID (optional)</label>
                        <input type="text" name="order_id" placeholder="Auto-generated if blank" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Remark (optional)</label>
                        <input type="text" name="remark" placeholder="Any notes..." class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                </div>
            </form>
            <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('quickAddModal').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-300 transition-all">Cancel</button>
                <button type="button" onclick="quickAddRegistration()" class="px-5 py-2 bg-gradient-to-r from-emerald-600 to-green-600 text-white text-sm font-semibold rounded-xl hover:from-emerald-700 hover:to-green-700 transition-all shadow-lg shadow-emerald-500/25">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Add Registration
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Details Modal --}}
<div id="detailsModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="document.getElementById('detailsModal').classList.add('hidden')"></div>
        <div class="relative inline-block bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-3xl sm:w-full max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 sticky top-0 z-10">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Payment Details - #<span id="modal-log-id"></span>
                    </h3>
                    <button onclick="document.getElementById('detailsModal').classList.add('hidden')" class="text-white/80 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
            <div class="p-6 space-y-6" id="modal-content">
                {{-- Content filled by JS --}}
            </div>
        </div>
    </div>
</div>

<script>
function showLogDetails(logId) {
    const log = window.logData[logId];
    if (!log) return;
    
    document.getElementById('modal-log-id').textContent = log.id;
    
    let statusBadge = '';
    if (log.payment_status === 'success') {
        statusBadge = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Success</span>';
    } else if (log.payment_status === 'failed') {
        statusBadge = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Failed</span>';
    } else {
        statusBadge = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Pending</span>';
    }
    
    let html = `
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-4">
                <h4 class="text-sm font-bold text-gray-700 border-b border-gray-200 pb-2">Customer Info</h4>
                <div class="space-y-2">
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Name:</span><span class="text-sm text-gray-900">${log.full_name || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Phone:</span><span class="text-sm text-gray-900">${log.phone_number || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Email:</span><span class="text-sm text-gray-900">${log.email || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Batch:</span><span class="text-sm text-gray-900">${log.batch || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Student ID:</span><span class="text-sm text-gray-900">${log.student_id || '-'}</span></div>
                </div>
            </div>
            <div class="space-y-4">
                <h4 class="text-sm font-bold text-gray-700 border-b border-gray-200 pb-2">Payment Info</h4>
                <div class="space-y-2">
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Order ID:</span><span class="text-sm font-mono text-gray-900">${log.order_id || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Txn ID:</span><span class="text-sm font-mono text-gray-900">${log.transaction_id || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Amount:</span><span class="text-sm font-bold text-gray-900">৳${parseFloat(log.amount || 0).toFixed(2)}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Type:</span><span class="text-sm text-gray-900">${(log.payment_type || '-').charAt(0).toUpperCase() + (log.payment_type || '-').slice(1)}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Method:</span><span class="text-sm text-gray-900">${log.payment_method || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Status:</span>${statusBadge}</div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-4">
                <h4 class="text-sm font-bold text-gray-700 border-b border-gray-200 pb-2">Gateway Response</h4>
                <div class="space-y-2">
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">SP Code:</span><span class="text-sm text-gray-900">${log.sp_code || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">SP Message:</span><span class="text-sm text-gray-900">${log.sp_message || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Bank Status:</span><span class="text-sm text-gray-900">${log.bank_status || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Card Type:</span><span class="text-sm text-gray-900">${log.card_type || '-'}</span></div>
                </div>
            </div>
            <div class="space-y-4">
                <h4 class="text-sm font-bold text-gray-700 border-b border-gray-200 pb-2">Other Info</h4>
                <div class="space-y-2">
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">IP Address:</span><span class="text-sm text-gray-900">${log.ip_address || '-'}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Created:</span><span class="text-sm text-gray-900">${log.created_at}</span></div>
                    <div class="flex"><span class="w-24 text-xs font-semibold text-gray-500">Reg Created:</span><span class="text-sm text-gray-900">${log.registration_created ? 'Yes' : 'No'}</span></div>
                </div>
            </div>
        </div>`;
    
    if (log.error_message) {
        html += `
        <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
            <h4 class="text-sm font-bold text-amber-700 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                Error Message
            </h4>
            <p class="text-sm text-amber-800">${log.error_message}</p>
        </div>`;
    }
    
    if (log.gateway_response) {
        let gwJson = typeof log.gateway_response === 'string' ? log.gateway_response : JSON.stringify(log.gateway_response, null, 2);
        html += `
        <div>
            <h4 class="text-sm font-bold text-gray-700 border-b border-gray-200 pb-2 mb-3">Raw Gateway Response</h4>
            <pre class="text-xs bg-gray-50 p-4 rounded-xl overflow-x-auto max-h-60 text-gray-700">${gwJson}</pre>
        </div>`;
    }
    
    if (log.payment_type === 'event' && log.payment_status === 'success' && !log.registration_created) {
        html += `
        <div class="pt-4 border-t border-gray-200">
            <button onclick="recoverPayment(${log.id}); document.getElementById('detailsModal').classList.add('hidden');" class="w-full px-4 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-sm font-semibold rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all shadow-lg shadow-amber-500/25 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Recover Event Registration
            </button>
        </div>`;
    }
    
    document.getElementById('modal-content').innerHTML = html;
    document.getElementById('detailsModal').classList.remove('hidden');
}

function recoverPayment(logId) {
    if (!confirm('This will create an event registration for this payment. Continue?')) {
        return;
    }
    
    fetch('{{ route("admin.recover_event_payment") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ log_id: logId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Success! ' + data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => {
        alert('Error: ' + err.message);
    });
}

function quickAddRegistration() {
    const form = document.getElementById('quickAddForm');
    const data = {
        user_id: form.querySelector('[name="user_id"]').value,
        event_id: form.querySelector('[name="event_id"]').value,
        amount: form.querySelector('[name="amount"]').value,
        guest_count: form.querySelector('[name="guest_count"]').value || 0,
        donation_amount: form.querySelector('[name="donation_amount"]').value || 0,
        size: form.querySelector('[name="size"]').value || null,
        remark: form.querySelector('[name="remark"]').value || null,
        order_id: form.querySelector('[name="order_id"]').value || null
    };
    
    if (!data.user_id || !data.event_id || !data.amount) {
        alert('Please fill all required fields (User ID, Event, Amount)');
        return;
    }
    
    if (!confirm('Create registration for user ' + data.user_id + '?')) {
        return;
    }
    
    fetch('{{ route("admin.quick_add_event_registration") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Success! ' + data.message);
            document.getElementById('quickAddModal').classList.add('hidden');
            form.reset();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => {
        alert('Error: ' + err.message);
    });
}
</script>
@endsection
