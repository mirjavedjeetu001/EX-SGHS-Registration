@extends('Home.app')
@section('title') My Batchmates @endsection
@section('content')
@include('StudentRegistration._member_nav')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-blue-50">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                My Batchmates — Batch {{ $loginginfo->Batch }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">{{ count($all_batchmates->where('Batch', $loginginfo->Batch)) }} members found</p>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($all_batchmates->where('Batch', $loginginfo->Batch) as $mate)
                <div class="flex items-center gap-3 p-4 rounded-xl border border-gray-100 hover:border-indigo-200 hover:bg-indigo-50/30 transition-all group">
                    <img src="{{ asset('Uploads/'.$mate->FilePath) }}" alt=""
                         onerror="this.src='{{ asset('idcard/no-image.png') }}'"
                         class="w-12 h-12 rounded-full object-cover border-2 border-gray-100 group-hover:border-indigo-200 flex-shrink-0">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $mate->FullName }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ $mate->Profession }}</p>
                        <p class="text-xs text-gray-400">{{ $mate->PhoneNumber }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
