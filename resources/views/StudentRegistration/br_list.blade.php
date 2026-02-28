@extends('Home.app')
@section('title') BR List @endsection
@section('content')
@push('header')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 pb-10">
    <div class="mb-6">
        <h1 class="page-title">Batch Representatives</h1>
        <p class="page-subtitle">EX-SGHS Batch Representative (BR) List</p>
    </div>

    <div class="card">
        <div class="card-body overflow-x-auto">
            <table id="dataTable" class="table-auto w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Batch</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Shift</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Phone</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Profession</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Photo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php $sl=1; @endphp
                    @foreach($all_br as $br_list)
                    @if($br_list->br_status == 1)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $sl++ }}</td>
                        <td class="px-4 py-3"><span class="badge-blue">{{ $br_list->Batch }}</span></td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $br_list->shift }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $br_list->FullName }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $br_list->PhoneNumber }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $br_list->Profession }}</td>
                        <td class="px-4 py-3"><img src="{{ asset('Uploads/'.$br_list->FilePath) }}" class="w-14 h-14 rounded-full object-cover border-2 border-indigo-100" alt=""></td>
                    </tr>
                    @endif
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
