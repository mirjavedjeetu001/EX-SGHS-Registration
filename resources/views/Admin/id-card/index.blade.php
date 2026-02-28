@extends('Admin.master')
@section('title')ID Card Generator@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">ID Card Generator</h1>
    <p class="page-subtitle">Generate and manage member ID cards by batch.</p>
</div>

@if ($errors->any())
<div class="alert-error mb-4">{{ $errors->first() }}</div>
@endif

<div class="max-w-xl mx-auto mt-4">
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-gray-800">Generate by Batch</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('idcard.generate') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="flex gap-3 items-end">
                    <div class="flex-1">
                        <label class="form-label" for="batch">Select Batch <span class="text-red-500">*</span></label>
                        <select class="form-select @error('batch') border-red-500 @enderror" name="batch" id="batch">
                            <option value="">Select Batch</option>
                            @foreach ($batchs as $item)
                                <option value="{{ $item->Batch }}">{{ $item->Batch }}</option>
                            @endforeach
                        </select>
                        @error('batch')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <button class="btn-primary" type="submit">Generate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card mt-6">
    <div class="card-header">
        <h2 class="text-lg font-semibold text-gray-800">Generated ID Card List</h2>
    </div>
    <div class="card-body overflow-x-auto p-0">
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Batch</th>
                    <th>Folder</th>
                    <th>Download</th>
                    <th>Created At</th>
                    <th>Created By</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cards as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge-blue">{{ $item->batch }}</span></td>
                    <td class="text-xs text-gray-500">{{ $item->folder }}</td>
                    <td>
                        <a href="{{ route('idcard.download', [$item->id]) }}" class="btn-primary btn-sm">
                            &#11015; Download
                        </a>
                    </td>
                    <td class="text-sm text-gray-500">{{ date('M d, Y h:ia', strtotime($item->created_at)) }}</td>
                    <td>{{ $item->user_id ? $item->user->name : '—' }}</td>
                    <td>
                        <a href="{{ route('idcard.delete', [$item->id]) }}" class="btn-danger btn-sm"
                            onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-gray-500">No ID cards generated yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
        {{ $cards->links() }}
    </div>
</div>
@endsection
