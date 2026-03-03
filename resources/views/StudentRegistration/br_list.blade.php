@extends('Home.app')
@section('title') BR List @endsection
@section('content')
@push('header')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-yellow-50">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Batch Representatives
            </h2>
        </div>
        <div class="p-6 overflow-x-auto">
            <table id="brListTable" class="w-full text-sm stripe hover">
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
                    @foreach($all_br as $key => $br)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 py-3 text-gray-500">{{ $key + 1 }}</td>
                        <td class="px-3 py-3"><img loading="lazy" src="{{ asset('Uploads/'.$br->FilePath) }}" class="w-14 h-14 rounded-full object-cover border-2 border-indigo-100" alt="" onerror="this.src='{{ asset('idcard/no-image.png') }}'"></td>
                        <td class="px-3 py-3 font-medium text-gray-900">{{ $br->FullName }}</td>
                        <td class="px-3 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 text-xs font-semibold">{{ $br->Batch }}</span></td>
                        <td class="px-3 py-3 text-gray-600">{{ $br->PhoneNumber }}</td>
                        <td class="px-3 py-3 text-gray-600">{{ $br->Profession }}</td>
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
<script>$(document).ready(function(){ $('#brListTable').DataTable({ pageLength: 25, order: [[3, 'asc']], responsive: true }); });</script>
@endpush
@endsection
