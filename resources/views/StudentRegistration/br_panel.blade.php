@extends('Home.app')
@section('title') BR Dashboard @endsection
@section('content')
@push('header')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl p-5 text-white">
            <p class="text-indigo-200 text-xs font-medium uppercase tracking-wider">Batch Members</p>
            <p class="text-3xl font-bold mt-1">{{ count($all_students_for_br->where('Batch', $loginginfo->Batch)) }}</p>
        </div>
        <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-5 text-white">
            <p class="text-green-200 text-xs font-medium uppercase tracking-wider">Your Batch</p>
            <p class="text-3xl font-bold mt-1">{{ $loginginfo->Batch }}</p></p>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-5 text-white">
            <p class="text-amber-200 text-xs font-medium uppercase tracking-wider">Your Role</p>
            <p class="text-xl font-bold mt-1">Batch Representative</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-orange-50">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/></svg>
                Batch Members — {{ $loginginfo->Batch }}
            </h2>
        </div>
        <div class="p-6 overflow-x-auto">
            <table id="brTable" class="w-full text-sm stripe hover">
                <thead>
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Photo</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mobile</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Profession</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Blood</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($all_students_for_br->where('Batch', $loginginfo->Batch) as $key => $info)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 py-2 text-gray-500">{{ $key + 1 }}</td>
                        <td class="px-3 py-2"><img loading="lazy" src="{{ asset('Uploads/'.$info->FilePath) }}" class="w-12 h-12 rounded-full object-cover border-2 border-gray-100" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'"></td>
                        <td class="px-3 py-2 font-medium text-gray-900">{{ $info->FullName }}</td>
                        <td class="px-3 py-2 text-gray-600">{{ $info->PhoneNumber }}</td>
                        <td class="px-3 py-2 text-gray-600">{{ $info->Profession }}</td>
                        <td class="px-3 py-2"><span class="inline-flex items-center px-2 py-0.5 rounded-md bg-red-50 text-red-700 text-xs font-bold">{{ $info->BloodGroup }}</span></td>
                        <td class="px-3 py-2">
                            <a href="{{ route('student_info_edit_by_br', $info->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg text-xs font-medium hover:bg-indigo-100 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('footer')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>$(document).ready(function(){ $('#brTable').DataTable({ pageLength: 25, responsive: true }); });</script>
@endpush
@endsection
