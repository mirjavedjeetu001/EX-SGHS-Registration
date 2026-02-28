@extends('Home.app')
@section('title')
    Batch Representatives — EX-SGHS
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="text-center mb-10">
        <div class="flex justify-center mb-4">
            <img class="w-20 h-auto" src="{{ asset('assets/img/page-img/br.png') }}" alt="" />
        </div>
        <h1 class="page-title">Batch Representative List</h1>
        <p class="page-subtitle">Your dedicated representatives for each batch</p>
    </div>

    @php $sl = 1; @endphp

    @php $brs = $all_public_br->filter(fn($b) => $b->status == 1 && $b->br_status == 1); @endphp

    @if($brs->isEmpty())
        <div class="card">
            <div class="card-body text-center py-16">
                <p class="text-gray-500">No batch representatives found.</p>
            </div>
        </div>
    @else
    <div class="space-y-4">
        @foreach($all_public_br as $public_br)
        @if($public_br->status == 1 && $public_br->br_status == 1)
        <div class="card">
            <div class="card-body flex flex-col sm:flex-row items-start sm:items-center gap-5">

                {{-- Serial number --}}
                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 text-sm font-bold flex items-center justify-center">
                    {{ $sl++ }}
                </div>

                {{-- Photo --}}
                <div class="flex-shrink-0">
                    <img loading="lazy" class="w-20 h-20 rounded-xl object-cover border-2 border-gray-200 shadow-sm"
                         src="{{ asset('Uploads/' . $public_br->FilePath) }}"
                         alt="{{ $public_br->FullName }}"
                         onerror="this.src='{{ asset('assets/img/page-img/br.png') }}'" />
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $public_br->FullName }}</h3>
                    <div class="flex flex-wrap gap-3 text-sm text-gray-600 mb-2">
                        <span>Batch: <strong class="text-gray-800">{{ $public_br->Batch }}</strong></span>
                        <span class="text-gray-300">|</span>
                        <span>Member ID: <strong class="text-gray-800">{{ $public_br->UserId }}</strong></span>
                    </div>
                    <div class="flex flex-wrap gap-2 items-center text-sm text-gray-600 mb-3">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $public_br->PhoneNumber }}
                    </div>
                    <span class="badge-blue">Batch Representative</span>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
    @endif

</div>
@endsection
