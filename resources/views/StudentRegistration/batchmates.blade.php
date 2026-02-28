@extends('Home.app')
@section('title') My Batchmates @endsection
@section('content')
@include('StudentRegistration._member_nav')

<div class="max-w-4xl mx-auto px-4 pb-10">
    <div class="text-center mb-8">
        <h1 class="page-title">My Batchmates</h1>
        <p class="page-subtitle">Batch {{ $loginginfo->Batch }} members</p>
    </div>

    <div class="space-y-4">
        @php $sl=1; @endphp
        @foreach($all_batchmates as $public_br)
        @if($public_br->status == 1 && $loginginfo->Batch == $public_br->Batch)
        <div class="card flex items-center gap-4 p-4 hover:shadow-md transition-shadow">
            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-lg">
                {{ $sl++ }}
            </div>
            <img class="w-16 h-16 rounded-full object-cover border-2 border-indigo-100 flex-shrink-0"
                 src="{{ asset('Uploads/'.$public_br->FilePath) }}" alt="{{ $public_br->FullName }}">
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-gray-900 truncate">{{ $public_br->FullName }}</h3>
                <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1 text-sm text-gray-600">
                    <span>Batch: <strong>{{ $public_br->Batch }}</strong></span>
                    <span>|</span>
                    <span>Shift: {{ $public_br->shift }}</span>
                    <span>|</span>
                    <span>Member ID: {{ $public_br->UserId }}</span>
                </div>
                <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1 text-sm text-gray-600">
                    <span>Phone: {{ $public_br->PhoneNumber }}</span>
                    <span>|</span>
                    <span>Blood Group: <span class="badge-red">{{ $public_br->BloodGroup }}</span></span>
                    <span>|</span>
                    <span>{{ $public_br->Profession }}</span>
                </div>
            </div>
            <span class="badge-blue flex-shrink-0">Batchmate</span>
        </div>
        @endif
        @endforeach
    </div>
</div>
@endsection
