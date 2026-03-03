@extends('Admin.master')
@section('title')Donation Report@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Donation Report</h1>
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
<div class="card mb-6">
    <div class="card-header">
        <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            Event Donations ({{ $event_donations->total() }})
        </h2>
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

<div class="card">
    <div class="card-header">
        <h2 class="text-lg font-semibold text-gray-800">Regular Donations ({{ $all_donation->total() }})</h2>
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
                    <th>Category</th>
                    <th>Donation Amount</th>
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
@endsection
