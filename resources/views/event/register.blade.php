@extends('Home.app')
@section('title')
    Register for {{ $event->title }}
@endsection

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Flash messages --}}
    @if (Session::has('success'))
        <div class="alert-success mb-6">{{ Session::get('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header flex items-center justify-between">
            <div>
                <h1 class="page-title mb-1">Event Registration</h1>
                <p class="page-subtitle">{{ $event->title }}</p>
            </div>
            <a href="{{ route('events') }}" class="btn-secondary btn-sm inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                Events
            </a>
        </div>
        <div class="card-body space-y-6">

            {{-- Step 1: Find member by mobile --}}
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-5">
                <h3 class="text-sm font-semibold text-blue-800 mb-3 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-blue-600 text-white text-xs flex items-center justify-center font-bold">1</span>
                    Find Your Member Account
                </h3>
                <form action="{{ route('event.register', [$event->id]) }}" method="POST">
                    @csrf
                    <div class="flex gap-3">
                        <input type="text"
                               class="form-input flex-1 @error('mobile') border-red-400 @enderror"
                               id="mobile" name="mobile"
                               value="{{ old('mobile') }}"
                               placeholder="Registered mobile number" />
                        <button class="btn-primary whitespace-nowrap" type="submit">Search</button>
                    </div>
                    @error('mobile')
                        <p class="form-error mt-1">{{ $message }}</p>
                    @enderror
                </form>
            </div>

            {{-- Member info display --}}
            @if (session('student_id') && session('student_id') > 0)
            <div class="bg-green-50 border border-green-200 rounded-xl p-5">
                <h3 class="text-sm font-semibold text-green-800 mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Member Found
                </h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-gray-500">Member ID:</span> <span class="font-semibold text-gray-800">{{ session('UserId') }}</span></div>
                    <div><span class="text-gray-500">Name:</span> <span class="font-semibold text-gray-800">{{ session('FullName') }}</span></div>
                    <div><span class="text-gray-500">Phone:</span> <span class="font-semibold text-gray-800">{{ session('PhoneNumber') }}</span></div>
                    <div><span class="text-gray-500">Email:</span> <span class="font-semibold text-gray-800">{{ session('Email') }}</span></div>
                    <div><span class="text-gray-500">Batch:</span> <span class="font-semibold text-gray-800">{{ session('Batch') }}</span></div>
                    @if (session('FilePath'))
                    <div class="col-span-2">
                        <span class="text-gray-500">Photo:</span>
                        <img src="{{ asset('Uploads/' . session('FilePath')) }}" alt="" class="w-14 h-14 rounded-lg object-cover mt-1 border border-gray-200">
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Step 2: Payment form --}}
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-gray-600 text-white text-xs flex items-center justify-center font-bold">2</span>
                    Registration Details & Payment
                </h3>

                <form action="{{ route('event.payment', [$event->id]) }}" method="POST">
                    @csrf
                    <div class="space-y-4">

                        {{-- Registration fee --}}
                        <div>
                            <label class="form-label" for="registration_fee">
                                Registration Fee <span class="text-red-500">*</span>
                            </label>
                            <input readonly type="number" min="0"
                                   class="form-input @error('registration_fee') border-red-400 @enderror"
                                   id="registration_fee" name="registration_fee"
                                   value="{{ $event->registration_fee > 0 ? $event->registration_fee : old('registration_fee') }}"
                                   placeholder="Registration Fee" />
                            @error('registration_fee')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Size selector --}}
                        @if ($event->is_view_on_size)
                        <div>
                            <label class="form-label" for="size">
                                {{ $event->size_name ?? 'Size' }} <span class="text-red-500">*</span>
                            </label>
                            <select class="form-select @error('size') border-red-400 @enderror" id="size" name="size">
                                <option value="">Select Size</option>
                                @foreach ($sizes as $size)
                                    <option value="{{ $size }}" {{ old('size') == $size ? 'selected' : '' }}>{{ $size }}</option>
                                @endforeach
                            </select>
                            @error('size')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        @endif

                        {{-- Extra persons --}}
                        <div>
                            <label class="form-label" for="increment">
                                Extra Family Members
                                <span class="form-hint ml-1">(Optional, additional ৳200 each)</span>
                            </label>
                            <div class="flex items-center gap-3">
                                <button type="button" id="decrement-btn"
                                        class="w-10 h-10 rounded-xl bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold text-xl flex items-center justify-center transition-colors">−</button>
                                <input readonly type="text" class="w-20 form-input text-center" id="increment" maxlength="2" max="10" value="0" />
                                <button type="button" id="increment-btn"
                                        class="w-10 h-10 rounded-xl bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold text-xl flex items-center justify-center transition-colors">+</button>
                            </div>
                        </div>

                        @if (session('student_id'))
                            <input type="hidden" name="student_id" value="{{ session('student_id') }}">
                            <input type="hidden" name="remark" id="remarkid">
                            <div class="pt-2">
                                <button type="submit" class="btn-primary w-full sm:w-auto inline-flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    Proceed to Payment
                                </button>
                            </div>
                        @else
                            <p class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
                                Please search and verify your member account above before proceeding.
                            </p>
                        @endif

                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection

@push('footer')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const incBtn = document.getElementById('increment-btn');
    const decBtn = document.getElementById('decrement-btn');
    const qtyInput = document.getElementById('increment');
    const feeInput = document.getElementById('registration_fee');
    const remarkInput = document.getElementById('remarkid');
    const baseFee = {{ $event->registration_fee > 0 ? $event->registration_fee : 200 }};

    incBtn.addEventListener('click', function () {
        let val = parseInt(qtyInput.value) || 0;
        if (val < 10) {
            val++;
            qtyInput.value = val;
            feeInput.value = baseFee + (200 * val);
            if (remarkInput) remarkInput.value = val;
        }
    });

    decBtn.addEventListener('click', function () {
        let val = parseInt(qtyInput.value) || 0;
        if (val > 0) {
            val--;
            qtyInput.value = val;
            feeInput.value = baseFee + (200 * val);
            if (remarkInput) remarkInput.value = val;
        }
    });
});
</script>
@endpush
