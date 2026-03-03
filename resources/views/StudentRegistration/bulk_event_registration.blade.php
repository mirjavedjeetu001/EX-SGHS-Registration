@extends('Home.app')
@section('title') Bulk Event Registration @endsection
@section('content')

@include('StudentRegistration._member_nav')

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-900 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            Bulk Registration — Batch {{ $loginginfo->Batch }}
        </h1>
        <p class="text-gray-500 text-sm mt-1">Register your batchmates for events ({{ $batchmates->count() }} members)</p>
    </div>

    @if (Session::has('success'))
    <div class="mb-4 bg-green-50 border border-green-200 rounded-xl p-3 flex items-center gap-2">
        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span class="text-sm text-green-700">{{ Session::get('success') }}</span>
    </div>
    @endif

    @if($events->count() == 0)
    <div class="bg-white rounded-xl shadow-sm border p-8 text-center">
        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <p class="text-gray-500">No active events available for bulk registration</p>
        <a href="{{ route('events') }}" class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg">View All Events</a>
    </div>
    @else

    <form id="bulk-form" method="POST" action="">
        @csrf
        
        {{-- Step 1: Select Event --}}
        <div class="bg-white rounded-xl shadow-sm border mb-4">
            <div class="px-4 py-3 border-b bg-indigo-50 rounded-t-xl">
                <h2 class="font-semibold text-gray-900 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs flex items-center justify-center">1</span>
                    Select Event
                </h2>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($events as $event)
                    <label class="cursor-pointer">
                        <input type="radio" name="event_id" value="{{ $event->id }}" 
                               class="peer sr-only event-select"
                               data-fee="{{ $event->registration_fee }}"
                               data-payment="{{ $event->is_payment_required ? '1' : '0' }}"
                               data-guest="{{ $event->guest_enabled ? '1' : '0' }}"
                               data-guest-fee="{{ $event->guest_fee ?? 0 }}"
                               required>
                        <div class="p-3 rounded-lg border-2 border-gray-200 hover:border-indigo-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition-all">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-medium text-gray-900 text-sm">{{ $event->title }}</p>
                                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($event->from_date)->format('d M Y') }}</p>
                                </div>
                                @if($event->is_payment_required)
                                <span class="px-2 py-0.5 bg-purple-100 text-purple-700 text-xs font-semibold rounded">৳{{ $event->registration_fee }}</span>
                                @else
                                <span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs font-semibold rounded">Free</span>
                                @endif
                            </div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Step 2: Select Members --}}
        <div class="bg-white rounded-xl shadow-sm border mb-4">
            <div class="px-4 py-3 border-b bg-green-50 rounded-t-xl flex items-center justify-between">
                <h2 class="font-semibold text-gray-900 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-green-600 text-white text-xs flex items-center justify-center">2</span>
                    Select Batchmates
                    <span id="member-stats" class="text-xs font-normal text-gray-500">(Loading...)</span>
                </h2>
                <div class="flex gap-2">
                    <button type="button" id="select-all" class="px-2 py-1 text-xs bg-indigo-100 text-indigo-700 rounded hover:bg-indigo-200">Select All</button>
                    <button type="button" id="deselect-all" class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded hover:bg-gray-200">Clear</button>
                </div>
            </div>
            <div class="p-4">
                {{-- Search --}}
                <div class="mb-3">
                    <input type="text" id="member-search" placeholder="Search by name or phone..." 
                           class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400">
                </div>
                
                {{-- Members Grid (loaded via AJAX) --}}
                <div id="members-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-[400px] overflow-y-auto">
                    <div class="col-span-2 text-center py-8 text-gray-400">
                        <svg class="w-8 h-8 mx-auto mb-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Select an event to load members
                    </div>
                </div>
            </div>
        </div>

        {{-- Summary & Submit --}}
        <div class="bg-white rounded-xl shadow-sm border p-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-sm text-gray-600">Selected: <span id="selected-count" class="font-bold text-indigo-600">0</span> members</p>
                    <p class="text-sm text-gray-600">Total: <span id="total-amount" class="font-bold text-green-600">৳0</span></p>
                </div>
                <button type="submit" id="submit-btn" disabled
                        class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl shadow-lg disabled:opacity-50 disabled:cursor-not-allowed hover:from-indigo-700 hover:to-purple-700 transition-all">
                    <span id="btn-text">Select Event & Members</span>
                </button>
            </div>
        </div>
    </form>
    @endif
</div>

@push('footer')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('bulk-form');
    const eventRadios = document.querySelectorAll('.event-select');
    const selectAllBtn = document.getElementById('select-all');
    const deselectAllBtn = document.getElementById('deselect-all');
    const searchInput = document.getElementById('member-search');
    const selectedCountEl = document.getElementById('selected-count');
    const totalAmountEl = document.getElementById('total-amount');
    const submitBtn = document.getElementById('submit-btn');
    const btnText = document.getElementById('btn-text');
    const membersGrid = document.getElementById('members-grid');
    const memberStats = document.getElementById('member-stats');
    
    let selectedEvent = null;
    let currentTotal = 0;
    let loadedMembers = [];
    
    // Load members via AJAX when event changes
    function loadMembers(eventId) {
        membersGrid.innerHTML = `
            <div class="col-span-2 text-center py-8 text-gray-400">
                <svg class="w-8 h-8 mx-auto mb-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Loading members...
            </div>
        `;
        memberStats.textContent = '(Loading...)';
        
        fetch(`/events/bulk/members/${eventId}`)
            .then(res => res.json())
            .then(data => {
                loadedMembers = data.members;
                const registeredCount = data.registered_count || 0;
                const availableCount = loadedMembers.filter(m => !m.is_registered).length;
                
                memberStats.innerHTML = `(<span class="text-green-600">${availableCount} available</span> • <span class="text-amber-600">${registeredCount} registered</span>)`;
                
                renderMembers(loadedMembers);
                updateSummary();
            })
            .catch(err => {
                membersGrid.innerHTML = `<div class="col-span-2 text-center py-8 text-red-500">Error loading members</div>`;
            });
    }
    
    function renderMembers(members) {
        if (members.length === 0) {
            membersGrid.innerHTML = `<div class="col-span-2 text-center py-8 text-gray-400">No members found</div>`;
            return;
        }
        
        let html = '';
        members.forEach(member => {
            const isRegistered = member.is_registered;
            const imgSrc = member.FilePath ? `{{ asset('Uploads') }}/${member.FilePath}` : `{{ asset('idcard/no-image.png') }}`;
            
            if (isRegistered) {
                // Already registered - show with badge, disabled
                html += `
                    <div class="member-item" data-name="${member.FullName.toLowerCase()}" data-phone="${member.PhoneNumber || ''}" data-id="${member.id}">
                        <div class="p-2.5 rounded-lg border-2 border-green-300 bg-green-50 opacity-75">
                            <div class="flex items-center gap-2">
                                <img src="${imgSrc}" class="w-8 h-8 rounded-full object-cover border-2 border-green-400" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-700 truncate">${member.FullName}</p>
                                    <p class="text-xs text-gray-500">${member.UserId} • ${member.PhoneNumber || ''}</p>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="px-2 py-0.5 bg-green-500 text-white text-[10px] font-bold rounded-full whitespace-nowrap">✓ Registered</span>
                                    ${member.token ? `<span class="text-[9px] text-green-600 font-mono">${member.token}</span>` : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                // Not registered - checkbox available
                html += `
                    <div class="member-item" data-name="${member.FullName.toLowerCase()}" data-phone="${member.PhoneNumber || ''}" data-id="${member.id}">
                        <label class="cursor-pointer block">
                            <input type="checkbox" name="members[]" value="${member.id}" class="peer sr-only member-checkbox" data-member-id="${member.id}">
                            <div class="p-2.5 rounded-lg border border-gray-200 hover:border-indigo-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition-all">
                                <div class="flex items-center gap-2">
                                    <img src="${imgSrc}" class="w-8 h-8 rounded-full object-cover border" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">${member.FullName}</p>
                                        <p class="text-xs text-gray-500">${member.UserId} • ${member.PhoneNumber || ''}</p>
                                    </div>
                                    <div class="peer-checked:block hidden">
                                        <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    </div>
                                </div>
                                <!-- Guest input -->
                                <div class="guest-input-wrapper hidden mt-2 pt-2 border-t border-indigo-200" data-for="${member.id}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs text-gray-600">Guests:</span>
                                        <div class="flex items-center gap-1">
                                            <button type="button" class="guest-minus w-6 h-6 rounded bg-gray-200 hover:bg-gray-300 flex items-center justify-center text-gray-600" data-member="${member.id}">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                            </button>
                                            <input type="number" name="guests[${member.id}]" value="0" min="0" max="10" 
                                                   class="guest-count w-12 h-7 text-center text-sm text-gray-900 font-bold border-2 border-indigo-300 rounded bg-white" 
                                                   data-member="${member.id}">
                                            <button type="button" class="guest-plus w-6 h-6 rounded bg-indigo-100 hover:bg-indigo-200 flex items-center justify-center text-indigo-600" data-member="${member.id}">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                `;
            }
        });
        
        membersGrid.innerHTML = html;
        bindMemberEvents();
    }
    
    function bindMemberEvents() {
        // Member checkbox change
        document.querySelectorAll('.member-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const memberId = this.dataset.memberId;
                const guestWrapper = document.querySelector(`.guest-input-wrapper[data-for="${memberId}"]`);
                
                if (this.checked && selectedEvent && selectedEvent.guestEnabled) {
                    guestWrapper.classList.remove('hidden');
                } else {
                    guestWrapper.classList.add('hidden');
                    const guestInput = guestWrapper.querySelector('.guest-count');
                    if (guestInput) guestInput.value = 0;
                }
                updateSummary();
            });
        });
        
        // Guest +/- buttons
        document.querySelectorAll('.guest-plus').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const memberId = this.dataset.member;
                const input = document.querySelector(`.guest-count[data-member="${memberId}"]`);
                let val = parseInt(input.value) || 0;
                if (val < 10) {
                    input.value = val + 1;
                    updateSummary();
                }
            });
        });
        
        document.querySelectorAll('.guest-minus').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const memberId = this.dataset.member;
                const input = document.querySelector(`.guest-count[data-member="${memberId}"]`);
                let val = parseInt(input.value) || 0;
                if (val > 0) {
                    input.value = val - 1;
                    updateSummary();
                }
            });
        });
        
        document.querySelectorAll('.guest-count').forEach(input => {
            input.addEventListener('change', updateSummary);
            input.addEventListener('click', e => e.stopPropagation());
        });
    }
    
    // Form submit handler
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!form.action || form.action === window.location.href || form.action === '') {
            alert('Please select an event first');
            return false;
        }
        
        const checkedBoxes = document.querySelectorAll('.member-checkbox:checked');
        if (checkedBoxes.length === 0) {
            alert('Please select at least one member');
            return false;
        }
        
        submitBtn.disabled = true;
        btnText.textContent = 'Processing...';
        
        const membersData = [];
        checkedBoxes.forEach(cb => {
            const memberId = cb.value;
            const guestInput = document.querySelector(`.guest-count[data-member="${cb.dataset.memberId}"]`);
            const guestCount = guestInput ? parseInt(guestInput.value) || 0 : 0;
            membersData.push({ id: parseInt(memberId), guest_count: guestCount });
        });
        
        const hiddenForm = document.createElement('form');
        hiddenForm.method = 'POST';
        hiddenForm.action = form.action;
        hiddenForm.style.display = 'none';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = document.querySelector('input[name="_token"]').value;
        hiddenForm.appendChild(csrfInput);
        
        membersData.forEach((member, index) => {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = `members[${index}][id]`;
            idInput.value = member.id;
            hiddenForm.appendChild(idInput);
            
            const guestInput = document.createElement('input');
            guestInput.type = 'hidden';
            guestInput.name = `members[${index}][guest_count]`;
            guestInput.value = member.guest_count;
            hiddenForm.appendChild(guestInput);
        });
        
        const totalInput = document.createElement('input');
        totalInput.type = 'hidden';
        totalInput.name = 'total_amount';
        totalInput.value = currentTotal;
        hiddenForm.appendChild(totalInput);
        
        document.body.appendChild(hiddenForm);
        hiddenForm.submit();
        return false;
    });
    
    // Auto-select first event on page load
    if (eventRadios.length > 0) {
        const firstRadio = eventRadios[0];
        firstRadio.checked = true;
        selectedEvent = {
            id: firstRadio.value,
            fee: parseFloat(firstRadio.dataset.fee) || 0,
            payment: firstRadio.dataset.payment === '1',
            guestEnabled: firstRadio.dataset.guest === '1',
            guestFee: parseFloat(firstRadio.dataset.guestFee) || 0
        };
        loadMembers(selectedEvent.id);
        updateSummary();
    }
    
    // Event selection
    eventRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            selectedEvent = {
                id: this.value,
                fee: parseFloat(this.dataset.fee) || 0,
                payment: this.dataset.payment === '1',
                guestEnabled: this.dataset.guest === '1',
                guestFee: parseFloat(this.dataset.guestFee) || 0
            };
            loadMembers(selectedEvent.id);
            updateSummary();
        });
    });
    
    // Select/Deselect all (only non-registered)
    selectAllBtn.addEventListener('click', function() {
        document.querySelectorAll('.member-item:not([style*="display: none"]) .member-checkbox').forEach(cb => {
            cb.checked = true;
            const memberId = cb.dataset.memberId;
            const guestWrapper = document.querySelector(`.guest-input-wrapper[data-for="${memberId}"]`);
            if (selectedEvent && selectedEvent.guestEnabled && guestWrapper) {
                guestWrapper.classList.remove('hidden');
            }
        });
        updateSummary();
    });
    
    deselectAllBtn.addEventListener('click', function() {
        document.querySelectorAll('.member-checkbox').forEach(cb => {
            cb.checked = false;
            const memberId = cb.dataset.memberId;
            const guestWrapper = document.querySelector(`.guest-input-wrapper[data-for="${memberId}"]`);
            if (guestWrapper) {
                guestWrapper.classList.add('hidden');
                const guestInput = guestWrapper.querySelector('.guest-count');
                if (guestInput) guestInput.value = 0;
            }
        });
        updateSummary();
    });
    
    // Search
    searchInput.addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('.member-item').forEach(item => {
            const name = item.dataset.name || '';
            const phone = item.dataset.phone || '';
            const show = name.includes(term) || phone.includes(term);
            item.style.display = show ? '' : 'none';
        });
    });
    
    function updateSummary() {
        const checkedBoxes = document.querySelectorAll('.member-checkbox:checked');
        const selectedCount = checkedBoxes.length;
        selectedCountEl.textContent = selectedCount;
        
        const fee = selectedEvent ? selectedEvent.fee : 0;
        const guestFee = selectedEvent ? selectedEvent.guestFee : 0;
        
        let totalGuests = 0;
        if (selectedEvent && selectedEvent.guestEnabled) {
            checkedBoxes.forEach(cb => {
                const memberId = cb.dataset.memberId;
                const guestInput = document.querySelector(`.guest-count[data-member="${memberId}"]`);
                if (guestInput) totalGuests += parseInt(guestInput.value) || 0;
            });
        }
        
        const memberTotal = selectedCount * fee;
        const guestTotal = totalGuests * guestFee;
        const total = memberTotal + guestTotal;
        currentTotal = total;
        
        let totalText = '৳' + total.toLocaleString();
        if (totalGuests > 0) totalText += ` (${selectedCount} members + ${totalGuests} guests)`;
        totalAmountEl.innerHTML = totalText;
        
        const canSubmit = selectedEvent && selectedCount > 0;
        submitBtn.disabled = !canSubmit;
        
        if (canSubmit) {
            if (selectedEvent.payment && total > 0) {
                btnText.textContent = `Pay ৳${total.toLocaleString()} & Register`;
                form.action = `/events/bulk/payment/${selectedEvent.id}`;
            } else {
                btnText.textContent = `Register ${selectedCount} Members`;
                form.action = `/events/bulk/free/${selectedEvent.id}`;
            }
        } else {
            btnText.textContent = 'Select Event & Members';
        }
    }
});
</script>
@endpush
@endsection
