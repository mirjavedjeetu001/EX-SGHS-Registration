@extends('Home.app')
@section('title') Donation Report @endsection
@section('content')
@push('header')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <ul class="list-disc pl-5 space-y-1 text-sm text-red-700">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif
    @if(session('success'))<div class="alert-success mb-6">{{ session('success') }}</div>@endif
    @if(session('fail'))<div class="alert-error mb-6">{{ session('fail') }}</div>@endif

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Donation Report</h1>
            <p class="text-sm text-gray-500 mt-1">Total Donation: <span class="text-lg font-bold text-green-600">৳{{ $total_donation }}</span></p>
        </div>
        <a href="{{ route('manage_member_view') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Dashboard
        </a>
    </div>

    {{-- Stats Summary --}}
    <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl p-6 mb-8 text-white">
        <div class="flex items-center gap-4">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-xl bg-white/20">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <div>
                <p class="text-green-100 text-sm font-medium">Total Donations Received</p>
                <p class="text-3xl font-bold">৳{{ $total_donation }}</p>
            </div>
        </div>
    </div>

    {{-- Donation Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-green-50 to-emerald-50">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                All Donations
            </h2>
        </div>
        <div class="p-6 overflow-x-auto">
            <table id="dataTable" class="w-full text-sm stripe hover">
                <thead>
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Batch</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Phone</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Email</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Category</th>
                        <th class="px-3 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Amount</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php $sl = $all_donation->firstItem(); @endphp
                    @foreach($all_donation as $donations)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 py-3 text-gray-500">{{ $sl++ }}</td>
                        <td class="px-3 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-xs font-semibold">{{ $donations->batch }}</span></td>
                        <td class="px-3 py-3 font-medium text-gray-900">{{ $donations->name }}</td>
                        <td class="px-3 py-3 text-gray-600">{{ $donations->phone }}</td>
                        <td class="px-3 py-3 text-gray-600">{{ $donations->email }}</td>
                        <td class="px-3 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded-md bg-green-50 text-green-700 text-xs font-semibold">{{ $donations->category }}</span></td>
                        <td class="px-3 py-3 text-right font-bold text-green-600">৳{{ $donations->donation_amount }}</td>
                        <td class="px-3 py-3 text-gray-600">{{ $donations->remarks }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4 px-4">
            {{ $all_donation->links() }}
        </div>
    </div>
</div>

@push('footer')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script>
$(document).ready(function(){
    $('#dataTable').DataTable({dom:'Bfrtip',buttons:['copy','csv','excel','pdf','print'],paging:false,searching:false,info:false});
});
</script>
@endpush
@endsection
