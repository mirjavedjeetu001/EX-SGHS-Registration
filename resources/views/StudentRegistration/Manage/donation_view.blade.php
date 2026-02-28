@extends('Home.app')
@section('title') Donation Report @endsection
@section('content')
@push('header')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 pb-10">
    @if ($errors->any())
    <div class="alert-error mb-4"><ul class="list-disc pl-5 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @if(session('success'))<div class="alert-success mb-4">{{ session('success') }}</div>@endif
    @if(session('fail'))<div class="alert-error mb-4">{{ session('fail') }}</div>@endif

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="page-title">Donation Report</h1>
            <p class="page-subtitle">Total Donation: <span class="font-bold text-green-700">৳{{ $total_donation }}</span></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body overflow-x-auto">
            <table id="dataTable" class="table-auto w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Batch</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Phone</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Category</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php $sl=1; @endphp
                    @foreach($all_donation as $donations)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $sl++ }}</td>
                        <td class="px-4 py-3"><span class="badge-blue">{{ $donations->batch }}</span></td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $donations->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $donations->phone }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $donations->email }}</td>
                        <td class="px-4 py-3"><span class="badge-green">{{ $donations->category }}</span></td>
                        <td class="px-4 py-3 text-right font-semibold text-green-700">৳{{ $donations->donation_amount }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $donations->remarks }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('footer')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script>
$(document).ready(function(){
    $('#dataTable').DataTable({dom:'Bfrtip',buttons:['copy','csv','excel','pdf','print']});
});
</script>
@endpush
@endsection
