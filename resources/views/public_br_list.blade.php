@extends('Home.app')
@section('title')
    BR Panel — EX-SGHS
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-indigo-50/30">
    {{-- Hero Section --}}
    <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-blue-600 to-indigo-700 py-16">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"30\" height=\"30\" viewBox=\"0 0 30 30\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cpath d=\"M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z\" fill=\"rgba(255,255,255,0.07)\"%3E%3C/path%3E%3C/svg%3E')] opacity-100"></div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm mb-6 shadow-xl">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-3">BR Panel</h1>
            <p class="text-indigo-100 text-lg max-w-2xl mx-auto">Batch Representatives of EX-Students' Association, Satkhira Govt. High School</p>
            @php 
                $brCount = $all_public_br->count(); 
                $batchCount = $all_public_br->pluck('Batch')->unique()->count();
            @endphp
            <div class="mt-6 flex items-center justify-center gap-4">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white text-sm font-medium">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    {{ $brCount }} BRs
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white text-sm font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $batchCount }} Batches
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @php 
            $brs = $all_public_br;
            $groupedBrs = $brs->groupBy('Batch')->sortKeys();
        @endphp

        @if($brs->isEmpty())
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <p class="text-gray-500 text-lg">No batch representatives found.</p>
            </div>
        @else
            {{-- Batch Quick Navigation --}}
            <div class="mb-8 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Quick Jump to Batch
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($groupedBrs->keys() as $batch)
                    <a href="#batch-{{ $batch }}" 
                       class="px-4 py-2 bg-gradient-to-r from-indigo-50 to-blue-50 hover:from-indigo-100 hover:to-blue-100 text-indigo-700 rounded-xl text-sm font-semibold transition-all duration-200 border border-indigo-100 hover:border-indigo-200 hover:shadow-md">
                        {{ $batch }}
                        <span class="ml-1 text-indigo-400">({{ $groupedBrs[$batch]->count() }})</span>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Batch-wise BR Cards --}}
            @foreach($groupedBrs as $batch => $brsInBatch)
            <div id="batch-{{ $batch }}" class="mb-10 scroll-mt-24">
                {{-- Batch Header --}}
                <div class="relative mb-6">
                    <div class="flex items-center gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 via-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200">
                                <span class="text-white text-xl font-bold">{{ substr($batch, -2) }}</span>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold text-gray-900">Batch {{ $batch }}</h2>
                            <p class="text-gray-500 text-sm mt-1">
                                {{ $brsInBatch->count() }} Batch Representative{{ $brsInBatch->count() > 1 ? 's' : '' }}
                            </p>
                        </div>
                        <a href="#top" class="hidden sm:flex items-center gap-1 text-sm text-gray-400 hover:text-indigo-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                            Top
                        </a>
                    </div>
                    <div class="absolute left-8 top-16 bottom-0 w-0.5 bg-gradient-to-b from-indigo-200 to-transparent -z-10"></div>
                </div>

                {{-- BR Cards Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 pl-0 sm:pl-4">
                    @foreach($brsInBatch as $br)
                    <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-indigo-200 transition-all duration-300 overflow-hidden">
                        <div class="p-5">
                            <div class="flex items-center gap-4">
                                {{-- Photo --}}
                                <div class="relative flex-shrink-0">
                                    <div class="w-16 h-16 rounded-xl overflow-hidden border-2 border-gray-100 group-hover:border-indigo-200 transition-colors shadow-md">
                                        <img loading="lazy" 
                                             class="w-full h-full object-cover"
                                             src="{{ asset('Uploads/' . $br->FilePath) }}"
                                             alt="{{ $br->FullName }}"
                                             onerror="this.src='{{ asset('idcard/no-image.png') }}'" />
                                    </div>
                                </div>

                                {{-- Info --}}
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base font-bold text-gray-900 group-hover:text-indigo-700 transition-colors truncate">{{ $br->FullName }}</h3>
                                    <div class="flex items-center gap-2 mt-2">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-gray-100 text-gray-600 text-xs font-medium">
                                            {{ $br->UserId }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm text-gray-600 mt-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        <span class="font-medium">{{ $br->PhoneNumber }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-5 py-2.5 bg-gradient-to-r from-amber-50 to-orange-50 border-t border-amber-100">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                Batch Representative
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>

<style>
html {
    scroll-behavior: smooth;
}
</style>
@endsection
