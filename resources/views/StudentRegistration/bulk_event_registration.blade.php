@extends('Home.app')
@section('title') Bulk Event Registration @endsection
@section('content')
@push('header')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
    .member-checkbox:checked ~ .member-card { @apply ring-2 ring-indigo-500 bg-indigo-50; }
</style>
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-purple-200">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            Bulk Event Registration
        </h1>
        <p class="text-gray-500 mt-2">Register multiple {{ $loginginfo->br_status == 2 ? 'members' : 'batchmates' }} for an event at once</p>
    </div>

    @if (Session::has('success'))
    <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-2xl p-4 flex items-start gap-3">
        <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <div>
            <p class="font-semibold text-green-800">Success!</p>
            <p class="text-sm text-green-700">{{ Session::get('success') }}</p>
        </div>
    </div>
    @endif

    @if (Session::has('error'))
    <div class="mb-6 bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 rounded-2xl p-4 flex items-start gap-3">
        <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-to-br from-red-500 to-rose-600 flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </div>
        <div>
            <p class="font-semibold text-red-800">Error!</p>
            <p class="text-sm text-red-700">{{ Session::get('error') }}</p>
        </div>
    </div>
    @endif

    {{-- Step 1: Select Event --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-purple-50">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm">1</div>
                <h2 class="text-lg font-bold text-gray-900">Select Event</h2>
            </div>
        </div>
        <div class="p-6">
            @if($events->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($events as $event)
                <label class="cursor-pointer">
                    <input type="radio" name="selected_event" value="{{ $event->id }}" 
                           class="peer sr-only event-radio"
                           data-payment="{{ $event->is_payment_required ? '1' : '0' }}"
                           data-fee="{{ $event->registration_fee }}"
                           data-guest-enabled="{{ $event->guest_enabled ? '1' : '0' }}"
                           data-guest-fee="{{ $event->guest_fee ?? 0 }}"
                           data-guest-label="{{ $event->guest_label ?? 'Guest' }}"
                           data-max-guests="{{ $event->max_guests ?? 10 }}"
                           {{ isset($selectedEvent) && $selectedEvent->id == $event->id ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border-2 border-gray-200 hover:border-indigo-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition-all">
                        <h3 class="font-semibold text-gray-900 mb-1">{{ $event->title }}</h3>
                        <p class="text-xs text-gray-500 mb-2">{{ \Carbon\Carbon::parse($event->from_date)->format('d M Y') }}</p>
                        @if($event->is_payment_required)
                        <span class="inline-flex items-center px-2 py-1 rounded-lg bg-purple-100 text-purple-700 text-xs font-semibold">৳{{ number_format($event->registration_fee) }}</span>
                        @else
                        <span class="inline-flex items-center px-2 py-1 rounded-lg bg-green-100 text-green-700 text-xs font-semibold">Free</span>
                        @endif
                    </div>
                </label>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-gray-500">No active events available for bulk registration</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Step 2: Select Members --}}
    <div id="members-section" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6" style="display: none;">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-green-50 to-emerald-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center text-white font-bold text-sm">2</div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Select Members</h2>
                        <p class="text-sm text-gray-500" id="member-count-text">Loading members...</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="select-all-btn" class="px-3 py-1.5 bg-indigo-100 text-indigo-700 rounded-lg text-xs font-medium hover:bg-indigo-200 transition-colors">
                        Select All
                    </button>
                    <button type="button" id="deselect-all-btn" class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium hover:bg-gray-200 transition-colors">
                        Deselect All
                    </button>
                </div>
            </div>
        </div>
        <div class="p-6">
            <div id="members-loading" class="text-center py-8">
                <svg class="animate-spin w-8 h-8 text-indigo-500 mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <p class="text-gray-500 mt-2">Loading members...</p>
            </div>
            <div id="members-list" class="hidden">
                <div class="mb-4">
                    <input type="text" id="member-search" placeholder="Search by name or phone..." class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 transition-all">
                </div>
                <div id="members-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 max-h-[500px] overflow-y-auto"></div>
                <div id="no-members" class="hidden text-center py-8">
                    <svg class="w-16 h-16 text-green-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <p class="text-gray-500">All members are already registered for this event!</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Step 3: Payment Summary --}}
    <div id="summary-section" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6" style="display: none;">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-orange-50">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-white font-bold text-sm">3</div>
                <h2 class="text-lg font-bold text-gray-900">Registration Summary</h2>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <span class="text-gray-600">Selected Members</span>
                    <span id="summary-count" class="text-xl font-bold text-gray-900">0</span>
                </div>
                <div id="summary-guests-row" class="flex items-center justify-between py-3 border-b border-gray-100 hidden">
                    <span class="text-gray-600">Total Guests</span>
                    <span id="summary-guests" class="text-xl font-bold text-gray-900">0</span>
                </div>
                <div id="summary-fee-row" class="flex items-center justify-between py-3 border-b border-gray-100">
                    <span class="text-gray-600">Registration Fee (per member)</span>
                    <span id="summary-fee" class="font-semibold text-gray-900">৳0</span>
                </div>
                <div id="summary-guest-fee-row" class="flex items-center justify-between py-3 border-b border-gray-100 hidden">
                    <span class="text-gray-600">Guest Fee</span>
                    <span id="summary-guest-fee" class="font-semibold text-gray-900">৳0</span>
                </div>
                <div class="flex items-center justify-between py-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl px-4 -mx-4">
                    <span class="text-lg font-semibold text-gray-900">Total Amount</span>
                    <span id="summary-total" class="text-2xl font-bold text-indigo-600">৳0</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Submit Button --}}
    <div id="submit-section" class="text-center" style="display: none;">
        <form id="bulk-registration-form" method="POST">
            @csrf
            <input type="hidden" name="event_id" id="form-event-id">
            <input type="hidden" name="members" id="form-members">
            <button type="submit" id="submit-btn" class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 text-white rounded-2xl font-bold text-base shadow-xl shadow-purple-200/50 hover:shadow-2xl hover:-translate-y-0.5 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span id="submit-btn-text">Register Selected Members</span>
            </button>
        </form>
    </div>
</div>

@push('footer')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    let selectedEvent = null;
    let members = [];
    let selectedMembers = {};
    
    // Event selection
    $('.event-radio').on('change', function() {
        selectedEvent = {
            id: $(this).val(),
            payment: $(this).data('payment') == 1,
            fee: parseFloat($(this).data('fee')) || 0,
            guestEnabled: $(this).data('guest-enabled') == 1,
            guestFee: parseFloat($(this).data('guest-fee')) || 0,
            guestLabel: $(this).data('guest-label'),
            maxGuests: parseInt($(this).data('max-guests')) || 10
        };
        
        loadMembers();
    });
    
    function loadMembers() {
        $('#members-section').show();
        $('#members-loading').show();
        $('#members-list').addClass('hidden');
        selectedMembers = {};
        
        $.get(`/events/bulk/members/${selectedEvent.id}`, function(data) {
            members = data.members || [];
            renderMembers();
            updateSummary();
        }).fail(function() {
            $('#members-loading').html('<p class="text-red-500">Failed to load members. Please try again.</p>');
        });
    }
    
    function renderMembers(searchTerm = '') {
        const $grid = $('#members-grid');
        $grid.empty();
        
        const filtered = members.filter(m => {
            if (!searchTerm) return true;
            const term = searchTerm.toLowerCase();
            return m.FullName.toLowerCase().includes(term) || 
                   (m.PhoneNumber && m.PhoneNumber.includes(term));
        });
        
        if (filtered.length === 0) {
            $('#no-members').removeClass('hidden');
            $('#members-grid').addClass('hidden');
        } else {
            $('#no-members').addClass('hidden');
            $('#members-grid').removeClass('hidden');
            
            filtered.forEach(member => {
                const isSelected = selectedMembers[member.id] !== undefined;
                const guestCount = selectedMembers[member.id]?.guest_count || 0;
                
                const card = `
                    <div class="member-item relative border-2 rounded-xl p-4 transition-all ${isSelected ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-indigo-300'}" data-id="${member.id}">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" 
                                   class="member-checkbox mt-1 w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" 
                                   value="${member.id}"
                                   ${isSelected ? 'checked' : ''}>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <img src="${member.FilePath ? '/Uploads/' + member.FilePath : '/idcard/no-image.png'}" 
                                         class="w-10 h-10 rounded-full object-cover border-2 border-gray-100" 
                                         alt=""
                                         onerror="this.src='/idcard/no-image.png'">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-900 truncate">${member.FullName}</p>
                                        <p class="text-xs text-gray-500">Batch ${member.Batch}</p>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500">${member.PhoneNumber || 'N/A'}</p>
                            </div>
                        </label>
                        ${selectedEvent.guestEnabled ? `
                        <div class="guest-counter mt-3 pt-3 border-t border-gray-200 ${isSelected ? '' : 'hidden'}">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-600">${selectedEvent.guestLabel}</span>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="guest-dec w-7 h-7 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center text-sm font-bold">-</button>
                                    <span class="guest-count w-8 text-center font-semibold text-gray-900">${guestCount}</span>
                                    <button type="button" class="guest-inc w-7 h-7 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center text-sm font-bold">+</button>
                                </div>
                            </div>
                        </div>
                        ` : ''}
                    </div>
                `;
                $grid.append(card);
            });
        }
        
        $('#members-loading').hide();
        $('#members-list').removeClass('hidden');
        $('#member-count-text').text(`${filtered.length} member${filtered.length !== 1 ? 's' : ''} available for registration`);
    }
    
    // Member search
    $('#member-search').on('input', function() {
        renderMembers($(this).val());
    });
    
    // Member checkbox change
    $(document).on('change', '.member-checkbox', function() {
        const id = $(this).val();
        const $card = $(this).closest('.member-item');
        
        if ($(this).is(':checked')) {
            selectedMembers[id] = { id: id, guest_count: 0 };
            $card.addClass('border-indigo-500 bg-indigo-50').removeClass('border-gray-200');
            $card.find('.guest-counter').removeClass('hidden');
        } else {
            delete selectedMembers[id];
            $card.removeClass('border-indigo-500 bg-indigo-50').addClass('border-gray-200');
            $card.find('.guest-counter').addClass('hidden');
            $card.find('.guest-count').text('0');
        }
        
        updateSummary();
    });
    
    // Guest increment/decrement
    $(document).on('click', '.guest-inc', function(e) {
        e.preventDefault();
        const $card = $(this).closest('.member-item');
        const id = $card.data('id');
        const $count = $card.find('.guest-count');
        let count = parseInt($count.text()) || 0;
        
        if (count < selectedEvent.maxGuests) {
            count++;
            $count.text(count);
            if (selectedMembers[id]) {
                selectedMembers[id].guest_count = count;
            }
            updateSummary();
        }
    });
    
    $(document).on('click', '.guest-dec', function(e) {
        e.preventDefault();
        const $card = $(this).closest('.member-item');
        const id = $card.data('id');
        const $count = $card.find('.guest-count');
        let count = parseInt($count.text()) || 0;
        
        if (count > 0) {
            count--;
            $count.text(count);
            if (selectedMembers[id]) {
                selectedMembers[id].guest_count = count;
            }
            updateSummary();
        }
    });
    
    // Select/Deselect All
    $('#select-all-btn').on('click', function() {
        $('.member-checkbox').each(function() {
            if (!$(this).is(':checked')) {
                $(this).prop('checked', true).trigger('change');
            }
        });
    });
    
    $('#deselect-all-btn').on('click', function() {
        $('.member-checkbox').each(function() {
            if ($(this).is(':checked')) {
                $(this).prop('checked', false).trigger('change');
            }
        });
    });
    
    function updateSummary() {
        const count = Object.keys(selectedMembers).length;
        let totalGuests = 0;
        
        Object.values(selectedMembers).forEach(m => {
            totalGuests += m.guest_count || 0;
        });
        
        const memberFees = count * selectedEvent.fee;
        const guestFees = totalGuests * selectedEvent.guestFee;
        const total = memberFees + guestFees;
        
        $('#summary-count').text(count);
        $('#summary-fee').text('৳' + selectedEvent.fee.toLocaleString());
        $('#summary-total').text('৳' + total.toLocaleString());
        
        if (selectedEvent.guestEnabled) {
            $('#summary-guests').text(totalGuests);
            $('#summary-guest-fee').text('৳' + guestFees.toLocaleString());
            $('#summary-guests-row, #summary-guest-fee-row').removeClass('hidden');
        } else {
            $('#summary-guests-row, #summary-guest-fee-row').addClass('hidden');
        }
        
        if (selectedEvent.payment && total > 0) {
            $('#summary-fee-row').removeClass('hidden');
            $('#submit-btn-text').text(`Proceed to Payment (৳${total.toLocaleString()})`);
        } else {
            if (!selectedEvent.payment) {
                $('#summary-fee-row').addClass('hidden');
            }
            $('#submit-btn-text').text(`Register ${count} Member${count !== 1 ? 's' : ''}`);
        }
        
        if (count > 0) {
            $('#summary-section, #submit-section').show();
            $('#submit-btn').prop('disabled', false);
        } else {
            $('#summary-section, #submit-section').hide();
        }
    }
    
    // Form submission
    $('#bulk-registration-form').on('submit', function(e) {
        e.preventDefault();
        
        const count = Object.keys(selectedMembers).length;
        if (count === 0) {
            alert('Please select at least one member');
            return;
        }
        
        $('#form-event-id').val(selectedEvent.id);
        $('#form-members').val(JSON.stringify(Object.values(selectedMembers)));
        
        // Set form action based on payment status
        let totalGuests = 0;
        Object.values(selectedMembers).forEach(m => totalGuests += m.guest_count || 0);
        const total = (count * selectedEvent.fee) + (totalGuests * selectedEvent.guestFee);
        
        if (selectedEvent.payment && total > 0) {
            this.action = `/events/bulk/payment/${selectedEvent.id}`;
        } else {
            this.action = `/events/bulk/free/${selectedEvent.id}`;
        }
        
        this.submit();
    });
    
    // Check if event is pre-selected (from URL or session)
    const preselectedEvent = $('.event-radio:checked');
    if (preselectedEvent.length) {
        preselectedEvent.trigger('change');
    }
});
</script>
@endpush
@endsection
