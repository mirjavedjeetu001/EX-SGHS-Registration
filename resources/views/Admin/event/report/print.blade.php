<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Event Report — EX-SGHS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Times New Roman', serif; font-size: 12px; color: #111; background: #fff; }
        .header { width: 100%; border-bottom: 2px solid #1e3a5f; margin-bottom: 20px; padding-bottom: 12px; text-align: center; }
        .header h1 { font-size: 20px; font-weight: bold; color: #1e3a5f; letter-spacing: 1px; }
        .header h2 { font-size: 14px; font-weight: normal; margin-top: 4px; color: #333; }
        .header p { font-size: 11px; color: #555; margin-top: 2px; }
        .report-title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 6px; text-decoration: underline; }
        .report-subtitle { text-align: center; font-size: 12px; color: #555; margin-bottom: 16px; }
        .report-meta { text-align: center; font-size: 11px; color: #666; margin-bottom: 12px; }
        .report-meta span { margin: 0 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        thead tr { background-color: #1e3a5f; color: #fff; }
        thead th { border: 1px solid #1e3a5f; padding: 6px 8px; text-align: center; font-weight: 600; font-size: 11px; }
        tbody tr:nth-child(even) { background-color: #f0f4ff; }
        tbody td { border: 1px solid #ccc; padding: 5px 8px; text-align: center; vertical-align: middle; }
        .footer { margin-top: 24px; font-size: 10px; color: #888; text-align: right; }
        .total-row { font-weight: bold; background-color: #e8ecf5 !important; }
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h1>EX-SGHS</h1>
        <p><strong>Mobile:</strong> 01811480222 &nbsp;|&nbsp; <strong>Email:</strong> info@ex-students-sghs.org</p>
    </div>

    <div class="report-title">Event Participation Report</div>
    @if($eventTitle)
        <div class="report-subtitle">{{ $eventTitle }}</div>
    @endif
    <div class="report-meta">
        <span><strong>Total:</strong> {{ $registrations->count() }} registrations</span>
        @if($eventFields->isNotEmpty())
            <span>|</span>
            <span><strong>Custom Fields:</strong> {{ $eventFields->count() }}</span>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">#</th>
                <th width="14%">Name</th>
                <th width="6%">Batch</th>
                <th width="8%">Member ID</th>
                @if(!$event_id)
                    <th width="12%">Event Name</th>
                @endif
                <th width="9%">Phone</th>
                @if($event && $event->category == 1)
                    <th width="7%">Token</th>
                @endif
                @if($event && $event->guest_enabled)
                    <th width="5%">{{ $event->guest_label ?? 'Guests' }}</th>
                @endif
                <th width="5%">Teachers</th>
                @foreach($eventFields as $field)
                    <th>{{ $field->label }}</th>
                @endforeach
                @if($event && $event->donation_enabled)
                    <th width="7%">{{ $event->donation_title ?? 'Donation' }}</th>
                @endif
                <th width="7%">Amount</th>
                <th width="6%">Source</th>
                <th width="9%">Reg. Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($registrations as $key => $reg)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="text-align:left">{{ $reg->FullName }}</td>
                <td>{{ $reg->Batch }}</td>
                <td>{{ $reg->UserId }}</td>
                @if(!$event_id)
                    <td style="text-align:left">{{ $reg->title }}</td>
                @endif
                <td>{{ $reg->PhoneNumber }}</td>
                @if($event && $event->category == 1)
                    <td style="font-family:monospace;font-weight:bold;">{{ $reg->token ?? '—' }}</td>
                @endif
                @if($event && $event->guest_enabled)
                    <td>{{ $reg->guest_count > 0 ? '+' . $reg->guest_count : '0' }}</td>
                @endif
                <td>{{ ($reg->teacher_count ?? 0) > 0 ? '+' . $reg->teacher_count : '0' }}</td>
                @foreach($eventFields as $field)
                    <td>
                        @php
                            $val = isset($reg->field_values) ? ($reg->field_values[$field->id]->value ?? '—') : '—';
                        @endphp
                        @if($field->type === 'checkbox')
                            {{ $val === '1' ? 'Yes' : ($val === '0' ? 'No' : '—') }}
                        @else
                            {{ $val }}
                        @endif
                    </td>
                @endforeach
                @if($event && $event->donation_enabled)
                    <td>{{ $reg->donation_amount > 0 ? '৳' . number_format($reg->donation_amount) : '—' }}</td>
                @endif
                <td>
                    @if(($reg->payment_status ?? '') === 'free')
                        Free
                    @else
                        ৳{{ number_format($reg->total_amount ?? 0) }}
                    @endif
                </td>
                <td style="font-size:10px;font-weight:600;color:{{ ($reg->remark ?? '') === 'manual' ? '#92400e' : '#1e40af' }}">
                    {{ ($reg->remark ?? '') === 'manual' ? 'Manual' : 'Gateway' }}
                </td>
                <td>{{ date('M d, Y', strtotime($reg->created_at)) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ 7 + ($event_id ? 0 : 1) + ($event && $event->category == 1 ? 1 : 0) + ($event && $event->guest_enabled ? 1 : 0) + ($event && $event->donation_enabled ? 1 : 0) + $eventFields->count() }}" style="text-align:center; padding: 12px; color:#888;">No data found.</td>
            </tr>
            @endforelse
            @if($registrations->count() > 0)
            <tr class="total-row">
                <td colspan="{{ 5 + ($event_id ? 0 : 1) + ($event && $event->category == 1 ? 1 : 0) + $eventFields->count() }}" style="text-align:right;"><strong>Totals:</strong></td>
                @if($event && $event->guest_enabled)
                    <td><strong>{{ $registrations->sum('guest_count') }}</strong></td>
                @endif
                <td><strong>{{ $registrations->sum('teacher_count') }}</strong></td>
                @if($event && $event->donation_enabled)
                    <td><strong>৳{{ number_format($registrations->sum('donation_amount')) }}</strong></td>
                @endif
                <td><strong>৳{{ number_format($registrations->sum('total_amount')) }}</strong></td>
                <td></td>
                <td></td>
            </tr>
            @endif
        </tbody>
    </table>

    {{-- Summary Box --}}
    @if($registrations->count() > 0)
    @php
        $totalMembers = $registrations->count();
        $totalGuests = $registrations->sum('guest_count');
        $totalTeachers = $registrations->sum('teacher_count');
        $grandTotal = $totalMembers + $totalGuests + $totalTeachers;
    @endphp
    <div style="margin-top: 20px; padding: 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
        <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #334155;">📊 Attendance Summary</h4>
        <div style="display: flex; gap: 30px; flex-wrap: wrap;">
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #4f46e5;">{{ $totalMembers }}</div>
                <div style="font-size: 11px; color: #64748b;">Members</div>
            </div>
            @if($totalGuests > 0 || ($event && $event->guest_enabled))
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #0d9488;">{{ $totalGuests }}</div>
                <div style="font-size: 11px; color: #64748b;">Guests</div>
            </div>
            @endif
            @if($totalTeachers > 0)
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #7c3aed;">{{ $totalTeachers }}</div>
                <div style="font-size: 11px; color: #64748b;">Teachers</div>
            </div>
            @endif
            <div style="text-align: center; padding-left: 20px; border-left: 2px solid #e2e8f0;">
                <div style="font-size: 24px; font-weight: bold; color: #059669;">{{ $grandTotal }}</div>
                <div style="font-size: 11px; color: #64748b;">Grand Total</div>
            </div>
        </div>
    </div>
    @endif

    <div class="footer">
        Printed on {{ date('M d, Y h:ia') }} &nbsp;|&nbsp; EX-SGHS Registration System &nbsp;|&nbsp; Total: {{ $registrations->count() }}
    </div>

</body>
</html>
