@extends('Home.app')
@section('title')
    Teacher Registration
@endsection

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="card">
        <div class="card-header text-center">
            <h1 class="page-title">Teacher Information Form</h1>
            <p class="page-subtitle">Register as a teacher of SGHS</p>
        </div>
        <div class="card-body">

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="alert-error mb-6">
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="alert-success mb-6">{{ session('success') }}</div>
            @endif
            @if(session('fail'))
                <div class="alert-error mb-6">{{ session('fail') }}</div>
            @endif

            <form id="my_form" enctype="multipart/form-data"
                  action="{{ route('teacher_create') }}" method="POST" novalidate>
                @csrf

                <div class="space-y-5">

                    {{-- Full Name --}}
                    <div>
                        <label class="form-label" for="name">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" class="form-input" required />
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label class="form-label" for="PhoneNumber">Phone No <span class="text-red-500">*</span></label>
                        <input type="number" name="phone" id="PhoneNumber" class="form-input" required />
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="form-label" for="Email">Email</label>
                        <input type="email" name="email" id="Email" class="form-input" />
                    </div>

                    {{-- Gender --}}
                    <div>
                        <label class="form-label" for="Gender">Gender <span class="text-red-500">*</span></label>
                        <select name="gender" id="Gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    {{-- Present Address --}}
                    <div>
                        <label class="form-label" for="present_address">Present Address</label>
                        <textarea name="present_address" id="present_address" rows="2" class="form-textarea"></textarea>
                    </div>

                    {{-- Permanent Address --}}
                    <div>
                        <label class="form-label" for="ParmanentAddress">Permanent Address</label>
                        <textarea name="permanent_address" id="ParmanentAddress" rows="2" class="form-textarea"></textarea>
                    </div>

                    {{-- Position --}}
                    <div>
                        <label class="form-label" for="Position">Position <span class="text-red-500">*</span></label>
                        <input type="text" name="position" id="Position" class="form-input"
                               placeholder="e.g. Teacher, Head Teacher" required />
                        <p class="form-hint">e.g. Teacher, Head Teacher, etc.</p>
                    </div>

                    {{-- Teaching Years --}}
                    <div>
                        <label class="form-label" for="teaching_years">Teaching Years <span class="text-red-500">*</span></label>
                        <input type="text" name="teaching_years" id="teaching_years" class="form-input"
                               placeholder="e.g. 1995-2010" required />
                        <p class="form-hint">e.g. 1995-2010, 2012-Present</p>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="form-label" for="status">Status <span class="text-red-500">*</span></label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="">Select Status</option>
                            <option value="0">Late</option>
                            <option value="1">Retired</option>
                            <option value="2">Ex-Teacher</option>
                            <option value="3">Present</option>
                        </select>
                    </div>

                    {{-- Ex student? --}}
                    <div>
                        <label class="form-label" for="sghs">Are you an Ex-Student of SGHS?</label>
                        <select name="sghs" id="sghs" class="form-select">
                            <option value="">Select</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>

                    {{-- Batch (optional) --}}
                    <div>
                        <label class="form-label" for="Batch">If Ex-Student, Select Batch</label>
                        <select class="form-select" id="Batch" name="batch">
                            <option value="">Select Batch</option>
                            @for ($i = 1964; $i <= date('Y'); $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                        <p class="form-hint text-amber-600">This is not mandatory</p>
                    </div>

                    {{-- Photo --}}
                    <div>
                        <label class="form-label" for="FilePath">Photo</label>
                        <input type="file" accept="image/*" id="FilePath" name="photo"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer" />
                        <p class="form-hint text-red-500">*Not more than 512 KB</p>
                        <img id="photo_preview" src="" alt="" class="mt-3 w-24 h-24 rounded-xl object-cover border border-gray-200 hidden" />
                    </div>

                    {{-- Submit --}}
                    <div class="pt-2">
                        <button type="submit" class="btn-success w-full sm:w-auto inline-flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Confirm Registration
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

@push('footer')
<script>
document.getElementById('FilePath').addEventListener('change', function () {
    const [file] = this.files;
    if (file) {
        const preview = document.getElementById('photo_preview');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
});

document.getElementById('Batch').addEventListener('change', function () {
    // batch selected, not mandatory
});
</script>
@endpush
@endsection
