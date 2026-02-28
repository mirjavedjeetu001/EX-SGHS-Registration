@extends('Admin.master')
@section('title')Member List@endsection

@section('content')
<div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <h1 class="page-title">Member List</h1>
    <form action="" class="flex gap-2">
        <input type="search" name="search" class="form-input !py-2 !text-sm w-56"
            placeholder="Search By Status" value="{{ $search }}">
        <button class="btn-primary btn-sm">Search</button>
    </form>
</div>

<div class="card mt-4">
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
                @php $sl = 1; @endphp
                @foreach($all_students as $registration_info)
                @if($registration_info->status == 1)
                <tr>
                    <td>{{ $sl++ }}</td>
                    <td>{{ $registration_info->Batch }}</td>
                    <td class="font-medium text-gray-800">{{ $registration_info->FullName }}</td>
                    <td>{{ $registration_info->Email }}</td>
                    <td>{{ $registration_info->PhoneNumber }}</td>
                    <td>{{ $registration_info->shift }}</td>
                    <td>
                        @if($registration_info->br_status == 1)
                            <span class="badge-green">BR</span>
                        @elseif($registration_info->br_status == 2)
                            <span class="badge-yellow">Admin & Moderator</span>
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
                @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
