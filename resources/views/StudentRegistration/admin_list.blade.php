@extends('Home.app')
@section('title') Admin List @endsection
@section('content')
@push('header')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-indigo-50">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Admin & Moderators
            </h2>
        </div>
        <div class="p-6 overflow-x-auto">
            <table id="adminTable" class="w-full text-sm stripe hover">
                <thead>
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Photo</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Batch</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mobile</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Profession</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($all_admin as $key => $admin)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 py-3 text-gray-500">{{ $key + 1 }}</td>
                        <td class="px-3 py-3"><img loading="lazy" src="{{ asset('Uploads/'.$admin->FilePath) }}" class="w-14 h-14 rounded-full object-cover border-2 border-indigo-100" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'"></td>
                        <td class="px-3 py-3 font-medium text-gray-900">{{ $admin->FullName }}</td>
                        <td class="px-3 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 text-xs font-semibold">{{ $admin->Batch }}</span></td>
                        <td class="px-3 py-3 text-gray-600">{{ $admin->PhoneNumber }}</td>
                        <td class="px-3 py-3 text-gray-600">{{ $admin->Profession }}</td>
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
<script>$(document).ready(function(){ $('#adminTable').DataTable({ pageLength: 25, order: [[3, 'asc']], responsive: true }); });</script>
@endpush
@endsection
