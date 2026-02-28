@extends('Home.app')
@section('title') Member List @endsection
@section('content')
@push('header')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-blue-50">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                All Registered Members
            </h2>
        </div>
        <div class="p-6 overflow-x-auto">
            <table id="memberTable" class="w-full text-sm stripe hover">
                <thead>
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Photo</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Batch</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mobile</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Profession</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Blood</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($all_member as $key => $member)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 py-3 text-gray-500">{{ $key + 1 }}</td>
                        <td class="px-3 py-3">
                            <img src="{{ asset('Uploads/'.$member->FilePath) }}" alt=""
                                 onerror="this.src='{{ asset('idcard/no-image.png') }}'"
                                 class="w-10 h-10 rounded-full object-cover border-2 border-gray-100">
                        </td>
                        <td class="px-3 py-3 font-medium text-gray-900">{{ $member->FullName }}</td>
                        <td class="px-3 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-xs font-semibold">{{ $member->Batch }}</span></td>
                        <td class="px-3 py-3 text-gray-600">{{ $member->PhoneNumber }}</td>
                        <td class="px-3 py-3 text-gray-600">{{ $member->Profession }}</td>
                        <td class="px-3 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded-md bg-red-50 text-red-700 text-xs font-bold">{{ $member->BloodGroup }}</span></td>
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
<script>$(document).ready(function(){ $('#memberTable').DataTable({ pageLength: 25, order: [[3, 'asc']], responsive: true }); });</script>
@endpush
@endsection
