@extends('Home.app')
@section('title') BR Dashboard @endsection
@section('content')
@push('header')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 pb-10">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="page-title">BR Dashboard</h1>
            <p class="page-subtitle">Manage your batch — Batch <span class="font-semibold text-indigo-700">{{ $loginginfo->Batch }}</span></p>
        </div>
        <button onclick="window.print()" class="btn-secondary btn-sm">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print
        </button>
    </div>

    <div class="card" id="printableArea">
        <div class="card-body overflow-x-auto">
            <table id="dataTable" class="table-auto w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">#</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Batch</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Shift</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Phone</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Profession</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">B/G</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">DOB</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Address</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Photo</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php $sl=1; @endphp
                    @foreach($all_students_for_br as $registration_info)
                    @if($registration_info->status == 1 && $registration_info->Batch == $loginginfo->Batch)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 py-2 text-sm text-gray-600">{{ $sl++ }}</td>
                        <td class="px-3 py-2"><span class="badge-blue">{{ $registration_info->Batch }}</span></td>
                        <td class="px-3 py-2 text-sm text-gray-600">{{ $registration_info->shift }}</td>
                        <td class="px-3 py-2 text-sm font-medium text-gray-900">{{ $registration_info->FullName }}</td>
                        <td class="px-3 py-2 text-sm text-gray-600">{{ $registration_info->PhoneNumber }}</td>
                        <td class="px-3 py-2 text-sm text-gray-600">{{ $registration_info->Email }}</td>
                        <td class="px-3 py-2 text-sm text-gray-600">{{ $registration_info->Profession }}</td>
                        <td class="px-3 py-2"><span class="badge-red">{{ $registration_info->BloodGroup }}</span></td>
                        <td class="px-3 py-2 text-sm text-gray-600">{{ $registration_info->DoB }}</td>
                        <td class="px-3 py-2 text-sm text-gray-600">{{ $registration_info->PresentAddress }}</td>
                        <td class="px-3 py-2"><img src="{{ asset('Uploads/'.$registration_info->FilePath) }}" class="w-12 h-12 rounded-full object-cover border-2 border-gray-100" alt=""></td>
                        <td class="px-3 py-2">
                            <a href="{{ url('/student-info/edit') }}/{{ $registration_info->id }}" class="btn-primary btn-sm">Edit</a>
                        </td>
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
