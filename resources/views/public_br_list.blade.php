@extends('Home.app')
@section('title')
    Batch Representatives — EX-SGHS
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-indigo-50/30" x-data="brFilterApp()">
    {{-- Hero Section --}}
    <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-blue-600 to-indigo-700 py-16">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"30\" height=\"30\" viewBox=\"0 0 30 30\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cpath d=\"M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z\" fill=\"rgba(255,255,255,0.07)\"%3E%3C/path%3E%3C/svg%3E')] opacity-100"></div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm mb-6 shadow-xl">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-3">Batch Representatives</h1>
            <p class="text-indigo-100 text-lg max-w-2xl mx-auto">Your dedicated representatives for each batch of EX-Students' Association</p>
            @php $brCount = $all_public_br->count(); @endphp
            <div class="mt-6 inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white text-sm font-medium">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                {{ $brCount }} Active Representatives
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @php 
            $brs = $all_public_br;
            $batches = $brs->pluck('Batch')->unique()->sort()->values();
        @endphp

        {{-- Premium Filter Section --}}
        <div class="mb-8 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Filter by Batch
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">Select a batch to filter representatives</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <select x-model="selectedBatch" 
                                class="appearance-none bg-gray-50 border border-gray-200 text-gray-700 py-2.5 pl-4 pr-10 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all cursor-pointer hover:bg-gray-100 min-w-[180px]">
                            <option value="">All Batches</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch }}">Batch {{ $batch }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                    <button @click="selectedBatch = ''" 
                            x-show="selectedBatch !== ''"
                            x-transition
                            class="px-3 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Clear
                    </button>
                </div>
            </div>
            
            {{-- Quick Batch Pills --}}
            <div class="mt-5 flex flex-wrap gap-2">
                <button @click="selectedBatch = ''" 
                        :class="selectedBatch === '' ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200">
                    All <span class="ml-1 opacity-75">({{ $brs->count() }})</span>
                </button>
                @foreach($batches->take(10) as $batch)
                <button @click="selectedBatch = '{{ $batch }}'" 
                        :class="selectedBatch === '{{ $batch }}' ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200">
                    {{ $batch }} <span class="ml-1 opacity-75">({{ $brs->where('Batch', $batch)->count() }})</span>
                </button>
                @endforeach
            </div>
            
            {{-- Active Filter Badge --}}
            <div x-show="selectedBatch !== ''" x-transition class="mt-4 pt-4 border-t border-gray-100">
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-500">Showing:</span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-semibold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Batch <span x-text="selectedBatch"></span>
                    </span>
                    <span class="text-sm text-gray-500">• <span x-text="filteredCount"></span> representative(s)</span>
                </div>
            </div>
        </div>

        @if($brs->isEmpty())
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <p class="text-gray-500 text-lg">No batch representatives found.</p>
            </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php $sl = 1; @endphp
            @foreach($all_public_br as $public_br)
            <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-indigo-200 transition-all duration-300 overflow-hidden br-card"
                 x-show="selectedBatch === '' || selectedBatch === '{{ $public_br->Batch }}'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 data-batch="{{ $public_br->Batch }}">
                <div class="p-6">
                    <div class="flex items-start gap-5">
                        {{-- Photo --}}
                        <div class="relative flex-shrink-0">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-gray-100 group-hover:border-indigo-200 transition-colors shadow-md">
                                <img loading="lazy" 
                                     class="w-full h-full object-cover"
                                     src="{{ asset('Uploads/' . $public_br->FilePath) }}"
                                     alt="{{ $public_br->FullName }}"
                                     onerror="this.src='{{ asset('idcard/no-image.png') }}'" />
                            </div>
                            <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center shadow-lg">
                                <span class="text-white text-xs font-bold">{{ $sl++ }}</span>
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-indigo-700 transition-colors">{{ $public_br->FullName }}</h3>
                            <div class="flex flex-wrap gap-2 mb-3">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Batch {{ $public_br->Batch }}
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 text-xs font-medium">
                                    ID: {{ $public_br->UserId }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span class="font-medium">{{ $public_br->PhoneNumber }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-3 bg-gradient-to-r from-amber-50 to-orange-50 border-t border-amber-100">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Batch Representative
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        
        {{-- No Results Message --}}
        <div x-show="filteredCount === 0 && selectedBatch !== ''" 
             x-transition
             class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center mt-6">
            <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-gray-700 font-semibold text-lg mb-2">No representatives found</p>
            <p class="text-gray-500 text-sm">There are no batch representatives for Batch <span x-text="selectedBatch" class="font-semibold"></span></p>
            <button @click="selectedBatch = ''" class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors">
                View All Representatives
            </button>
        </div>
        @endif
    </div>
</div>

<script>
function brFilterApp() {
    return {
        selectedBatch: '',
        get filteredCount() {
            if (this.selectedBatch === '') {
                return document.querySelectorAll('.br-card').length;
            }
            return document.querySelectorAll(`.br-card[data-batch="${this.selectedBatch}"]`).length;
        }
    }
}
</script>
@endsection
