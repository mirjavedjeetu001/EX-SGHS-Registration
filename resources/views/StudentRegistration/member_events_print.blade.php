<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $eventTitle ?? 'Event' }} — Registration Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 11px; color: #222; padding: 10px; }
        .header { text-align: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 2px solid #10b981; }
        .header h1 { font-size: 18px; color: #064e3b; margin-bottom: 2px; }
        .header h2 { font-size: 13px; color: #047857; font-weight: 600; }
        .header p { font-size: 10px; color: #666; margin-top: 3px; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 10px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f0fdf4; color: #064e3b; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; padding: 5px 6px; border: 1px solid #d1d5db; text-align: left; white-space: nowrap; }
        td { padding: 4px 6px; border: 1px solid #e5e7eb; font-size: 10px; }
        tr:nth-child(even) { background: #f9fafb; }
        .total { margin-top: 8px; text-align: right; font-size: 11px; font-weight: 700; color: #047857; }
        @media print {
            body { padding: 0; }
            @page { margin: 10mm 8mm; size: landscape; }
        }
    </style>
</head>
<body onload="window.print();">
    <div class="header">
        <h1>EX-SGHS Event Registration Report</h1>
        <h2>{{ $eventTitle ?? 'All Events' }}</h2>
        @if(request('batch'))
            <p>Batch: {{ request('batch') }}</p>
        @endif
    </div>

    <div class="meta">
        <span>Generated: {{ date('M d, Y h:i A') }}</span>
        <span>Total: {{ count($registrations) }} registration(s)</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Batch</th>
                <th>ID</th>
                @if(!$event_id)
                    <th>Event</th>
                @else
                    <th>Token</th>
                @endif
                <th>Phone</th>
                @if($event_id)
                    <th>Guest</th>
                    <th>Donation</th>
                    <th>Amount</th>
                    <th>Payment</th>
                @endif
                @foreach($eventFields as $field)
                    <th>{{ $field->label }}</th>
                @endforeach
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="font-weight:600;">{{ $r->FullName }}</td>
                    <td>{{ $r->Batch }}</td>
                    <td>{{ $r->UserId }}</td>
                    @if(!$event_id)
                        <td>{{ $r->title }}</td>
                    @else
                        <td style="font-family:monospace;font-weight:bold;color:#059669;">{{ $r->token ?? '—' }}</td>
                    @endif
                    <td>{{ $r->PhoneNumber }}</td>
                    @if($event_id)
                        <td>{{ $r->guest_count ?? 0 }}</td>
                        <td>{{ $r->donation_amount > 0 ? '৳' . number_format($r->donation_amount) : '—' }}</td>
                        <td>৳{{ number_format($r->total_amount ?? 0) }}</td>
                        <td>{{ ucfirst($r->payment_status ?? 'pending') }}</td>
                    @endif
                    @foreach($eventFields as $field)
                        @php
                            $val = isset($r->field_values[$field->id]) ? $r->field_values[$field->id] : '';
                        @endphp
                        <td>
                            @if($field->type === 'checkbox')
                                @if($val === '1' || $val === 1) Yes @elseif($val === '0' || $val === 0) No @else — @endif
                            @else
                                {{ $val ?: '—' }}
                            @endif
                        </td>
                    @endforeach
                    <td>{{ \Carbon\Carbon::parse($r->created_at)->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="99" style="text-align:center; padding:20px; color:#999;">No registrations found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">Total: {{ count($registrations) }} Registration(s)</div>
</body>
</html>
