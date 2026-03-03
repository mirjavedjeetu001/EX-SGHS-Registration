@extends('Admin.master')
@section('title')Donation Report@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Donation Report</h1>
</div>

<div class="stat-card max-w-xs mb-6">
    <p class="text-sm text-gray-500 uppercase tracking-wide">Total Donation</p>
    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $total_donation }}</p>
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

<div class="card">
    <div class="card-header">
        <h2 class="text-lg font-semibold text-gray-800">All Donations</h2>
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
                    <td class="font-semibold text-green-700">{{ $donations->donation_amount }}</td>
                    <td>{{ $donations->remarks }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $all_donation->links() }}
        </div>
    </div>
</div>
@endsection
