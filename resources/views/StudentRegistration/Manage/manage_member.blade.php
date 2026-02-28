@extends('Home.app')
@section('title') Manage Members @endsection
@section('content')
@push('header')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 pb-10">
    @if ($errors->any())
    <div class="alert-error mb-4"><ul class="list-disc pl-5 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @if(session('success'))<div class="alert-success mb-4">{{ session('success') }}</div>@endif
    @if(session('fail'))<div class="alert-error mb-4">{{ session('fail') }}</div>@endif

    <div class="flex items-center justify-between mb-6">
        <h1 class="page-title">Admin Dashboard</h1>
        <a href="{{ route('amdin_donation_report') }}" class="btn-secondary btn-sm">Donation Report</a>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="stat-card">
            <div class="stat-icon bg-indigo-100 text-indigo-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $total_registration }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Total Members</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-blue-100 text-blue-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $total_br }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Total BRs</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-purple-100 text-purple-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $total_admin }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Total Admins</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-100 text-green-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-2xl font-bold text-gray-900">৳{{ $totalAmount }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Registration Fees</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-yellow-100 text-yellow-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <p class="text-2xl font-bold text-gray-900">৳{{ $totalDonation }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Total Donations</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-orange-100 text-orange-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <p class="text-2xl font-bold text-gray-900">৳{{ $total }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Grand Total</p>
        </div>
    </div>

    {{-- Search --}}
    <div class="card mb-4">
        <div class="card-header">
            <form action="" method="GET" class="flex gap-3 items-end">
                <div class="flex-1">
                    <label class="form-label">Search</label>
                    <input type="search" name="search" class="form-input" placeholder="Search by batch, name, phone or blood group..." value="{{ $search }}">
                </div>
                <button type="submit" class="btn-primary">Search</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body overflow-x-auto">
            <table id="dataTable" class="table-auto w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Batch</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Shift</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Phone</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">B/G</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php $sl=1; @endphp
                    @foreach($all_member as $members)
                    @if($members->status == 1)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $sl++ }}</td>
                        <td class="px-4 py-3"><span class="badge-blue">{{ $members->Batch }}</span></td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $members->shift }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $members->FullName }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $members->PhoneNumber }}</td>
                        <td class="px-4 py-3"><span class="badge-red">{{ $members->BloodGroup }}</span></td>
                        <td class="px-4 py-3">
                            @if($members->br_status == 1)
                                <span class="badge-blue">BR</span>
                            @elseif($members->br_status == 2)
                                <span class="badge-purple">Admin</span>
                            @else
                                <span class="badge-gray">Member</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 flex gap-2 flex-wrap">
                            @if($members->br_status == 1)
                                <a href="{{ url('/member/edit') }}/{{ $members->id }}" class="btn-warning btn-sm">Edit BR</a>
                            @elseif($members->br_status == 2)
                                <a href="{{ url('/member/edit') }}/{{ $members->id }}" class="btn-warning btn-sm">Edit Admin</a>
                            @else
                                <a href="{{ url('/member/edit') }}/{{ $members->id }}" class="btn-warning btn-sm">Make Admin/BR</a>
                            @endif
                            <a href="{{ url('/student-info/edit') }}/{{ $members->id }}" class="btn-primary btn-sm">Edit Info</a>
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('footer')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script>
$(document).ready(function(){
    $('#dataTable').DataTable({dom:'Bfrtip',buttons:['copy','csv','excel','pdf','print']});
});
</script>
@endpush
@endsection
