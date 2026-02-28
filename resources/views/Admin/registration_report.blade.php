@extends('Admin.master')
@section('title')Registration Report@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Member List</h1>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="stat-card">
        <p class="text-sm text-gray-500 uppercase tracking-wide">Total Amount</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalAmount }}</p>
    </div>
    <div class="stat-card">
        <p class="text-sm text-gray-500 uppercase tracking-wide">Total Donation</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalDonation }}</p>
    </div>
    <div class="stat-card">
        <p class="text-sm text-gray-500 uppercase tracking-wide">Grand Total</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $total }}</p>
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
    <div class="card-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-lg font-semibold text-gray-800">Registered Members</h2>
        <form action="" class="flex gap-2">
            <input type="search" name="search" class="form-input !py-2 !text-sm w-56"
                placeholder="Search by Batch or Blood Group" value="{{ $search }}">
            <button class="btn-primary btn-sm">Search</button>
        </form>
    </div>
    <div class="card-body overflow-x-auto p-0">
        <table id="dataTable" class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Image URL</th>
                    <th>Batch</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Profession</th>
                    <th>Prof. Details</th>
                    <th>B/G</th>
                    <th>Present Address</th>
                    <th>Permanent Address</th>
                    <th>Size</th>
                    <th>Donation</th>
                    <th>Password</th>
                    <th>Member ID</th>
                    <th>Shift</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $sl = 1; @endphp
                @foreach($all_registration_info as $registration_info)
                @if($registration_info->status == 1)
                <tr>
                    <td>{{ $sl++ }}</td>
                    <td>
                        <img src="{{ asset('Uploads/'.$registration_info->FilePath) }}"
                            class="w-10 h-10 rounded-full object-cover" alt="">
                    </td>
                    <td class="text-xs text-gray-500 max-w-xs truncate">{{ asset('Uploads/'.$registration_info->FilePath) }}</td>
                    <td>{{ $registration_info->Batch }}</td>
                    <td class="font-medium text-gray-800">{{ $registration_info->FullName }}</td>
                    <td>{{ $registration_info->Email }}</td>
                    <td>{{ $registration_info->PhoneNumber }}</td>
                    <td>{{ $registration_info->Profession }}</td>
                    <td>{{ $registration_info->ProfessionDetails }}</td>
                    <td><span class="badge-red">{{ $registration_info->BloodGroup }}</span></td>
                    <td>{{ $registration_info->PresentAddress }}</td>
                    <td>{{ $registration_info->ParmanentAddress }}</td>
                    <td>{{ $registration_info->Size }}</td>
                    <td>{{ $registration_info->AmountExt }}</td>
                    <td>{{ $registration_info->password }}</td>
                    <td>{{ $registration_info->UserId }}</td>
                    <td>{{ $registration_info->shift }}</td>
                    <td>
                        <a href="{{ url('/registered-student-edit') }}/{{ $registration_info->id }}"
                            class="btn-primary btn-sm">Edit</a>
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
