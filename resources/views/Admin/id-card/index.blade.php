@extends('Admin.master')

@section('title')
    Id Card Generator
@endsection

@section('content')
    <h5 class="card-title mb-0">
        <div class="col-lg-10 margin-tb">
            <div class="pull-left">
                <h2>ID Card Information</h2>
            </div>
        </div>
    </h5>
    <div class="row">
        <div class="col-md-6 mx-auto">
            @if ($errors->any())
                <div class="alert alert-success" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif
            <div class="card">
                <h5 class="card-header">Search</h5>
                <form class="form-horizontal" action="{{ route('idcard.generate') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="batch" class="form-label">Batch</label>
                            <div class="input-group">
                                <select class="form-select @error('batch') is-invalid @enderror" name="batch" id="batch">
                                    <option value="" selected>Select Batch</option>
                                    @foreach ($batchs as $item)
                                        <option value="{{ $item->Batch }}">{{ $item->Batch }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-primary" type="submit">Generate</button>
                            </div>
                            @error('batch')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 mx-auto">
            <div class="card">
                <h5 class="card-header">ID Card Generate List</h5>
                <form class="form-horizontal" action="{{ route('idcard.generate') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Batch</th>
                                        <th scope="col">Folder</th>
                                        <th scope="col">Download</th>
                                        <th scope="col">Created At</th>
                                        <th scope="col">Created By</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($cards as $item)
                                        <tr>
                                            <th scope="row">{{ $loop->iteration }}</th>
                                            <td>{{ $item->batch }}</td>
                                            <td>{{ $item->folder }}</td>
                                            <td>
                                                <a href="{{ route('idcard.download', [$item->id]) }}" class="btn btn-sm btn-primary">Download</a>
                                            </td>
                                            <td>{{ date('M d, Y h:ia', strtotime($item->created_at)) }}</td>
                                            <td>{{ $item->user_id ? $item->user->name : '' }}</td>
                                            <td>
                                                <a href="{{ route('idcard.delete', [$item->id]) }}" class="btn btn-sm btn-danger">Delete</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <th scope="row" colspan="7">No data found</th>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        {{ $cards->links() }}
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
