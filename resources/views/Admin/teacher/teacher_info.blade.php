@extends('Admin.master')
@section('title')Teacher Information@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Teacher Information</h1>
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

<div class="card mt-4">
    <div class="card-body overflow-x-auto p-0">
        <table id="dataTable" class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Present Address</th>
                    <th>Permanent Address</th>
                    <th>Position</th>
                    <th>Teaching Years</th>
                    <th>Status</th>
                    <th>SGHS Status</th>
                    <th>Batch</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $sl = 1; @endphp
                @foreach($all_teachers as $registration_info)
                <tr>
                    <td>{{ $sl++ }}</td>
                    <td>
                        <img loading="lazy" src="{{ asset('Uploads/teachers/'.$registration_info->picture) }}"
                            class="w-14 h-14 rounded-full object-cover" alt="">
                    </td>
                    <td class="font-medium text-gray-800">{{ $registration_info->Name }}</td>
                    <td>{{ $registration_info->phone }}</td>
                    <td>{{ $registration_info->email }}</td>
                    <td>{{ $registration_info->gender }}</td>
                    <td>{{ $registration_info->present_address }}</td>
                    <td>{{ $registration_info->permanent_address }}</td>
                    <td><span class="badge-blue">{{ $registration_info->position }}</span></td>
                    <td>{{ $registration_info->teaching_years }}</td>
                    <td>{{ $registration_info->status }}</td>
                    <td>{{ $registration_info->sghs_status }}</td>
                    <td>{{ $registration_info->batch }}</td>
                    <td>
                        <div class="flex gap-1">
                            <a href="#" class="btn-primary btn-sm">Edit</a>
                            <a href="{{ url('/teacher/delete') }}/{{ $registration_info->Id }}"
                                class="btn-danger btn-sm"
                                onclick="return confirm('Are you sure?')">Delete</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
