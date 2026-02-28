@extends('Admin.master')
@section('title')Users@endsection

@section('content')
<div class="page-header flex items-center justify-between">
    <h1 class="page-title">User Management</h1>
    <a href="{{ route('add_newUser_form') }}" class="btn-primary">+ Add New User</a>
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
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $sl = 1; @endphp
                @foreach($all_user_info as $users)
                <tr>
                    <td>{{ $sl++ }}</td>
                    <td class="font-medium text-gray-800">{{ $users->name }}</td>
                    <td>{{ $users->email }}</td>
                    <td>
                        @if($users->role_id == 1)
                            <span class="badge-blue">Admin</span>
                        @elseif($users->role_id == 2)
                            <span class="badge-yellow">Moderator</span>
                        @else
                            <span class="badge-green">BR</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-1">
                            <a href="{{ url('/user/edit') }}/{{ $users->id }}" class="btn-primary btn-sm">Edit</a>
                            <a href="{{ url('/user/delete') }}/{{ $users->id }}"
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
