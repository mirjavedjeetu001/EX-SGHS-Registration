@extends('Home.app')
@section('title')
    Teachers — EX-SGHS
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Page header --}}
    <div class="text-center mb-10">
        <div class="flex justify-center mb-4">
            <img class="w-20 h-auto" src="{{ asset('assets/img/page-img/br.png') }}" alt="Teacher" />
        </div>
        <h1 class="page-title">Teacher List</h1>
        <p class="page-subtitle">Honoured educators of Satkhira Govt. High School</p>
    </div>

    @if($all_teachers->isEmpty())
        <div class="card">
            <div class="card-body text-center py-16">
                <p class="text-gray-500">No teachers found.</p>
            </div>
        </div>
    @else
    <div class="space-y-4">
        @foreach($all_teachers as $teacher)
        <div class="card">
            <div class="card-body flex flex-col sm:flex-row items-start sm:items-center gap-5">

                {{-- Photo --}}
                <div class="flex-shrink-0">
                    <img class="w-20 h-20 rounded-xl object-cover border-2 border-gray-200 shadow-sm"
                         src="{{ asset('Uploads/teachers/' . $teacher->picture) }}"
                         alt="{{ $teacher->Name }}"
                         onerror="this.src='{{ asset('assets/img/page-img/br.png') }}'" />
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $teacher->Name }}</h3>
                    <div class="flex flex-wrap gap-2 items-center text-sm text-gray-600 mb-2">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ $teacher->position }}
                        </span>
                        <span class="text-gray-300">|</span>
                        <span>
                            @if($teacher->status == 0)
                                <span class="badge-gray">Late</span>
                            @elseif($teacher->status == 1)
                                <span class="badge-yellow">Retired</span>
                            @elseif($teacher->status == 3)
                                <span class="badge-green">Present</span>
                            @elseif($teacher->status == 2)
                                <span class="badge-blue">Ex-Teacher</span>
                            @endif
                        </span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium bg-gray-100 text-gray-700 rounded-full px-3 py-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Teaching Years: {{ $teacher->teaching_years }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

</div>
@endsection
