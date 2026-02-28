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
        .report-title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 16px; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        thead tr { background-color: #1e3a5f; color: #fff; }
        thead th { border: 1px solid #1e3a5f; padding: 6px 8px; text-align: center; font-weight: 600; font-size: 11px; }
        tbody tr:nth-child(even) { background-color: #f0f4ff; }
        tbody td { border: 1px solid #ccc; padding: 5px 8px; text-align: center; vertical-align: middle; }
        .footer { margin-top: 24px; font-size: 10px; color: #888; text-align: right; }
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

    <table>
        <thead>
            <tr>
                <th width="4%">#</th>
                <th width="20%">Name</th>
                <th width="8%">Batch</th>
                <th width="8%">Size</th>
                <th width="12%">Children Reg. Qty</th>
                <th width="10%">Member ID</th>
                <th width="18%">Event Name</th>
                <th width="10%">Phone</th>
                <th width="10%">Reg. Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($events as $key => $event)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="text-align:left">{{ $event->FullName }}</td>
                <td>{{ $event->Batch }}</td>
                <td>{{ $event->size }}</td>
                <td>{{ $event->remark }}</td>
                <td>{{ $event->UserId }}</td>
                <td style="text-align:left">{{ $event->title }}</td>
                <td>{{ $event->PhoneNumber }}</td>
                <td>{{ date('M d, Y', strtotime($event->created_at)) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center; padding: 12px; color:#888;">No data found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Printed on {{ date('M d, Y h:ia') }} &nbsp;|&nbsp; EX-SGHS Registration System
    </div>

</body>
</html>
