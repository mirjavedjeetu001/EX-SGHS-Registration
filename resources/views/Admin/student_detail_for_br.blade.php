@extends('Admin.master')
@section('title')BR Selection@endsection

@section('content')
<div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="page-title">BR Selection</h1>
        <p class="text-sm text-gray-500 mt-1">Manage Batch Representatives & Admins</p>
    </div>
    <form action="" class="flex gap-2">
        <select name="search" class="form-input !py-2 !text-sm w-44">
            <option value="">All Status</option>
            <option value="0" {{ $search == '0' ? 'selected' : '' }}>Members</option>
            <option value="1" {{ $search == '1' ? 'selected' : '' }}>BR Only</option>
            <option value="2" {{ $search == '2' ? 'selected' : '' }}>Admin/Mod</option>
        </select>
        <button class="btn-primary btn-sm">Filter</button>
    </form>
</div>

{{-- Quick Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    @php
        $brCount = \App\Models\students::where('status', 1)->where('br_status', 1)->count();
        $adminCount = \App\Models\students::where('status', 1)->where('br_status', 2)->count();
        $memberCount = \App\Models\students::where('status', 1)->where('br_status', 0)->count();
    @endphp
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase font-semibold tracking-wide">Batch Representatives</p>
                <p class="text-xl font-bold text-gray-900 mt-0.5">{{ $brCount }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase font-semibold tracking-wide">Admins & Moderators</p>
                <p class="text-xl font-bold text-gray-900 mt-0.5">{{ $adminCount }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase font-semibold tracking-wide">Regular Members</p>
                <p class="text-xl font-bold text-gray-900 mt-0.5">{{ $memberCount }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body overflow-x-auto p-0">
        <table id="dataTable" class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Batch</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Shift</th>
                    <th>BR Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($all_students as $key => $registration_info)
                <tr>
                    <td>{{ $all_students->firstItem() + $key }}</td>
                    <td><span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-xs font-semibold">{{ $registration_info->Batch }}</span></td>
                    <td class="font-medium text-gray-800">{{ $registration_info->FullName }}</td>
                    <td class="text-sm text-gray-600">{{ $registration_info->Email }}</td>
                    <td class="text-sm">{{ $registration_info->PhoneNumber }}</td>
                    <td class="text-sm">{{ $registration_info->shift }}</td>
                    <td>
                        @if($registration_info->br_status == 1)
                            <span class="badge-green">BR</span>
                        @elseif($registration_info->br_status == 2)
                            <span class="badge-yellow">Admin</span>
                        @else
                            <span class="badge-gray">Member</span>
                        @endif
                    </td>
                    <td>
                        @if($registration_info->br_status == 1)
                            <a href="{{ url('/edit-br-status') }}/{{ $registration_info->id }}"
                                class="btn-primary btn-sm">Edit BR</a>
                        @elseif($registration_info->br_status == 2)
                            <a href="{{ url('/edit-br-status') }}/{{ $registration_info->id }}"
                                class="btn-warning btn-sm">Edit Admin</a>
                        @else
                            <a href="{{ url('/edit-br-status') }}/{{ $registration_info->id }}"
                                class="btn-secondary btn-sm">Make BR</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $all_students->links() }}
</div>
@endsection
