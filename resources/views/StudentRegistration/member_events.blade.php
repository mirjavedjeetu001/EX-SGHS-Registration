@extends('Home.app')
@section('title') Event Registrations @endsection
@section('content')

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Page Header --}}
    <div class="relative rounded-2xl overflow-hidden mb-8">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-700"></div>
        <div class="absolute inset-0 opacity-10" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='1' cy='1' r='1' fill='white'/%3E%3C/svg%3E&quot;);"></div>
        <div class="absolute -top-20 -right-20 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        <div class="relative p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight flex items-center gap-3">
                        <svg class="w-7 h-7 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Event Registrations
                    </h1>
                    <p class="text-emerald-100/80 text-sm mt-1.5 ml-10">
                        @if($loggeduserinfo->br_status == 2)
                            All batch event registration data
                        @else
                            Batch {{ $loggeduserinfo->Batch }} event registration data
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    @if($loggeduserinfo->br_status == 2)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-purple-400/30 text-purple-100 border border-purple-300/30">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Admin — All Batches
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-amber-400/30 text-amber-100 border border-amber-300/30">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            BR — Batch {{ $loggeduserinfo->Batch }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-6 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50/80 to-white">
            <h3 class="text-sm font-bold text-gray-700 flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Filters
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                {{-- Event --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Event</label>
                    <select id="eventFilter" class="w-full px-3 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 outline-none transition-all">
                        <option value="">All Events</option>
                        @php $hasInactive = false; @endphp
                        @foreach ($events as $ev)
                            @if ($ev->is_active)
                                <option value="{{ $ev->id }}">● {{ $ev->title }}</option>
                            @else
                                @if (!$hasInactive)
                                    <option disabled>───── Inactive ─────</option>
                                    @php $hasInactive = true; @endphp
                                @endif
                                <option value="{{ $ev->id }}">{{ $ev->title }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                {{-- Batch (Admin only) --}}
                @if($loggeduserinfo->br_status == 2)
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Batch</label>
                    <select id="batchFilter" class="w-full px-3 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 outline-none transition-all">
                        <option value="">All Batches</option>
                        @foreach ($batchs as $b)
                            <option value="{{ $b->Batch }}">{{ $b->Batch }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                {{-- Keyword --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Search</label>
                    <input type="text" id="keywordFilter" class="w-full px-3 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 outline-none transition-all" placeholder="Name or phone...">
                </div>
            </div>
        </div>
    </div>

    {{-- Results --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden relative" id="resultsCard">
        {{-- Loading --}}
        <div id="loadingOverlay" style="display:none;" class="absolute inset-0 z-30 flex items-center justify-center bg-white/80 backdrop-blur-sm rounded-2xl">
            <div class="flex flex-col items-center gap-2">
                <div class="flex gap-1.5">
                    <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-bounce" style="animation-delay:0s;"></span>
                    <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-bounce" style="animation-delay:0.15s;"></span>
                    <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-bounce" style="animation-delay:0.3s;"></span>
                </div>
                <p class="text-sm text-gray-500 font-medium">Loading...</p>
            </div>
        </div>

        {{-- Header --}}
        <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-gray-900">Registrations</h3>
                <p class="text-xs text-gray-500" id="totalCount">Select an event to view data</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" id="printBtn" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-50 border border-amber-200 text-amber-700 text-sm font-semibold rounded-lg hover:bg-amber-100 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border-collapse" id="dataTable">
                <thead id="thead"></thead>
                <tbody id="tbody">
                    <tr><td colspan="10" class="text-center py-12 text-gray-400 text-sm">Select an event to see registrations</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('footer')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(function() {
    var dataUrl = "{{ route('member_events_data') }}";
    var printUrl = "{{ route('member_events_print') }}";
    var timer = null;
    var isAdmin = {{ $loggeduserinfo->br_status == 2 ? 'true' : 'false' }};

    $('#eventFilter').on('change', function() { fetchData(); });
    if (isAdmin) { $('#batchFilter').on('change', function() { fetchData(); }); }
    $('#keywordFilter').on('keyup', function() { clearTimeout(timer); timer = setTimeout(fetchData, 400); });

    function fetchData() {
        var params = {
            event_id: $('#eventFilter').val(),
            keyword: $('#keywordFilter').val()
        };
        if (isAdmin) params.batch = $('#batchFilter').val();

        $('#loadingOverlay').show();

        $.ajax({
            url: dataUrl,
            type: 'GET',
            data: params,
            dataType: 'json',
            success: function(res) {
                $('#loadingOverlay').hide();
                renderTable(res);
            },
            error: function() {
                $('#loadingOverlay').hide();
                $('#tbody').html('<tr><td colspan="10" class="text-center py-8 text-red-400 text-sm">Error loading data</td></tr>');
            }
        });
    }

    function renderTable(res) {
        var data = res.data || [];
        var fields = res.fields || [];
        var total = res.total || 0;
        var eventId = res.event_id;

        $('#totalCount').text(total + ' registration' + (total !== 1 ? 's' : '') + ' found');

        // Header
        var th = '<tr>';
        th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">#</th>';
        th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">Name</th>';
        th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">Batch</th>';
        th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">ID</th>';
        if (!eventId) th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">Event</th>';
        if (eventId) th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">Token</th>';
        th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">Phone</th>';
        if (eventId) {
            th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">Guest</th>';
            th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">Donation</th>';
            th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">Amount</th>';
            th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">Payment</th>';
        }
        fields.forEach(function(f) {
            th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">' + esc(f.label) + '</th>';
        });
        th += '<th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 border-b-2 border-gray-100">Date</th>';
        th += '</tr>';
        $('#thead').html(th);

        if (data.length === 0) {
            var cols = 6 + (!eventId ? 1 : 0) + (eventId ? 5 : 0) + fields.length;
            $('#tbody').html('<tr><td colspan="' + cols + '" class="text-center py-12 text-gray-400 text-sm">No registrations found</td></tr>');
            return;
        }

        var html = '';
        data.forEach(function(r, i) {
            html += '<tr class="hover:bg-gray-50 transition-colors">';
            html += '<td class="px-4 py-3 text-xs text-gray-400 font-mono border-b border-gray-50">' + (i+1) + '</td>';
            html += '<td class="px-4 py-3 text-sm font-semibold text-gray-800 border-b border-gray-50">' + esc(r.FullName) + '</td>';
            html += '<td class="px-4 py-3 border-b border-gray-50"><span class="inline-flex px-2 py-0.5 text-xs font-bold rounded-full bg-indigo-50 text-indigo-600">' + esc(r.Batch) + '</span></td>';
            html += '<td class="px-4 py-3 text-xs text-gray-500 font-mono border-b border-gray-50">' + esc(r.UserId) + '</td>';
            if (!eventId) html += '<td class="px-4 py-3 text-sm text-indigo-600 font-medium border-b border-gray-50">' + esc(r.title) + '</td>';
            if (eventId) html += '<td class="px-4 py-3 text-xs text-emerald-600 font-mono font-bold border-b border-gray-50">' + esc(r.token || '-') + '</td>';
            html += '<td class="px-4 py-3 text-sm text-gray-600 border-b border-gray-50">' + esc(r.PhoneNumber) + '</td>';
            if (eventId) {
                html += '<td class="px-4 py-3 text-sm text-gray-700 font-medium border-b border-gray-50">' + (r.guest_count || 0) + '</td>';
                var donation = parseFloat(r.donation_amount) || 0;
                if (donation > 0) {
                    html += '<td class="px-4 py-3 text-sm text-teal-600 font-medium border-b border-gray-50">৳' + donation.toLocaleString() + '</td>';
                } else {
                    html += '<td class="px-4 py-3 text-sm text-gray-400 border-b border-gray-50">\u2014</td>';
                }
                var payStatus = r.payment_status || 'pending';
                if (payStatus === 'free') {
                    html += '<td class="px-4 py-3 text-sm text-gray-400 border-b border-gray-50">Free</td>';
                } else {
                    html += '<td class="px-4 py-3 text-sm text-gray-700 border-b border-gray-50">৳' + (parseFloat(r.total_amount) || 0).toLocaleString() + '</td>';
                }
                var payClass = payStatus === 'paid' ? 'bg-green-50 text-green-600' : (payStatus === 'free' ? 'bg-blue-50 text-blue-600' : 'bg-amber-50 text-amber-600');
                html += '<td class="px-4 py-3 border-b border-gray-50"><span class="inline-flex px-2 py-0.5 text-xs font-bold rounded-full ' + payClass + '">' + esc(payStatus.charAt(0).toUpperCase() + payStatus.slice(1)) + '</span></td>';
            }

            fields.forEach(function(f) {
                var val = (r.field_values && r.field_values[f.id] !== undefined && r.field_values[f.id] !== null) ? r.field_values[f.id] : '';
                if (f.type === 'checkbox') {
                    if (val === '1' || val === 1) html += '<td class="px-4 py-3 border-b border-gray-50"><span class="inline-flex px-2 py-0.5 text-xs font-bold rounded-full bg-green-50 text-green-600">Yes</span></td>';
                    else if (val === '0' || val === 0) html += '<td class="px-4 py-3 border-b border-gray-50"><span class="inline-flex px-2 py-0.5 text-xs font-bold rounded-full bg-red-50 text-red-600">No</span></td>';
                    else html += '<td class="px-4 py-3 border-b border-gray-50 text-gray-400">\u2014</td>';
                } else {
                    html += '<td class="px-4 py-3 text-sm text-gray-700 border-b border-gray-50">' + (val ? esc(String(val)) : '<span class="text-gray-400">\u2014</span>') + '</td>';
                }
            });

            html += '<td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap border-b border-gray-50">' + fmtDate(r.created_at) + '</td>';
            html += '</tr>';
        });
        $('#tbody').html(html);
    }

    // Print
    $('#printBtn').on('click', function() {
        var params = {
            event_id: $('#eventFilter').val(),
            keyword: $('#keywordFilter').val()
        };
        if (isAdmin) params.batch = $('#batchFilter').val();
        window.open(printUrl + '?' + $.param(params), '_blank');
    });

    function esc(s) { if (!s) return ''; return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
    function fmtDate(dt) {
        if (!dt) return '';
        var d = new Date(dt);
        var m = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        var h = d.getHours(), mn = d.getMinutes(), ap = h >= 12 ? 'pm' : 'am';
        h = h % 12; if (h === 0) h = 12;
        return m[d.getMonth()] + ' ' + String(d.getDate()).padStart(2,'0') + ', ' + d.getFullYear();
    }

    // Auto-load if there's an active event
    fetchData();
});
</script>
@endpush

@stop
