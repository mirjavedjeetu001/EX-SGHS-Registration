<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print Tokens — {{ $event->title ?? 'Event' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Poppins', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .no-print { margin-bottom: 20px; }
        .header { 
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            padding: 20px 25px; 
            border-radius: 16px; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .header h1 { 
            font-size: 22px; 
            color: #1a1a2e; 
            font-weight: 700;
        }
        .header p { font-size: 14px; color: #666; }
        .btn { 
            padding: 10px 20px; 
            border-radius: 10px; 
            font-weight: 600; 
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }
        .btn-back { background: #f1f5f9; color: #475569; }
        .btn-back:hover { background: #e2e8f0; }
        .btn-print { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; }
        .btn-print:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102,126,234,0.4); }
        .btn-download { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: #fff; }
        .btn-download:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(17,153,142,0.4); }
        
        .filter-row {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
        }
        .filter-row label {
            font-size: 13px;
            color: #374151;
            font-weight: 600;
        }
        .filter-row select {
            padding: 8px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 13px;
            background: #fff;
            min-width: 140px;
            font-weight: 500;
            cursor: pointer;
        }
        .filter-row select:focus { border-color: #667eea; outline: none; }
        .filter-count {
            margin-left: auto;
            font-size: 13px;
            color: #fff;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        /* Token Grid - 3 per row */
        .tokens-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 20px;
        }
        
        /* Premium Token Card */
        .token-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 16px;
            overflow: hidden;
            page-break-inside: avoid;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: 1px solid rgba(102,126,234,0.2);
            position: relative;
        }
        .token-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }
        .token-card.hidden { display: none; }
        
        .token-top {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            padding: 10px 14px;
            text-align: center;
            position: relative;
        }
        .token-top::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 12px solid transparent;
            border-right: 12px solid transparent;
            border-top: 10px solid #16213e;
        }
        
        .brand {
            font-size: 8px;
            color: #667eea;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .event-title {
            font-size: 11px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 2px;
        }
        .event-date {
            font-size: 9px;
            color: #a5b4fc;
            font-weight: 500;
        }
        
        .token-body {
            padding: 16px 60px 14px 16px;
            text-align: center;
            position: relative;
            min-height: 95px;
        }
        .token-qr {
            position: absolute;
            top: 12px;
            right: 10px;
            width: 45px;
            height: 45px;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            background: #fff;
        }
        
        .token-number {
            font-size: 17px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: 'Courier New', monospace;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }
        
        .attendee-name {
            font-size: 11px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 4px;
            line-height: 1.3;
            word-wrap: break-word;
            max-width: 100%;
        }
        .guest-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            margin-top: 4px;
        }
        .guest-of-label {
            font-size: 9px;
            color: #764ba2;
            font-weight: 600;
            margin-bottom: 2px;
            letter-spacing: 0.5px;
        }
        .token-card.is-guest::before {
            background: linear-gradient(90deg, #f093fb 0%, #f5576c 50%, #feca57 100%);
        }
        .token-card.is-guest .token-top {
            background: linear-gradient(135deg, #2d1b69 0%, #11001c 100%);
        }
        .token-card.is-guest .token-top::after {
            border-top-color: #11001c;
        }
        .token-card.is-guest .brand {
            color: #f093fb;
        }
        
        .batch-badge {
            display: inline-block;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: #fff;
            padding: 3px 10px;
            border-radius: 14px;
            font-size: 9px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .token-footer {
            background: #f8fafc;
            padding: 8px 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px dashed #e2e8f0;
        }
        .status-paid {
            font-size: 8px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            padding: 3px 8px;
            border-radius: 5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .status-pending {
            font-size: 8px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            padding: 3px 8px;
            border-radius: 5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .amount {
            font-size: 13px;
            font-weight: 800;
            color: #1a1a2e;
        }
        .source-badge {
            font-size: 7px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .source-manual {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }
        .source-gateway {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: rgba(255,255,255,0.95);
            border-radius: 16px;
            margin-top: 20px;
        }
        .empty-state h3 { color: #1a1a2e; font-size: 18px; }
        
        /* Print Styles */
        @media print {
            body { 
                background: #fff !important; 
                padding: 5mm !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print { display: none !important; }
            .tokens-grid {
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 12px !important;
                margin-top: 0 !important;
            }
            .token-card {
                box-shadow: none !important;
                border: 1px solid #667eea !important;
            }
            .token-card::before {
                background: #667eea !important;
            }
            .token-card.hidden { display: none !important; }
            .token-top {
                background: #1a1a2e !important;
            }
            .token-top::after {
                border-top-color: #1a1a2e !important;
            }
            .token-card.is-guest .token-top {
                background: #2d1b69 !important;
            }
            .token-card.is-guest .token-top::after {
                border-top-color: #2d1b69 !important;
            }
            .token-card.is-guest::before {
                background: #f093fb !important;
            }
            .brand { color: #667eea !important; }
            .event-title { color: #fff !important; }
            .event-date { color: #a5b4fc !important; }
            .token-number {
                color: #667eea !important;
                -webkit-text-fill-color: #667eea !important;
            }
            .batch-badge {
                background: #f5576c !important;
                color: #fff !important;
            }
            .status-paid {
                background: #11998e !important;
                color: #fff !important;
            }
            .status-pending {
                background: #f5576c !important;
                color: #fff !important;
            }
            @page {
                size: A4;
                margin: 8mm;
            }
        }
    </style>
</head>
<body>
    {{-- Header with Filters --}}
    <div class="no-print">
        <div class="header">
            <div class="header-top">
                <div>
                    <h1>🎫 {{ $event->title ?? 'Event Tokens' }}</h1>
                    @php
                        $totalGuests = $registrations->sum('guest_count');
                        $totalTeachers = $registrations->sum('teacher_count');
                        $totalTokens = $registrations->count() + $totalGuests + $totalTeachers;
                    @endphp
                    <p>Total: {{ $totalTokens }} tokens ({{ $registrations->count() }} members + {{ $totalGuests }} guests + {{ $totalTeachers }} teachers)</p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <a href="{{ url()->previous() }}" class="btn btn-back">← Back</a>
                    <button onclick="downloadCSV()" class="btn btn-download">📥 Download</button>
                    <button onclick="window.print()" class="btn btn-print">🖨️ Print</button>
                </div>
            </div>
            <div class="filter-row">
                <label>🔍 Filter by Batch:</label>
                <select id="batchFilter" onchange="filterByBatch()">
                    <option value="">All Batches</option>
                    @php
                        $batches = $registrations->pluck('Batch')->unique()->filter()->sort()->values();
                    @endphp
                    @foreach($batches as $batch)
                        <option value="{{ $batch }}">{{ $batch }}</option>
                    @endforeach
                </select>
                <label>👤 Type:</label>
                <select id="typeFilter" onchange="applyFilters()">
                    <option value="">All Tokens</option>
                    <option value="member">Members Only</option>
                    <option value="guest">Guests Only</option>
                    <option value="teacher">Teachers Only</option>
                </select>
                <label>💳 Source:</label>
                <select id="sourceFilter" onchange="applyFilters()">
                    <option value="">All</option>
                    <option value="manual">Manual</option>
                    <option value="gateway">Gateway</option>
                </select>
                <div class="filter-count">
                    <span id="visibleCount">{{ $totalTokens }}</span> tokens
                </div>
            </div>
        </div>
    </div>

    {{-- Token Grid --}}
    @if($registrations->count() > 0)
    <div class="tokens-grid" id="tokensGrid">
        @foreach($registrations as $reg)
        {{-- Member's own token card --}}
        @php
            $guestCount = $reg->guest_count ?? 0;
            $teacherCount = $reg->teacher_count ?? 0;
            $regFee = $event->registration_fee ?? 0;
        @endphp
        @php $isManual = ($reg->remark ?? '') === 'manual'; @endphp
        <div class="token-card" data-batch="{{ $reg->Batch ?? '' }}" data-name="{{ $reg->FullName ?? '' }}" data-token="{{ $reg->token }}" data-amount="{{ $regFee }}" data-status="{{ $reg->payment_status ?? '' }}" data-guests="{{ $guestCount }}" data-teachers="{{ $teacherCount }}" data-type="member" data-source="{{ $isManual ? 'manual' : 'gateway' }}">
            <div class="token-top">
                <div class="brand">✦ EX-SGHS ✦</div>
                <div class="event-title">{{ Str::limit($event->title, 22) }}</div>
                <div class="event-date">{{ $event->from_date ? \Carbon\Carbon::parse($event->from_date)->format('d M Y') : '' }}</div>
            </div>
            <div class="token-body">
                <img class="token-qr" src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ urlencode(url('/verify-token/' . $reg->token)) }}" alt="QR">
                <div class="token-number">{{ $reg->token }}</div>
                <div class="attendee-name">{{ $reg->FullName ?? 'N/A' }}</div>
                <div class="batch-badge">Batch {{ $reg->Batch ?? 'N/A' }}</div>
                @if($guestCount > 0)
                <div class="guest-badge">+{{ $guestCount }} Guest{{ $guestCount > 1 ? 's' : '' }}</div>
                @endif
                @if($teacherCount > 0)
                <div class="guest-badge" style="background:#7c3aed;">+{{ $teacherCount }} Teacher{{ $teacherCount > 1 ? 's' : '' }}</div>
                @endif
            </div>
            <div class="token-footer">
                <span class="{{ strtolower($reg->payment_status) == 'paid' ? 'status-paid' : 'status-pending' }}">
                    {{ $reg->payment_status ?? 'N/A' }}
                </span>
                <span class="source-badge {{ $isManual ? 'source-manual' : 'source-gateway' }}">{{ $isManual ? 'Manual' : 'Gateway' }}</span>
                <span class="amount">৳{{ number_format($reg->total_amount ?? 0, 0) }}</span>
            </div>
        </div>

        {{-- Separate token cards for each guest --}}
        @for($g = 1; $g <= $guestCount; $g++)
        <div class="token-card is-guest" data-batch="{{ $reg->Batch ?? '' }}" data-name="{{ $reg->FullName ?? '' }}" data-token="{{ $reg->token }}-G{{ $g }}" data-amount="{{ $regFee }}" data-status="{{ $reg->payment_status ?? '' }}" data-guests="0" data-type="guest" data-source="{{ $isManual ? 'manual' : 'gateway' }}">
            <div class="token-top">
                <div class="brand">✦ EX-SGHS ✦</div>
                <div class="event-title">{{ Str::limit($event->title, 22) }}</div>
                <div class="event-date">{{ $event->from_date ? \Carbon\Carbon::parse($event->from_date)->format('d M Y') : '' }}</div>
            </div>
            <div class="token-body">
                <img class="token-qr" src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ urlencode(url('/verify-token/' . $reg->token)) }}" alt="QR">
                <div class="token-number">{{ $reg->token }}-G{{ $g }}</div>
                <div class="guest-of-label">Guest of</div>
                <div class="attendee-name">{{ $reg->FullName ?? 'N/A' }}</div>
                <div class="batch-badge">Guest {{ $g }}</div>
            </div>
            <div class="token-footer">
                <span class="{{ strtolower($reg->payment_status) == 'paid' ? 'status-paid' : 'status-pending' }}">
                    {{ $reg->payment_status ?? 'N/A' }}
                </span>
                <span class="source-badge {{ $isManual ? 'source-manual' : 'source-gateway' }}">{{ $isManual ? 'Manual' : 'Gateway' }}</span>
                <span class="amount">৳{{ number_format($regFee, 0) }}</span>
            </div>
        </div>
        @endfor

        {{-- Separate token cards for each teacher --}}
        @for($t = 1; $t <= $teacherCount; $t++)
        <div class="token-card is-teacher" data-batch="{{ $reg->Batch ?? '' }}" data-name="{{ $reg->FullName ?? '' }}" data-token="{{ $reg->token }}-T{{ $t }}" data-amount="0" data-status="{{ $reg->payment_status ?? '' }}" data-guests="0" data-type="teacher" data-source="{{ $isManual ? 'manual' : 'gateway' }}">
            <div class="token-top" style="background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);">
                <div class="brand">✦ EX-SGHS ✦</div>
                <div class="event-title">{{ Str::limit($event->title, 22) }}</div>
                <div class="event-date">{{ $event->from_date ? \Carbon\Carbon::parse($event->from_date)->format('d M Y') : '' }}</div>
            </div>
            <div class="token-body">
                <img class="token-qr" src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ urlencode(url('/verify-token/' . $reg->token)) }}" alt="QR">
                <div class="token-number">{{ $reg->token }}-T{{ $t }}</div>
                <div class="guest-of-label" style="color:#7c3aed;">Teacher (Invited by)</div>
                <div class="attendee-name">{{ $reg->FullName ?? 'N/A' }}</div>
                <div class="batch-badge" style="background:#7c3aed;">Teacher {{ $t }}</div>
            </div>
            <div class="token-footer">
                <span class="status-paid">FREE</span>
                <span class="source-badge {{ $isManual ? 'source-manual' : 'source-gateway' }}">{{ $isManual ? 'Manual' : 'Gateway' }}</span>
                <span class="amount" style="color:#7c3aed;">৳0</span>
            </div>
        </div>
        @endfor
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <h3>No Tokens Found</h3>
        <p>No registrations match your filters.</p>
    </div>
    @endif

    <script>
        function filterByBatch() {
            applyFilters();
        }

        function applyFilters() {
            var batch = document.getElementById('batchFilter').value;
            var type = document.getElementById('typeFilter').value;
            var source = document.getElementById('sourceFilter').value;
            var cards = document.querySelectorAll('.token-card');
            var visible = 0;
            
            cards.forEach(function(card) {
                var batchMatch = (batch === '' || card.dataset.batch === batch);
                var typeMatch = (type === '' || card.dataset.type === type);
                var sourceMatch = (source === '' || card.dataset.source === source);
                if (batchMatch && typeMatch && sourceMatch) {
                    card.classList.remove('hidden');
                    visible++;
                } else {
                    card.classList.add('hidden');
                }
            });
            
            document.getElementById('visibleCount').textContent = visible;
        }
        
        function downloadCSV() {
            var batch = document.getElementById('batchFilter').value;
            var type = document.getElementById('typeFilter').value;
            var source = document.getElementById('sourceFilter').value;
            var cards = document.querySelectorAll('.token-card');
            var csv = 'Token,Type,Name,Batch,Amount,Status,Source\n';
            
            cards.forEach(function(card) {
                var batchMatch = (batch === '' || card.dataset.batch === batch);
                var typeMatch = (type === '' || card.dataset.type === type);
                var sourceMatch = (source === '' || card.dataset.source === source);
                if (batchMatch && typeMatch && sourceMatch) {
                    var token = card.dataset.token || '';
                    var ctype = card.dataset.type === 'guest' ? 'Guest of ' + (card.dataset.name || '') : 'Member';
                    var name = (card.dataset.name || '').replace(/,/g, ' ');
                    var b = card.dataset.batch || '';
                    var amount = card.dataset.amount || '0';
                    var status = card.dataset.status || '';
                    var src = card.dataset.source === 'manual' ? 'Manual' : 'Gateway';
                    csv += token + ',' + ctype.replace(/,/g, ' ') + ',' + name + ',' + b + ',' + amount + ',' + status + ',' + src + '\n';
                }
            });
            
            var suffix = '';
            if (batch) suffix += '-batch-' + batch;
            if (type) suffix += '-' + type + 's';
            if (source) suffix += '-' + source;
            var blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            var link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'tokens' + suffix + '.csv';
            link.click();
        }
    </script>
</body>
</html>
