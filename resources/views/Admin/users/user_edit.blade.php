@extends('Admin.master')
@section('title')Edit User@endsection

@section('content')
<div class="page-header flex items-center justify-between">
    <h1 class="page-title">Edit User</h1>
    <a href="{{ route('user_info') }}" class="btn-secondary">&#8592; Back to Users</a>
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

<div class="max-w-lg mt-6">
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-gray-800">Edit: {{ $single_user->name }}</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('user_update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $single_user->id }}">
                <div class="space-y-4">

                    <div>
                        <label class="form-label">Name <span class="text-red-500">*</span></label>
                        <input type="text" class="form-input" name="name" value="{{ $single_user->name }}" required>
                    </div>

                    <div>
                        <label class="form-label">Email <span class="text-red-500">*</span></label>
                        <input type="email" class="form-input" name="email" value="{{ $single_user->email }}" required>
                    </div>

                    <div>
                        <label class="form-label">User Type <span class="text-red-500">*</span></label>
                        <select name="role_id" class="form-select">
                            @if ($single_user->role_id == 1)
                                <option class="font-semibold" value="1" selected>Admin</option>
                            @elseif($single_user->role_id == 2)
                                <option class="font-semibold" value="2" selected>Moderator</option>
                            @else
                                <option class="font-semibold" value="3" selected>BR</option>
                            @endif
                            <option value="">Select role</option>
                            <option value="1">Admin</option>
                            <option value="2">Moderator</option>
                            <option value="3">BR</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Password</label>
                        <input type="password" class="form-input" name="password" value="{{ $single_user->password }}">
                        <p class="form-hint">Leave unchanged to keep current password.</p>
                    </div>

                </div>

                <div class="mt-6 flex gap-3">
                    <button type="submit" class="btn-primary">Save Changes</button>
                    <a href="{{ route('user_info') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
