@extends('Admin.master')
@section('title', 'Manual Registration')

@push('header')
<style>
    .hero-section {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute; top: -50%; right: -10%;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.97);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(226,232,240,0.8);
        border-radius: 1.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 8px 32px rgba(0,0,0,0.06);
    }
    .glass-card-header {
        display: flex; align-items: center; gap: 1rem;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    .glass-card-body { padding: 1.5rem; }

    .step-badge {
        width: 2.75rem; height: 2.75rem; border-radius: 0.875rem;
        display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 700; font-size: 0.875rem;
        flex-shrink: 0;
    }

    .modern-input {
        width: 100%; padding: 0.625rem 0.875rem;
        font-size: 0.875rem; line-height: 1.5;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 0.75rem;
        color: #1e293b;
        transition: all 0.2s ease;
        outline: none;
    }
    .modern-input:focus {
        background: white;
        border-color: #818cf8;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    .modern-input::placeholder { color: #94a3b8; }

    .modern-label {
        display: block; font-size: 0.8125rem; font-weight: 600;
        color: #334155; margin-bottom: 0.375rem;
    }

    /* Search Results dropdown */
    .search-results {
        position: absolute; z-index: 50; top: 100%; left: 0; right: 0;
        background: white; border: 1px solid #e2e8f0;
        border-radius: 0.75rem; box-shadow: 0 10px 40px rgba(0,0,0,0.12);
        max-height: 300px; overflow-y: auto;
        display: none;
    }
    .search-results.show { display: block; }
    .search-result-item {
        padding: 0.75rem 1rem; cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
    }
    .search-result-item:hover { background: #f8fafc; }
    .search-result-item:last-child { border-bottom: none; }

    /* Selected member card */
    .member-card {
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        border: 1.5px solid #86efac;
        border-radius: 1rem; padding: 1.25rem;
    }

    /* Event info card */
    .event-info {
        background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
        border: 1.5px solid #a5b4fc;
        border-radius: 1rem; padding: 1rem;
    }

    .btn-primary {
        display: inline-flex; align-items: center; gap: 0.5rem;
        padding: 0.75rem 2rem;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: white; font-weight: 700; font-size: 0.875rem;
        border-radius: 0.75rem; border: none; cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(99,102,241,0.3);
    }
    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(99,102,241,0.4);
    }
    .btn-primary:disabled {
        opacity: 0.5; cursor: not-allowed; transform: none;
        box-shadow: none;
    }
</style>
@endpush

@section('content')

{{-- Hero Header --}}
<div class="hero-section rounded-2xl px-8 py-8 mb-8 relative z-10">
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Manual Registration</h1>
            </div>
            <p class="text-indigo-200/70 text-sm ml-[52px]">Register members manually for active events — cash / manual payment</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('event.report.view') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/10 backdrop-blur-sm border border-white/20 text-white text-sm font-semibold rounded-xl hover:bg-white/20 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Event Report
            </a>
        </div>
    </div>
</div>

{{-- Flash Messages --}}
@if(session('success'))
<div class="mb-6 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3" id="flashMsg">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <span class="font-medium text-sm">{{ session('success') }}</span>
</div>
@endif
@if(session('error'))
<div class="mb-6 px-5 py-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-3" id="flashMsg">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <span class="font-medium text-sm">{{ session('error') }}</span>
</div>
@endif

<form method="POST" action="{{ route('event.manual_registration.submit') }}" id="regForm">
@csrf

{{-- Step 1: Select Event --}}
<div class="glass-card mb-6">
    <div class="glass-card-header">
        <div class="step-badge" style="background: linear-gradient(135deg, #6366f1, #818cf8);">1</div>
        <div>
            <h3 class="text-base font-bold text-slate-800">Select Event</h3>
            <p class="text-xs text-slate-500 mt-0.5">Choose an active event for manual registration</p>
        </div>
    </div>
    <div class="glass-card-body">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="modern-label">Event *</label>
                <select class="modern-input" name="event_id" id="eventSelect" required>
                    <option value="">-- Select Event --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}"
                            data-fee="{{ $event->registration_fee }}"
                            data-guest="{{ $event->guest_enabled ? 1 : 0 }}"
                            data-guest-fee="{{ $event->guest_fee ?? 0 }}"
                            data-max-guests="{{ $event->max_guests ?? 10 }}"
                            data-guest-label="{{ $event->guest_label ?? 'Guests' }}"
                            data-donation="{{ $event->donation_enabled ? 1 : 0 }}"
                            data-donation-title="{{ $event->donation_title ?? 'Donation' }}"
                            data-size="{{ $event->is_view_on_size ? 1 : 0 }}"
                            data-size-name="{{ $event->size_name }}"
                            data-title="{{ $event->title }}"
                            data-place="{{ $event->place }}"
                            data-date="{{ $event->from_date ? \Carbon\Carbon::parse($event->from_date)->format('d M Y') : '' }}"
                            {{ old('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->title }} — ৳{{ number_format($event->registration_fee) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div id="eventInfoBox" style="display:none;">
                <label class="modern-label">Event Details</label>
                <div class="event-info">
                    <div class="text-sm font-bold text-indigo-800" id="eiTitle"></div>
                    <div class="text-xs text-indigo-600 mt-1">
                        <span id="eiPlace"></span> &bull; <span id="eiDate"></span>
                    </div>
                    <div class="text-sm font-bold text-indigo-700 mt-2">Registration Fee: ৳<span id="eiFee"></span></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Step 2: Search Member --}}
<div class="glass-card mb-6">
    <div class="glass-card-header">
        <div class="step-badge" style="background: linear-gradient(135deg, #8b5cf6, #a78bfa);">2</div>
        <div>
            <h3 class="text-base font-bold text-slate-800">Search Member</h3>
            <p class="text-xs text-slate-500 mt-0.5">Search by Member ID, Name, or Phone Number</p>
        </div>
    </div>
    <div class="glass-card-body">
        <div class="relative">
            <label class="modern-label">Search Member *</label>
            <input type="text" class="modern-input" id="memberSearch" placeholder="Type member ID, name, or phone..." autocomplete="off">
            <div class="search-results" id="searchResults"></div>
        </div>

        <input type="hidden" name="student_id" id="studentId" value="{{ old('student_id') }}">

        {{-- Selected member card --}}
        <div id="selectedMember" style="display:none;" class="mt-4">
            <div class="member-card">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-lg font-bold text-emerald-800" id="smName"></div>
                        <div class="flex items-center gap-4 mt-1 text-sm text-emerald-600">
                            <span><strong>ID:</strong> <span id="smUserId"></span></span>
                            <span><strong>Batch:</strong> <span id="smBatch"></span></span>
                            <span><strong>Phone:</strong> <span id="smPhone"></span></span>
                            <span><strong>Blood:</strong> <span id="smBlood"></span></span>
                        </div>
                    </div>
                    <button type="button" id="clearMember" class="w-8 h-8 rounded-lg bg-red-100 text-red-500 flex items-center justify-center hover:bg-red-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Already Registered Banner --}}
            <div id="alreadyRegistered" style="display:none;" class="mt-3 p-4 rounded-xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="flex-1">
                        <div class="font-bold text-amber-800 text-sm">Already Registered!</div>
                        <div class="text-xs text-amber-700 mt-1">
                            Token: <strong id="arToken" class="font-mono"></strong>
                            &bull; Current Guests: <strong id="arGuests"></strong>
                            &bull; Current Donation: ৳<strong id="arDonation"></strong>
                            &bull; Total Paid: ৳<strong id="arTotal"></strong>
                        </div>
                        <div class="text-xs text-amber-600 mt-1.5">
                            You can still add more guests or increase donation below. Only the additional amount will be collected.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Step 3: Registration Options --}}
<div class="glass-card mb-6" id="optionsSection" style="display:none;">
    <div class="glass-card-header">
        <div class="step-badge" style="background: linear-gradient(135deg, #059669, #34d399);">3</div>
        <div>
            <h3 class="text-base font-bold text-slate-800">Registration Options</h3>
            <p class="text-xs text-slate-500 mt-0.5">Configure guest, donation, and other options</p>
        </div>
    </div>
    <div class="glass-card-body">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            {{-- Guest Count --}}
            <div id="guestField" style="display:none;">
                <label class="modern-label" id="guestLabel">Guests</label>
                <input type="number" class="modern-input" name="guest_count" id="guestCount" value="0" min="0">
                <p class="text-xs text-slate-400 mt-1">Guest fee: ৳<span id="guestFeeInfo">0</span> each</p>
            </div>

            {{-- Teachers --}}
            <div id="teacherField" style="display:none;">
                <label class="modern-label">Teachers</label>
                <input type="number" class="modern-input" name="teacher_count" id="teacherCount" value="0" min="0">
                <p class="text-xs text-slate-400 mt-1">Teacher fee: ৳<span id="teacherFeeInfo">0</span> each</p>
            </div>

            {{-- Teacher Phone --}}
            <div id="teacherPhoneField" style="display:none;">
                <label class="modern-label">Teacher Phone (for SMS)</label>
                <input type="text" class="modern-input" name="teacher_phone" id="teacherPhone" placeholder="01XXXXXXXXX">
                <p class="text-xs text-slate-400 mt-1">SMS will be sent to this number</p>
            </div>

            {{-- Donation --}}
            <div id="donationField" style="display:none;">
                <label class="modern-label" id="donationLabel">Donation</label>
                <input type="number" class="modern-input" name="donation_amount" id="donationAmount" value="0" min="0" step="1">
            </div>

            {{-- Size --}}
            <div id="sizeField" style="display:none;">
                <label class="modern-label" id="sizeLabel">Size</label>
                <input type="text" class="modern-input" name="size" id="sizeInput" placeholder="e.g., L, XL, XXL">
            </div>
        </div>

        {{-- Amount Summary --}}
        <div class="mt-6 p-4 rounded-xl bg-gradient-to-r from-slate-50 to-indigo-50 border border-slate-200">
            <div class="flex flex-wrap items-center gap-6 text-sm">
                <div>
                    <span class="text-slate-500">Registration Fee:</span>
                    <span class="font-bold text-slate-700 ml-1">৳<span id="sumRegFee">0</span></span>
                </div>
                <div id="sumGuestRow" style="display:none;">
                    <span class="text-slate-500">Guest Fee:</span>
                    <span class="font-bold text-slate-700 ml-1">৳<span id="sumGuestFee">0</span></span>
                </div>
                <div id="sumTeacherRow" style="display:none;">
                    <span class="text-slate-500">Teacher Fee:</span>
                    <span class="font-bold text-slate-700 ml-1">৳<span id="sumTeacherFee">0</span></span>
                </div>
                <div id="sumDonationRow" style="display:none;">
                    <span class="text-slate-500">Donation:</span>
                    <span class="font-bold text-slate-700 ml-1">৳<span id="sumDonation">0</span></span>
                </div>
                <div class="ml-auto flex items-center gap-4">
                    <div id="sumAdditional" style="display:none;">
                        <span class="text-amber-600 font-semibold">Additional to collect:</span>
                        <span class="text-lg font-black text-amber-600 ml-1">৳<span id="sumAdditionalAmt">0</span></span>
                    </div>
                    <div>
                        <span class="text-slate-600 font-semibold">Total:</span>
                        <span class="text-xl font-black text-indigo-600 ml-1">৳<span id="sumTotal">0</span></span>
                    </div>
                </div>
            </div>
            <p class="text-xs text-slate-400 mt-2">
                <svg class="w-3.5 h-3.5 inline mr-0.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Payment: <strong>Cash / Manual Collection</strong> — this will be marked as "Manual" in reports
            </p>
        </div>
    </div>
</div>

{{-- Submit --}}
<div class="flex items-center gap-4" id="submitSection" style="display:none;">
    <button type="submit" class="btn-primary" id="submitBtn" disabled>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span id="submitBtnText">Register & Send SMS</span>
    </button>
    <p class="text-xs text-slate-400">Token will be auto-generated and SMS will be sent to the member</p>
</div>

</form>

@endsection

@push('footer')
<script>
$(function() {
    var searchUrl = "{{ route('event.manual_registration.search') }}";
    var checkUrl = "{{ route('event.manual_registration.check') }}";
    var searchTimer = null;
    var selectedEvent = null;
    var isUpdateMode = false;
    var existingData = null;

    // ---- Event Selection ----
    $('#eventSelect').on('change', function() {
        var opt = $(this).find(':selected');
        if (!opt.val()) {
            $('#eventInfoBox').hide();
            selectedEvent = null;
            updateOptions();
            return;
        }
        selectedEvent = {
            fee: parseFloat(opt.data('fee')) || 0,
            guestEnabled: opt.data('guest') == 1,
            guestFee: parseFloat(opt.data('guest-fee')) || 0,
            maxGuests: parseInt(opt.data('max-guests')) || 10,
            guestLabel: opt.data('guest-label') || 'Guests',
            donationEnabled: opt.data('donation') == 1,
            donationTitle: opt.data('donation-title') || 'Donation',
            sizeEnabled: opt.data('size') == 1,
            sizeName: opt.data('size-name') || 'Size',
            title: opt.data('title'),
            place: opt.data('place'),
            date: opt.data('date'),
        };
        $('#eiTitle').text(selectedEvent.title);
        $('#eiPlace').text(selectedEvent.place);
        $('#eiDate').text(selectedEvent.date);
        $('#eiFee').text(selectedEvent.fee.toLocaleString());
        $('#eventInfoBox').show();
        updateOptions();
    });

    function updateOptions() {
        if (!selectedEvent) {
            $('#optionsSection, #submitSection').hide();
            return;
        }

        // Guest
        if (selectedEvent.guestEnabled) {
            $('#guestField').show();
            $('#guestLabel').text(selectedEvent.guestLabel);
            $('#guestFeeInfo').text(selectedEvent.guestFee.toLocaleString());
        } else {
            $('#guestField').hide();
            $('#guestCount').val(0);
        }

        // Teachers - always show for manual registration (FREE)
        $('#teacherField').show();
        $('#teacherFeeInfo').text('0 (Free)');

        // Donation
        if (selectedEvent.donationEnabled) {
            $('#donationField').show();
            $('#donationLabel').text(selectedEvent.donationTitle);
        } else {
            $('#donationField').hide();
            $('#donationAmount').val(0);
        }

        // Size
        if (selectedEvent.sizeEnabled) {
            $('#sizeField').show();
            $('#sizeLabel').text(selectedEvent.sizeName || 'Size');
        } else {
            $('#sizeField').hide();
        }

        // Show options if member selected
        if ($('#studentId').val()) {
            $('#optionsSection, #submitSection').show();
        }

        calculateTotal();
    }

    function calculateTotal() {
        if (!selectedEvent) return;
        var regFee = selectedEvent.fee;
        var guests = parseInt($('#guestCount').val()) || 0;
        var teachers = parseInt($('#teacherCount').val()) || 0;
        var guestTotal = selectedEvent.guestEnabled ? (guests * selectedEvent.guestFee) : 0;
        var teacherTotal = 0; // Teachers are FREE
        var donation = parseFloat($('#donationAmount').val()) || 0;
        var total = regFee + guestTotal + teacherTotal + donation;

        $('#sumRegFee').text(regFee.toLocaleString());

        if (selectedEvent.guestEnabled && guestTotal > 0) {
            $('#sumGuestRow').show();
            $('#sumGuestFee').text(guestTotal.toLocaleString());
        } else {
            $('#sumGuestRow').hide();
        }

        if (teacherTotal > 0) {
            $('#sumTeacherRow').show();
            $('#sumTeacherFee').text(teacherTotal.toLocaleString());
        } else {
            $('#sumTeacherRow').hide();
        }

        if (selectedEvent.donationEnabled && donation > 0) {
            $('#sumDonationRow').show();
            $('#sumDonation').text(donation.toLocaleString());
        } else {
            $('#sumDonationRow').hide();
        }

        $('#sumTotal').text(total.toLocaleString());

        // Show teacher phone field only if teachers > 0
        if (teachers > 0) {
            $('#teacherPhoneField').show();
        } else {
            $('#teacherPhoneField').hide();
            $('#teacherPhone').val('');
        }

        // Show additional amount info in update mode
        if (isUpdateMode && existingData) {
            var additional = total - existingData.total_amount;
            if (additional > 0) {
                $('#sumAdditional').show();
                $('#sumAdditionalAmt').text(additional.toLocaleString());
            } else {
                $('#sumAdditional').hide();
            }
        } else {
            $('#sumAdditional').hide();
        }
    }

    $('#guestCount, #teacherCount, #donationAmount').on('input change', calculateTotal);

    // ---- Member Search ----
    $('#memberSearch').on('input', function() {
        var q = $(this).val().trim();
        clearTimeout(searchTimer);
        if (q.length < 2) {
            $('#searchResults').removeClass('show').html('');
            return;
        }
        searchTimer = setTimeout(function() {
            $.ajax({
                url: searchUrl,
                data: { q: q },
                dataType: 'json',
                success: function(members) {
                    if (members.length === 0) {
                        $('#searchResults').addClass('show').html(
                            '<div class="px-4 py-3 text-sm text-slate-400 text-center">No members found</div>'
                        );
                        return;
                    }
                    var html = '';
                    members.forEach(function(m) {
                        html += '<div class="search-result-item" data-id="' + m.id + '" data-userid="' + esc(m.UserId) + '" data-name="' + esc(m.FullName) + '" data-phone="' + esc(m.PhoneNumber) + '" data-batch="' + esc(m.Batch) + '" data-blood="' + esc(m.BloodGroup || '') + '">';
                        html += '<div class="font-semibold text-sm text-slate-800">' + esc(m.FullName) + '</div>';
                        html += '<div class="text-xs text-slate-500 mt-0.5">' + esc(m.UserId) + ' &bull; Batch ' + esc(m.Batch) + ' &bull; ' + esc(m.PhoneNumber) + '</div>';
                        html += '</div>';
                    });
                    $('#searchResults').addClass('show').html(html);
                }
            });
        }, 300);
    });

    // Click on search result
    $(document).on('click', '.search-result-item', function() {
        var el = $(this);
        $('#studentId').val(el.data('id'));
        $('#smName').text(el.data('name'));
        $('#smUserId').text(el.data('userid'));
        $('#smBatch').text(el.data('batch'));
        $('#smPhone').text(el.data('phone'));
        $('#smBlood').text(el.data('blood'));
        $('#selectedMember').show();
        $('#memberSearch').val('');
        $('#searchResults').removeClass('show').html('');
        $('#submitBtn').prop('disabled', false);
        if (selectedEvent) {
            updateOptions();
            $('#optionsSection, #submitSection').show();
        }
        checkExistingRegistration();
        calculateTotal();
    });

    // Also re-check when event changes and member is already selected
    $('#eventSelect').on('change.check', function() {
        if ($('#studentId').val()) {
            checkExistingRegistration();
        }
    });

    function checkExistingRegistration() {
        var eventId = $('#eventSelect').val();
        var studentId = $('#studentId').val();
        isUpdateMode = false;
        existingData = null;
        $('#alreadyRegistered').hide();
        $('#submitBtnText').text('Register & Send SMS');

        if (!eventId || !studentId) return;

        $.ajax({
            url: checkUrl,
            data: { event_id: eventId, student_id: studentId },
            dataType: 'json',
            success: function(res) {
                if (res.registered) {
                    isUpdateMode = true;
                    existingData = res;
                    $('#arToken').text(res.token);
                    $('#arGuests').text(res.guest_count);
                    $('#arDonation').text(res.donation_amount.toLocaleString());
                    $('#arTotal').text(res.total_amount.toLocaleString());
                    $('#alreadyRegistered').show();
                    // Pre-fill with existing values
                    $('#guestCount').val(res.guest_count).attr('min', res.guest_count);
                    $('#donationAmount').val(res.donation_amount).attr('min', res.donation_amount);
                    if (res.size) $('#sizeInput').val(res.size);
                    $('#submitBtnText').text('Update Registration');
                    calculateTotal();
                } else {
                    isUpdateMode = false;
                    existingData = null;
                    $('#alreadyRegistered').hide();
                    $('#guestCount').val(0).attr('min', 0);
                    $('#donationAmount').val(0).attr('min', 0);
                    $('#submitBtnText').text('Register & Send SMS');
                    calculateTotal();
                }
            }
        });
    }

    // Clear selected member
    $('#clearMember').on('click', function() {
        $('#studentId').val('');
        $('#selectedMember').hide();
        $('#alreadyRegistered').hide();
        $('#optionsSection, #submitSection').hide();
        $('#submitBtn').prop('disabled', true);
        isUpdateMode = false;
        existingData = null;
        $('#guestCount').val(0).attr('min', 0);
        $('#donationAmount').val(0).attr('min', 0);
        $('#submitBtnText').text('Register & Send SMS');
        $('#sumAdditional').hide();
    });

    // Close dropdown on outside click
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#memberSearch, #searchResults').length) {
            $('#searchResults').removeClass('show');
        }
    });

    function esc(s) {
        if (!s) return '';
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // Auto-dismiss flash
    setTimeout(function() { $('#flashMsg').fadeOut(500); }, 5000);

    // Trigger event change if pre-selected (old value)
    if ($('#eventSelect').val()) {
        $('#eventSelect').trigger('change');
    }
});
</script>
@endpush
