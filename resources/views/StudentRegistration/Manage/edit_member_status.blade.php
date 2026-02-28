@extends('Home.app')
@section('title') Edit Member Status @endsection
@section('content')
@include('StudentRegistration._member_nav')

<div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('manage_member_view') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Manage
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-indigo-50">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Edit Member Status
            </h2>
        </div>
        <div class="p-6 sm:p-8">
            {{-- Member Info Card --}}
            <div class="bg-gradient-to-r from-gray-50 to-indigo-50/30 rounded-xl p-5 mb-6">
                <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                    <dt class="font-medium text-gray-500">Name:</dt>
                    <dd class="font-semibold text-gray-900">{{ $single_member_staus->FullName }}</dd>
                    <dt class="font-medium text-gray-500">Phone:</dt>
                    <dd class="text-gray-900">{{ $single_member_staus->PhoneNumber }}</dd>
                    <dt class="font-medium text-gray-500">Batch:</dt>
                    <dd><span class="inline-flex items-center px-2 py-0.5 rounded-md bg-indigo-100 text-indigo-700 text-xs font-semibold">{{ $single_member_staus->Batch }}</span></dd>
                    <dt class="font-medium text-gray-500">Current Status:</dt>
                    <dd>
                        @if($single_member_staus->br_status == 1)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-blue-100 text-blue-700 text-xs font-semibold">BR</span>
                        @elseif($single_member_staus->br_status == 2)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-purple-100 text-purple-700 text-xs font-semibold">Admin &amp; Moderator</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-green-100 text-green-700 text-xs font-semibold">Member</span>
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

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">New Status <span class="text-red-500">*</span></label>
                    <select name="br_status" class="form-select" required>
                        @if($single_member_staus->br_status == 1)
                            <option value="1" selected>BR (Current)</option>
                        @elseif($single_member_staus->br_status == 2)
                            <option value="2" selected>Admin &amp; Moderator (Current)</option>
                        @else
                            <option value="0" selected>Member (Current)</option>
                        @endif
                        <option value="0">Member</option>
                        <option value="1">BR (Batch Representative)</option>
                        <option value="2">Admin &amp; Moderator</option>
                    </select>
                </div>

                <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl text-sm font-semibold hover:from-indigo-700 hover:to-blue-700 shadow-sm transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Update Status
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
