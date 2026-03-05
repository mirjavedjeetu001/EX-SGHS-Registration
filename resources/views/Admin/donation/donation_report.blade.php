@extends('Admin.master')
@section('title')Donation & Sponsorship Report@endsection

@section('content')
<div class="page-header flex justify-between items-center flex-wrap gap-4">
    <h1 class="page-title">Donation & Sponsorship Report</h1>
    <a href="{{ route('admin_add_donation') }}" class="btn btn-primary">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        Add Donation
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="stat-card">
        <p class="text-sm text-gray-500 uppercase tracking-wide">Regular Donations</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">৳{{ number_format($total_donation) }}</p>
    </div>
    <div class="stat-card">
        <p class="text-sm text-gray-500 uppercase tracking-wide">Event Donations</p>
        <p class="text-3xl font-bold text-emerald-600 mt-1">৳{{ number_format($total_event_donation ?? 0) }}</p>
    </div>
</div>

@if ($errors->any())
<div class="alert-error mb-4">
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif
@if(session('success'))<div class="alert-success mb-4">{{ session('success') }}</div>@endif
@if(session('fail'))<div class="alert-error mb-4">{{ session('fail') }}</div>@endif

{{-- Event Donations Section --}}
@if(isset($event_donations) && $event_donations->total() > 0)
<div class="card mb-6" id="eventDonationsCard">
    <div class="card-header flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            Event Donations ({{ $event_donations->total() }})
        </h2>
        <button onclick="printEventDonations()" class="btn btn-sm bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print
        </button>
    </div>
    <div class="card-body overflow-x-auto p-0">
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Event</th>
                    <th>Name</th>
                    <th>Batch</th>
                    <th>Phone</th>
                    <th>Donation Amount</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @php $sl = $event_donations->firstItem(); @endphp
                @foreach($event_donations as $donation)
                <tr>
                    <td>{{ $sl++ }}</td>
                    <td class="font-medium text-indigo-600">{{ $donation->event_title }}</td>
                    <td class="font-medium text-gray-800">{{ $donation->FullName }}</td>
                    <td><span class="badge-indigo">{{ $donation->Batch }}</span></td>
                    <td>{{ $donation->PhoneNumber }}</td>
                    <td class="font-semibold text-emerald-700">৳{{ number_format($donation->donation_amount) }}</td>
                    <td class="text-gray-500 text-sm">{{ date('M d, Y h:ia', strtotime($donation->created_at)) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">
            {{ $event_donations->appends(request()->except('event_donation_page'))->links() }}
        </div>
    </div>
</div>
@endif

<div class="card" id="regularDonationsCard">
    <div class="card-header flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">Regular Donations ({{ $all_donation->total() }})</h2>
        <button onclick="printRegularDonations()" class="btn btn-sm bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print
        </button>
    </div>
    <div class="card-body overflow-x-auto p-0">
        <table id="dataTable" class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Batch</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Purpose</th>
                    <th>Amount</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @php $sl = $all_donation->firstItem(); @endphp
                @foreach($all_donation as $donations)
                <tr>
                    <td>{{ $sl++ }}</td>
                    <td>{{ $donations->batch }}</td>
                    <td class="font-medium text-gray-800">{{ $donations->name }}</td>
                    <td>{{ $donations->phone }}</td>
                    <td>{{ $donations->email }}</td>
                    <td><span class="badge-purple">{{ $donations->category }}</span></td>
                    <td>{{ $donations->purpose }}</td>
                    <td class="font-semibold text-green-700">৳{{ number_format($donations->donation_amount) }}</td>
                    <td>{{ $donations->remarks }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4 p-4">
            {{ $all_donation->appends(request()->except('page'))->links() }}
        </div>
    </div>
</div>

@push('footer')
<script>
function printEventDonations() {
    const printContent = document.getElementById('eventDonationsCard');
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Event Donations Report - EX-SGHS</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                h2 { color: #2563eb; margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                th { background: #f3f4f6; font-weight: 600; }
                .header { text-align: center; margin-bottom: 30px; }
                .header h1 { margin: 0; color: #1f2937; }
                .header p { color: #6b7280; margin: 5px 0; }
                .total { margin-top: 20px; font-size: 18px; font-weight: bold; }
                @media print { .no-print { display: none; } }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>EX-SGHS</h1>
                <p>Event Donations Report</p>
                <p>Generated: ${new Date().toLocaleDateString()}</p>
            </div>
            ${printContent.querySelector('table').outerHTML}
            <p class="total">Total Event Donations: ৳{{ number_format($total_event_donation ?? 0) }}</p>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

function printRegularDonations() {
    const printContent = document.getElementById('regularDonationsCard');
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Donation & Sponsorship Report - EX-SGHS</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                h2 { color: #2563eb; margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 12px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background: #f3f4f6; font-weight: 600; }
                .header { text-align: center; margin-bottom: 30px; }
                .header h1 { margin: 0; color: #1f2937; }
                .header p { color: #6b7280; margin: 5px 0; }
                .total { margin-top: 20px; font-size: 18px; font-weight: bold; }
                @media print { .no-print { display: none; } }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>EX-SGHS</h1>
                <p>Donation & Sponsorship Report</p>
                <p>Generated: ${new Date().toLocaleDateString()}</p>
            </div>
            ${printContent.querySelector('table').outerHTML}
            <p class="total">Total Regular Donations: ৳{{ number_format($total_donation) }}</p>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}
</script>
@endpush
@endsection
