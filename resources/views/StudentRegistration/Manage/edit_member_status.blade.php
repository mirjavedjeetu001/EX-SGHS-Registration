@extends('Home.app')
@section('title') Edit Member Status @endsection
@section('content')
@include('StudentRegistration._member_nav')

<div class="max-w-lg mx-auto px-4 py-8">
    <div class="mb-4">
        <a href="{{ route('manage_member_view') }}" class="btn-secondary btn-sm">&larr; Back to Manage</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h1 class="page-title">Edit Member Status</h1>
        </div>
        <div class="card-body">
            <div class="bg-gray-50 rounded-lg p-4 mb-5 text-sm">
                <dl class="grid grid-cols-2 gap-x-4 gap-y-2 text-gray-700">
                    <dt class="font-medium">Name:</dt><dd>{{ $single_member_staus->FullName }}</dd>
                    <dt class="font-medium">Phone:</dt><dd>{{ $single_member_staus->PhoneNumber }}</dd>
                    <dt class="font-medium">Batch:</dt><dd>{{ $single_member_staus->Batch }}</dd>
                    <dt class="font-medium">Current Status:</dt>
                    <dd>
                        @if($single_member_staus->br_status == 1)
                            <span class="badge-blue">BR</span>
                        @elseif($single_member_staus->br_status == 2)
                            <span class="badge-purple">Admin &amp; Moderator</span>
                        @else
                            <span class="badge-green">Member</span>
                        @endif
                    </dd>
                </dl>
            </div>

            <form action="{{ route('member_status_update') }}" method="POST">
                @csrf
                <input type="hidden" name="id"        value="{{ $single_member_staus->id }}">
                <input type="hidden" name="phone"     value="{{ $single_member_staus->PhoneNumber }}">
                <input type="hidden" name="name"      value="{{ $single_member_staus->FullName }}">
                <input type="hidden" name="batch"     value="{{ $single_member_staus->Batch }}">

                <div class="mb-5">
                    <label class="form-label">New Status <span class="text-red-500">*</span></label>
                    <select name="br_status" class="form-select" required>
                        @if($single_member_staus->br_status == 1)
                            <option value="1" selected class="bg-blue-50">BR (Current)</option>
                        @elseif($single_member_staus->br_status == 2)
                            <option value="2" selected class="bg-purple-50">Admin &amp; Moderator (Current)</option>
                        @else
                            <option value="0" selected class="bg-green-50">Member (Current)</option>
                        @endif
                        <option value="0">Member</option>
                        <option value="1">BR (Batch Representative)</option>
                        <option value="2">Admin &amp; Moderator</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary w-full py-3">Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
