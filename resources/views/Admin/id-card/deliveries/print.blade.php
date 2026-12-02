<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $delivery->title }} — ID Card Delivery</title>
    <style>
        body{font:14px Arial,sans-serif;color:#111827;margin:28px}.top{display:flex;justify-content:space-between;align-items:start}.muted{color:#64748b}.actions{margin:18px 0}button{padding:9px 16px;border:0;border-radius:6px;background:#4338ca;color:#fff;font-weight:700;cursor:pointer}table{width:100%;border-collapse:collapse;margin-top:18px}th,td{border:1px solid #cbd5e1;padding:9px;text-align:left}th{background:#f1f5f9;font-size:12px;text-transform:uppercase;letter-spacing:.04em}.check{width:28px;height:28px}.signature{height:48px}@media print{body{margin:8mm}.actions{display:none}tr{break-inside:avoid}thead{display:table-header-group}}
    </style>
</head>
<body>
    <div class="top"><div><h1>{{ $delivery->title }}</h1><p class="muted">Scheduled delivery: {{ $delivery->delivery_date->format('d F Y') }} · {{ $items->count() }} cards</p>@if($delivery->notes)<p>{{ $delivery->notes }}</p>@endif</div><div class="actions"><button onclick="window.print()">Print this sheet</button></div></div>
    <table><thead><tr><th>#</th><th>Member name</th><th>Member ID</th><th>Batch</th><th>Phone</th><th>Status</th><th>Received</th></tr></thead><tbody>
        @foreach($items as $item)<tr><td>{{ $loop->iteration }}</td><td>{{ $item->student?->FullName }}</td><td>{{ $item->student?->UserId }}</td><td>{{ $item->student?->Batch }}</td><td>{{ $item->student?->PhoneNumber }}</td><td>{{ ucwords(str_replace('_', ' ', $item->status)) }}</td><td class="signature"></td></tr>@endforeach
    </tbody></table>
</body>
</html>
