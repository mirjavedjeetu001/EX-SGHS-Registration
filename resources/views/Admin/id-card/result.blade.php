@extends('Admin.master')
@section('title')ID Card Search Results@endsection

@section('content')
<div class="page-header flex items-center justify-between">
    <h1 class="page-title">ID Card Search Results</h1>
    @if (isset($students) && $students->count() > 1)
    <a href="{{ route('idcard.search.bulk', [
        'from_date' => request()->get('from_date'),
        'to_date'   => request()->get('to_date'),
        'batch'     => request()->get('batch'),
        'keyword'   => request()->get('keyword'),
    ]) }}" class="btn-primary">
        &#128196; Bulk ID Card Generator
    </a>
    @endif
</div>

<div class="card mt-4">
    <div class="card-body overflow-x-auto p-0">
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Full Name</th>
                    <th>Batch</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Registered</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $key => $student)
                <tr>
                    <td>{{ $key + $students->firstItem() }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            @if ($student->FilePath)
                                <img loading="lazy" src="{{ asset('Uploads/' . $student->FilePath) }}"
                                    class="w-12 h-12 rounded-full object-cover" alt="">
                            @else
                                <img loading="lazy" src="{{ asset('idcard/no-image.png') }}"
                                    class="w-12 h-12 rounded-full object-cover" alt="">
                            @endif
                            <div>
                                <p class="text-xs text-gray-500">{{ $student->UserId }}</p>
                                <p class="text-xs text-gray-400">{{ $student->Profession }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="font-medium text-gray-800">{{ $student->FullName }}</td>
                    <td>{{ $student->Batch }}</td>
                    <td>{{ $student->PhoneNumber }}</td>
                    <td>{{ $student->Email }}</td>
                    <td class="text-sm text-gray-500">{{ $student->created_at->format('M d, Y') }}</td>
                    <td>
                        <a target="_blank" href="{{ route('idcard.search.single_generator', [$student->id]) }}"
                            title="Generate ID Card" class="btn-primary btn-sm">
                            &#128196; ID Card
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-8 text-gray-500">No records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
        <span class="text-sm text-gray-600"><strong>Total:</strong> {{ $students->total() }}</span>
        {{ $students->withQueryString()->onEachSide(1)->links() }}
    </div>
</div>
@endsection

@push('footer')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
$(document).ready(function() {
    $("#from_date, #to_date").datepicker({ dateFormat: 'yy-mm-dd', changeMonth: true, changeYear: true });
});
</script>
@endpush
