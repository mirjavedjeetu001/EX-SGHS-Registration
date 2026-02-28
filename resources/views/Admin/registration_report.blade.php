@extends('Admin.master')
@section('title')Registration Report@endsection

@section('content')
<div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="page-title">Registration Report</h1>
        <p class="text-sm text-gray-500 mt-1">{{ count($all_registration_info) }} registered members</p>
    </div>
    <form action="" class="flex gap-2">
        <input type="search" name="search" class="form-input !py-2 !text-sm w-56"
            placeholder="Search by Batch or Blood Group" value="{{ $search }}">
        <button class="btn-primary btn-sm">Search</button>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase font-semibold tracking-wide">Registration Amount</p>
                <p class="text-xl font-bold text-gray-900 mt-0.5">৳{{ number_format($totalAmount) }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase font-semibold tracking-wide">Extra Donation</p>
                <p class="text-xl font-bold text-gray-900 mt-0.5">৳{{ number_format($totalDonation) }}</p>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-xl shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-xs text-indigo-200 uppercase font-semibold tracking-wide">Grand Total</p>
                <p class="text-xl font-bold text-white mt-0.5">৳{{ number_format($total) }}</p>
            </div>
        </div>
    </div>
</div>

@if ($errors->any())
<div class="alert-error mb-4">
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if(session('success'))
<div class="alert-success mb-4">{{ session('success') }}</div>
@endif
@if(session('fail'))
<div class="alert-error mb-4">{{ session('fail') }}</div>
@endif

<div class="card">
    <div class="card-body overflow-x-auto p-0">
        <table id="dataTable" class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Batch</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Profession</th>
                    <th>B/G</th>
                    <th>Member ID</th>
                    <th>Donation</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($all_registration_info as $key => $registration_info)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ asset('Uploads/'.$registration_info->FilePath) }}"
                            class="w-10 h-10 rounded-full object-cover border border-gray-200" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                    </td>
                    <td><span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-xs font-semibold">{{ $registration_info->Batch }}</span></td>
                    <td class="font-medium text-gray-800">{{ $registration_info->FullName }}</td>
                    <td class="text-sm text-gray-600">{{ $registration_info->Email }}</td>
                    <td class="text-sm">{{ $registration_info->PhoneNumber }}</td>
                    <td class="text-sm text-gray-600">{{ $registration_info->Profession }}</td>
                    <td><span class="badge-red">{{ $registration_info->BloodGroup }}</span></td>
                    <td class="text-sm font-mono text-gray-600">{{ $registration_info->UserId }}</td>
                    <td class="text-sm">৳{{ $registration_info->AmountExt ?? 0 }}</td>
                    <td>
                        <a href="{{ url('/registered-student-edit') }}/{{ $registration_info->id }}"
                            class="btn-primary btn-sm">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
