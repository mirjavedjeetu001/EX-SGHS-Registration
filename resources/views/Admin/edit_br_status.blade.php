@extends('Admin.master')
@section('title')Edit BR Status@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit BR Status</h1>
    <p class="page-subtitle">Update the BR / Admin role for this member.</p>
</div>

<div class="max-w-lg mt-6">
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-gray-800">
                {{ $single_br_status->FullName }}
                <span class="text-sm text-gray-500 font-normal ml-2">— Batch {{ $single_br_status->Batch }}</span>
            </h2>
        </div>
        <div class="card-body">
            <form action="{{ route('br_status_update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $single_br_status->id }}">
                <input type="hidden" name="phone" value="{{ $single_br_status->PhoneNumber }}">
                <input type="hidden" name="name" value="{{ $single_br_status->FullName }}">
                <input type="hidden" name="batch" value="{{ $single_br_status->Batch }}">

                <div class="mb-6">
                    <label class="form-label" for="br_status">Select Role</label>
                    <select name="br_status" id="br_status" class="form-select">
                        @if($single_br_status->br_status == 1)
                            <option value="1" selected>BR</option>
                        @elseif($single_br_status->br_status == 2)
                            <option value="2" selected>Admin & Moderator</option>
                        @else
                            <option value="0" selected>Member</option>
                        @endif
                        <option value="1">BR</option>
                        <option value="2">Admin & Moderator</option>
                        <option value="0">Member</option>
                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">Save Changes</button>
                    <a href="{{ url('/student-detail-for-br') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
