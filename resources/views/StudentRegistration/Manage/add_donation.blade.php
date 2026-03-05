@extends('Home.app')
@section('title') Add Donation @endsection
@section('content')
@push('header')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.select2-container--default .select2-selection--multiple {
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    padding: 0.5rem;
    min-height: 48px;
}
</style>
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if(session('success'))<div class="alert-success mb-6">{{ session('success') }}</div>@endif
    @if(session('fail'))<div class="alert-error mb-6">{{ session('fail') }}</div>@endif
    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <ul class="list-disc pl-5 space-y-1 text-sm text-red-700">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Add Donation/Sponsorship</h1>
            <p class="text-sm text-gray-500 mt-1">Add donation record on behalf of member(s)</p>
        </div>
        <a href="{{ route('amdin_donation_report') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Report
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 p-6 text-white">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold">Add Donation Record</h2>
                    <p class="text-purple-200 text-sm">On behalf of member(s)</p>
                </div>
            </div>
        </div>

        <form action="{{ route('member_admin_donation_submit') }}" method="POST" class="p-6 sm:p-8 space-y-6" x-data="{ donationType: 'Donation', paymentMethod: 'Cash' }">
            @csrf

            {{-- Type Selection --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Type <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="relative flex cursor-pointer rounded-xl border-2 bg-white p-4 hover:border-emerald-400 hover:bg-emerald-50/30 transition-all duration-200"
                           :class="donationType === 'Donation' ? 'border-emerald-500 bg-emerald-50 ring-2 ring-emerald-500/20' : 'border-gray-200'">
                        <input type="radio" name="type" value="Donation" x-model="donationType" class="sr-only" required>
                        <div class="flex flex-col items-center gap-2 w-full text-center">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center shadow-lg shadow-emerald-200/50">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </div>
                            <p class="font-bold text-gray-900">Donation</p>
                        </div>
                    </label>
                    
                    <label class="relative flex cursor-pointer rounded-xl border-2 bg-white p-4 hover:border-amber-400 hover:bg-amber-50/30 transition-all duration-200"
                           :class="donationType === 'Sponsorship' ? 'border-amber-500 bg-amber-50 ring-2 ring-amber-500/20' : 'border-gray-200'">
                        <input type="radio" name="type" value="Sponsorship" x-model="donationType" class="sr-only">
                        <div class="flex flex-col items-center gap-2 w-full text-center">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center shadow-lg shadow-amber-200/50">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                            </div>
                            <p class="font-bold text-gray-900">Sponsorship</p>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Payment Method Selection --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Payment Method <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="relative flex cursor-pointer rounded-xl border-2 bg-white p-4 hover:border-green-400 hover:bg-green-50/30 transition-all duration-200"
                           :class="paymentMethod === 'Cash' ? 'border-green-500 bg-green-50 ring-2 ring-green-500/20' : 'border-gray-200'">
                        <input type="radio" name="payment_method" value="Cash" x-model="paymentMethod" class="sr-only" required>
                        <div class="flex flex-col items-center gap-2 w-full text-center">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center shadow-lg shadow-green-200/50">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">Cash</p>
                                <p class="text-xs text-gray-500">Received in hand</p>
                            </div>
                        </div>
                    </label>
                    
                    <label class="relative flex cursor-pointer rounded-xl border-2 bg-white p-4 hover:border-blue-400 hover:bg-blue-50/30 transition-all duration-200"
                           :class="paymentMethod === 'Online' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-500/20' : 'border-gray-200'">
                        <input type="radio" name="payment_method" value="Online" x-model="paymentMethod" class="sr-only">
                        <div class="flex flex-col items-center gap-2 w-full text-center">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center shadow-lg shadow-blue-200/50">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">Online</p>
                                <p class="text-xs text-gray-500">Payment gateway</p>
                            </div>
                        </div>
                    </label>
                </div>
                <div class="text-xs mt-2" x-show="paymentMethod === 'Online'">
                    <p class="text-blue-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Online payment redirects to ShurjoPay gateway (minimum ৳10)
                    </p>
                    <p class="text-amber-600 mt-1 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Online payment is only available for single member (not batch-wide)
                    </p>
                </div>
            </div>

            {{-- Batch Selection --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Select Batch <span class="text-red-500">*</span></label>
                <select name="batch" id="batchSelect" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                    <option value="">-- Select Batch --</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch }}">Batch {{ $batch }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Member Selection --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Select Member(s) <span class="text-gray-400 font-normal">(Optional - leave empty for batch-wide)</span>
                </label>
                <select name="members[]" id="memberSelect" multiple class="w-full">
                </select>
                <p class="text-xs text-gray-500 mt-2">Leave empty to add donation for entire batch. Select specific members to add individual donations.</p>
                <div id="memberLoading" class="hidden text-purple-600 text-sm mt-2">
                    <svg class="animate-spin inline-block w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Loading members...
                </div>
            </div>

            {{-- Purpose --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Purpose <span class="text-red-500">*</span></label>
                <input type="text" name="purpose" required
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                       placeholder="e.g., School Development, Student Support">
            </div>

            {{-- Amount --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Amount (BDT) <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xl font-bold text-gray-400">৳</span>
                    <input type="number" name="amount" id="amountInput" min="1" required
                           class="w-full pl-10 pr-4 py-4 text-xl font-semibold bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                           placeholder="Enter amount">
                </div>
                <div class="flex flex-wrap gap-2 mt-3">
                    <button type="button" class="quick-amount px-4 py-2 rounded-lg text-sm font-medium border bg-gray-50 text-gray-600 border-gray-200 hover:bg-purple-50 hover:border-purple-300 hover:text-purple-700 transition-colors" data-amount="500">৳500</button>
                    <button type="button" class="quick-amount px-4 py-2 rounded-lg text-sm font-medium border bg-gray-50 text-gray-600 border-gray-200 hover:bg-purple-50 hover:border-purple-300 hover:text-purple-700 transition-colors" data-amount="1000">৳1,000</button>
                    <button type="button" class="quick-amount px-4 py-2 rounded-lg text-sm font-medium border bg-gray-50 text-gray-600 border-gray-200 hover:bg-purple-50 hover:border-purple-300 hover:text-purple-700 transition-colors" data-amount="2000">৳2,000</button>
                    <button type="button" class="quick-amount px-4 py-2 rounded-lg text-sm font-medium border bg-gray-50 text-gray-600 border-gray-200 hover:bg-purple-50 hover:border-purple-300 hover:text-purple-700 transition-colors" data-amount="5000">৳5,000</button>
                    <button type="button" class="quick-amount px-4 py-2 rounded-lg text-sm font-medium border bg-gray-50 text-gray-600 border-gray-200 hover:bg-purple-50 hover:border-purple-300 hover:text-purple-700 transition-colors" data-amount="10000">৳10,000</button>
                </div>
            </div>

            {{-- Remarks --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Remarks <span class="text-gray-400 font-normal">(Optional)</span></label>
                <textarea name="remarks" rows="2"
                          class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all resize-none"
                          placeholder="Any additional notes..."></textarea>
            </div>

            {{-- Notification Options --}}
            <div class="p-4 bg-purple-50 rounded-xl">
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    <svg class="inline-block w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    Send Notification
                </label>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="send_sms" checked class="w-5 h-5 rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                        <span class="text-sm text-gray-700">Send SMS notification</span>
                    </label>
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-4">
                <button type="submit" class="flex-1 px-6 py-4 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl font-bold text-lg shadow-lg shadow-purple-200 hover:shadow-xl hover:from-purple-700 hover:to-indigo-700 transition-all">
                    <svg class="inline-block w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Add Donation Record
                </button>
                <a href="{{ route('amdin_donation_report') }}" class="px-6 py-4 bg-gray-100 text-gray-700 rounded-xl font-semibold text-center hover:bg-gray-200 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('footer')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('#memberSelect').select2({
        placeholder: 'Select members (optional)',
        allowClear: true,
        width: '100%'
    });
    
    // Quick amount buttons
    $('.quick-amount').click(function() {
        $('#amountInput').val($(this).data('amount'));
    });
    
    // Load members when batch changes
    $('#batchSelect').change(function() {
        var batch = $(this).val();
        var $memberSelect = $('#memberSelect');
        var $loading = $('#memberLoading');
        
        if (!batch) {
            $memberSelect.empty().trigger('change');
            return;
        }
        
        $loading.removeClass('hidden');
        $memberSelect.prop('disabled', true);
        
        $.ajax({
            url: '{{ route("member_admin_get_members") }}',
            method: 'GET',
            data: { batch: batch },
            success: function(response) {
                $memberSelect.empty();
                if (response.members && response.members.length > 0) {
                    response.members.forEach(function(member) {
                        $memberSelect.append(new Option(member.FullName + ' (' + member.PhoneNumber + ')', member.id, false, false));
                    });
                }
                $memberSelect.trigger('change');
            },
            error: function() {
                $memberSelect.empty().trigger('change');
            },
            complete: function() {
                $loading.addClass('hidden');
                $memberSelect.prop('disabled', false);
            }
        });
    });
});
</script>
@endpush
@endsection
