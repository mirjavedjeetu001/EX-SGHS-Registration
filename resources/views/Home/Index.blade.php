{{-- Updated: 2026-03-04 v2.3 - Added guest count & donation stats --}}
@php
try {
    \DB::statement("ALTER TABLE events ADD COLUMN category TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Event, 2=General' AFTER title");
} catch (\Exception $e) {
    // Column already exists or error - ignore
}
if (function_exists('opcache_reset')) { opcache_reset(); }
@endphp
@extends('Home.app')
@section('title')
    EX-SGHS Registration System
@endsection

@push('header')
    <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
    <style>
        /* Hero floating shapes */
        @keyframes heroFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            33% { transform: translateY(-18px) rotate(3deg); }
            66% { transform: translateY(10px) rotate(-2deg); }
        }
        @keyframes heroFloatSlow {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(5deg); }
        }
        @keyframes heroPulse {
            0%, 100% { opacity: 0.15; transform: scale(1); }
            50% { opacity: 0.25; transform: scale(1.08); }
        }
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        .hero-float { animation: heroFloat 8s ease-in-out infinite; }
        .hero-float-slow { animation: heroFloatSlow 12s ease-in-out infinite; }
        .hero-pulse { animation: heroPulse 6s ease-in-out infinite; }
        .hero-shimmer {
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.08) 50%, transparent 100%);
            background-size: 200% 100%;
            animation: shimmer 4s ease-in-out infinite;
        }
        /* Geometric grid pattern */
        .hero-grid {
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        /* Step connector line */
        .step-connector { position: relative; }
        .step-connector::before {
            content: '';
            position: absolute;
            left: 17px;
            top: 36px;
            bottom: -8px;
            width: 2px;
            background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
            opacity: 0.3;
            border-radius: 2px;
        }
        .step-connector:last-child::before { display: none; }
    </style>
@endpush

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-indigo-900 text-white min-h-[580px] flex items-center">
    {{-- Geometric grid overlay --}}
    <div class="absolute inset-0 hero-grid pointer-events-none" aria-hidden="true"></div>

    {{-- Animated decorative elements --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
        {{-- Large glowing orb top-right --}}
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-gradient-to-br from-blue-500/20 to-purple-600/10 rounded-full blur-3xl hero-pulse"></div>
        {{-- Medium orb bottom-left --}}
        <div class="absolute -bottom-20 -left-20 w-96 h-96 bg-gradient-to-tr from-cyan-500/15 to-blue-500/10 rounded-full blur-3xl hero-pulse" style="animation-delay: 2s;"></div>
        {{-- Floating geometric shapes --}}
        <div class="hidden lg:block absolute top-20 right-[15%] w-20 h-20 border border-white/10 rounded-2xl rotate-12 hero-float" style="animation-delay: 0.5s;"></div>
        <div class="hidden lg:block absolute bottom-32 left-[10%] w-14 h-14 border border-white/[0.07] rounded-xl -rotate-6 hero-float-slow"></div>
        <div class="hidden lg:block absolute top-1/3 right-[8%] w-3 h-3 bg-yellow-400/40 rounded-full hero-float" style="animation-delay: 1s;"></div>
        <div class="hidden lg:block absolute bottom-1/4 right-[25%] w-2 h-2 bg-cyan-400/30 rounded-full hero-float-slow" style="animation-delay: 3s;"></div>
        <div class="hidden lg:block absolute top-[15%] left-[20%] w-2.5 h-2.5 bg-blue-400/30 rounded-full hero-float" style="animation-delay: 2s;"></div>
        {{-- Shimmer sweep --}}
        <div class="absolute inset-0 hero-shimmer"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28 w-full">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            {{-- Left: Text content --}}
            <div class="text-center lg:text-left animate-fade-in">
                {{-- Badge --}}
                <span class="inline-flex items-center gap-2 bg-white/[0.08] border border-white/[0.15] rounded-full px-5 py-2 text-sm font-medium mb-7 backdrop-blur-md shadow-lg shadow-black/10">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-400"></span>
                    </span>
                    Registration Open — Batches 1962–{{ date('Y') }}
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold leading-[1.08] tracking-tight mb-5">
                    Welcome to
                    <span class="block mt-1 bg-gradient-to-r from-yellow-300 via-amber-300 to-orange-300 bg-clip-text text-transparent">EX-SGHS</span>
                </h1>

                <p class="text-lg sm:text-xl text-blue-100/90 mb-3 font-medium">
                    Ex-Students' Association of <strong class="text-white">Satkhira Govt. High School</strong>
                </p>
                <p class="text-blue-200/70 text-base mb-9 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Reconnect with classmates, celebrate our heritage, and build a stronger ex-students' community.
                    Join our prestigious network spanning over six decades.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-wrap sm:flex-nowrap gap-2 sm:gap-2.5 justify-center lg:justify-start">
                    @if(session()->has('Userlog'))
                    <a href="{{ route('user_dashboard') }}" class="group inline-flex items-center justify-center gap-1.5 bg-white text-indigo-700 font-semibold py-2 px-3.5 rounded-xl shadow-md shadow-white/20 hover:shadow-lg hover:shadow-white/25 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 text-xs sm:text-sm">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span class="whitespace-nowrap">Dashboard</span>
                    </a>
                    @else
                    <a href="{{ route('data_entry') }}" class="group inline-flex items-center justify-center gap-1.5 bg-white text-indigo-700 font-semibold py-2 px-3.5 rounded-xl shadow-md shadow-white/20 hover:shadow-lg hover:shadow-white/25 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 text-xs sm:text-sm">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        <span class="whitespace-nowrap">Register</span>
                    </a>
                    @endif
                    <a href="{{ route('events') }}" class="inline-flex items-center justify-center gap-1.5 bg-white/10 border border-white/25 hover:bg-white/15 hover:border-white/40 backdrop-blur-sm text-white font-medium py-2 px-3.5 rounded-xl transition-all duration-200 text-xs sm:text-sm">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="whitespace-nowrap">Events</span>
                    </a>
                    <a href="{{ route('donation_form') }}" class="inline-flex items-center justify-center gap-1.5 bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 text-white font-medium py-2 px-3.5 rounded-xl shadow-md shadow-emerald-600/25 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-xs sm:text-sm">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        <span class="whitespace-nowrap">Donate</span>
                    </a>
                    {{-- Show ALL active events with is_view_on_web=true --}}
                    @if(isset($activeViewEvents) && $activeViewEvents->count() > 0)
                        @foreach($activeViewEvents as $activeEvent)
                        <a href="{{ route('event.register', [$activeEvent->id]) }}" class="inline-flex items-center justify-center gap-1.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-semibold py-2 px-3.5 rounded-xl shadow-md shadow-orange-600/25 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-xs sm:text-sm animate-pulse">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                            <span class="whitespace-nowrap">{{ $activeEvent->title }}</span>
                        </a>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Right: Glass Stats Card --}}
            <div class="flex justify-center lg:justify-end animate-slide-up" style="animation-delay: 0.2s;">
                <div class="relative w-full max-w-sm">
                    {{-- Glow behind card --}}
                    <div class="absolute -inset-4 bg-gradient-to-r from-blue-500/20 via-purple-500/20 to-cyan-500/20 rounded-3xl blur-2xl opacity-60"></div>

                    <div class="relative bg-white/[0.08] border border-white/[0.15] backdrop-blur-xl rounded-3xl p-7 shadow-2xl shadow-black/20"
                         x-data="{
                             totalMembers: 0,
                             totalEvents: 0,
                             totalDonations: 0,
                             animate(target, endVal, duration) {
                                 let start = null;
                                 const easeOut = t => 1 - Math.pow(1 - t, 3);
                                 const step = (ts) => {
                                     if (!start) start = ts;
                                     const progress = Math.min((ts - start) / duration, 1);
                                     this[target] = Math.floor(easeOut(progress) * endVal);
                                     if (progress < 1) requestAnimationFrame(step);
                                 };
                                 requestAnimationFrame(step);
                             }
                         }"
                         x-init="
                             animate('totalMembers', {{ $totalMembers ?? 0 }}, 2200);
                             setTimeout(() => animate('totalEvents', {{ $totalEvents ?? 0 }}, 2000), 300);
                             setTimeout(() => animate('totalDonations', {{ $totalDonations ?? 0 }}, 2000), 600);
                         ">

                        {{-- Header --}}
                        <div class="flex items-center justify-between mb-6">
                            <p class="text-sm font-bold text-blue-200 uppercase tracking-widest">Live Statistics</p>
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-green-400"></span>
                            </span>
                        </div>

                        <div class="space-y-4">
                            {{-- Members stat --}}
                            <div class="group flex items-center gap-4 bg-gradient-to-r from-white/[0.08] to-white/[0.04] hover:from-white/[0.12] hover:to-white/[0.06] rounded-2xl p-4 border border-white/[0.08] transition-all duration-300">
                                <div class="flex-shrink-0 w-13 h-13 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-600/30 group-hover:shadow-blue-600/50 transition-shadow duration-300" style="width:52px;height:52px;">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <div class="text-3xl font-extrabold text-white tracking-tight" x-text="totalMembers.toLocaleString()">0</div>
                                    <div class="text-blue-300/80 text-sm font-medium">Total Members</div>
                                </div>
                            </div>

                            {{-- Events stat --}}
                            <div class="group flex items-center gap-4 bg-gradient-to-r from-white/[0.08] to-white/[0.04] hover:from-white/[0.12] hover:to-white/[0.06] rounded-2xl p-4 border border-white/[0.08] transition-all duration-300">
                                <div class="flex-shrink-0 bg-gradient-to-br from-emerald-500 to-green-700 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-600/30 group-hover:shadow-emerald-600/50 transition-shadow duration-300" style="width:52px;height:52px;">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <div class="text-3xl font-extrabold text-white tracking-tight" x-text="totalEvents.toLocaleString()">0</div>
                                    <div class="text-emerald-300/80 text-sm font-medium">Total Events</div>
                                </div>
                            </div>

                            {{-- Donations stat --}}
                            <div class="group flex items-center gap-4 bg-gradient-to-r from-white/[0.08] to-white/[0.04] hover:from-white/[0.12] hover:to-white/[0.06] rounded-2xl p-4 border border-white/[0.08] transition-all duration-300">
                                <div class="flex-shrink-0 bg-gradient-to-br from-amber-400 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/30 group-hover:shadow-amber-500/50 transition-shadow duration-300" style="width:52px;height:52px;">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                </div>
                                <div>
                                    <div class="text-2xl font-extrabold text-white tracking-tight">৳<span x-text="totalDonations.toLocaleString()">0</span></div>
                                    <div class="text-amber-300/80 text-sm font-medium">Total Donations</div>
                                </div>
                            </div>
                        </div>

                        {{-- Footer link --}}
                        <div class="mt-5 pt-4 border-t border-white/[0.08]">
                            <a href="{{ route('data_entry') }}" class="flex items-center justify-center gap-2 text-sm font-semibold text-blue-300 hover:text-white transition-colors duration-200 group">
                                <span>Join the community</span>
                                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom gradient fade --}}
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-white to-transparent"></div>
</section>

{{-- ===== ADVERTISEMENT BANNER ===== --}}
@if(isset($advertisements) && $advertisements->count() > 0)
<section class="py-4 bg-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Horizontal Banner Ad --}}
        @foreach($advertisements as $index => $ad)
        @if($index === 0)
        <div class="relative overflow-hidden rounded-lg shadow-md">
            @if($ad->link_url)
            <a href="{{ $ad->link_url }}" target="_blank" rel="noopener" class="block">
            @endif
                <img src="{{ asset('Uploads/' . $ad->image_path) }}" 
                     alt="{{ $ad->title ?? 'Advertisement' }}"
                     class="w-full h-[90px] sm:h-[100px] md:h-[120px] object-cover"
                     loading="eager">
            @if($ad->link_url)
            </a>
            @endif
            {{-- Small sponsored label --}}
            <span class="absolute top-1 right-1 bg-black/50 text-white text-[10px] px-1.5 py-0.5 rounded">Ad</span>
        </div>
        @endif
        @endforeach
    </div>
</section>
@endif

{{-- ===== ACTIVE EVENT REGISTRATION CHART ===== --}}
@if(isset($eventChartData) && count($eventChartData) > 0)
<section class="py-16 sm:py-20 bg-gradient-to-b from-slate-50 to-emerald-50/30" x-data="eventRegChart()" x-init="init()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section heading --}}
        <div class="text-center mb-8 animate-fade-in">
            <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wider mb-3 shadow-sm">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Live Events
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Event Registration Statistics</h2>
            <p class="text-gray-500 text-sm mt-1.5">Batch-wise registration count for active events</p>
        </div>

        {{-- Event Selector Tabs - Always show for visual consistency --}}
        @if(count($eventChartData) >= 1)
        <div class="flex flex-wrap justify-center gap-2 mb-6">
            @foreach($eventChartData as $idx => $ecd)
            <button @click="selectEvent({{ $idx }})" :class="selectedEvent === {{ $idx }} ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-lg shadow-emerald-300/50 ring-2 ring-emerald-400/30' : 'bg-gradient-to-r from-gray-50 to-gray-100 text-gray-700 border-2 border-gray-200 hover:border-emerald-400 hover:text-emerald-700 hover:from-emerald-50 hover:to-teal-50'" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                <span class="relative flex h-2 w-2" x-show="selectedEvent === {{ $idx }}">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                </span>
                {{ Str::limit($ecd['title'], 30) }}
                <span :class="selectedEvent === {{ $idx }} ? 'bg-white/25 text-white' : 'bg-emerald-100 text-emerald-700 border border-emerald-200'" class="text-xs font-bold px-2.5 py-0.5 rounded-full transition-colors">{{ $ecd['total'] }}</span>
            </button>
            @endforeach
        </div>
        @endif

        {{-- Quick Stats for selected event --}}
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 mb-6">
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-emerald-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900" x-text="currentTotal">0</p>
                        <p class="text-xs text-gray-500 font-medium">Members</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-purple-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900" x-text="guestCount">0</p>
                        <p class="text-xs text-gray-500 font-medium">Guests</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-violet-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-violet-500 to-violet-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10h6m-6 4h6"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900" x-text="teacherCount">0</p>
                        <p class="text-xs text-gray-500 font-medium">Teachers</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-green-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-green-600" x-text="grandTotal">0</p>
                        <p class="text-xs text-gray-500 font-medium">Grand Total</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-pink-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-pink-500 to-rose-500 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900" x-text="'৳' + donationAmount.toLocaleString()">৳0</p>
                        <p class="text-xs text-gray-500 font-medium">Donation</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-teal-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900" x-text="currentBatches">0</p>
                        <p class="text-xs text-gray-500 font-medium">Batches</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-cyan-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-500 to-cyan-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900" x-text="topBatch">—</p>
                        <p class="text-xs text-gray-500 font-medium">Top Batch</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-amber-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900" x-text="avgPerBatch">0</p>
                        <p class="text-xs text-gray-500 font-medium">Avg/Batch</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Chart card --}}
        <div class="bg-white rounded-2xl shadow-lg shadow-gray-200/50 overflow-hidden border border-gray-100 animate-slide-up">
            <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-emerald-50/30">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-gray-900" x-text="currentTitle">Event Registrations</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Batch-wise breakdown</p>
                    </div>
                    <div class="inline-flex bg-gray-100 rounded-lg p-0.5 text-xs">
                        <button @click="setChartType('column')" :class="chartType==='column' ? 'bg-white text-emerald-700 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-3 py-1.5 font-semibold rounded-md transition-all">Bar</button>
                        <button @click="setChartType('line')" :class="chartType==='line' ? 'bg-white text-emerald-700 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-3 py-1.5 font-semibold rounded-md transition-all">Line</button>
                        <button @click="setChartType('pie')" :class="chartType==='pie' ? 'bg-white text-emerald-700 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-3 py-1.5 font-semibold rounded-md transition-all">Pie</button>
                    </div>
                </div>
            </div>
            <div class="p-4 sm:p-5">
                <div id="eventChartContainer" style="height: 360px; width: 100%;"></div>
            </div>

            {{-- Batch grid --}}
            <div class="bg-gray-50/80 border-t border-gray-100 p-4 sm:p-5" x-show="currentData.length > 0">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">Registered Batches</h3>
                    <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full" x-text="currentBatches + ' batches'"></span>
                </div>
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-2" id="eventBatchGrid"></div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ===== BATCHWISE CHART SECTION ===== --}}
<section class="py-16 sm:py-20 bg-gradient-to-b from-white to-slate-50" x-data="batchChart()" x-init="init()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section heading --}}
        <div class="text-center mb-8 animate-fade-in">
            <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wider mb-3 shadow-sm">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Analytics
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Membership Statistics</h2>
            <p class="text-gray-500 text-sm mt-1.5">Registration data across all batches since 1962</p>
        </div>

        {{-- Quick Stats Row --}}
        @php 
            $resultCollection = collect($result);
            $totalMembers = $resultCollection->sum('Total');
            $topBatch = $resultCollection->sortByDesc('Total')->first();
            $avgMembers = count($result) > 0 ? round($totalMembers / count($result)) : 0;
        @endphp
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-blue-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900">{{ number_format($totalMembers) }}</p>
                        <p class="text-xs text-gray-500 font-medium">Total Members</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900">{{ count($result) }}</p>
                        <p class="text-xs text-gray-500 font-medium">Total Batches</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-emerald-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900">{{ $topBatch ? $topBatch->Batch : '-' }}</p>
                        <p class="text-xs text-gray-500 font-medium">Top Batch</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-amber-100 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-gray-900">{{ $avgMembers }}</p>
                        <p class="text-xs text-gray-500 font-medium">Avg per Batch</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Chart card --}}
        <div class="bg-white rounded-2xl shadow-lg shadow-gray-200/50 overflow-hidden border border-gray-100 animate-slide-up">
            {{-- Chart header --}}
            <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-slate-50/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Batchwise Registration</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Interactive chart • Click to filter</p>
                    </div>
                    <div class="flex flex-wrap gap-2 items-center">
                        {{-- Chart type switcher --}}
                        <div class="inline-flex bg-gray-100 rounded-lg p-0.5 text-xs">
                            <button @click="setType('column')" :class="type==='column' ? 'bg-white text-blue-700 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-3 py-1.5 font-semibold rounded-md transition-all">Bar</button>
                            <button @click="setType('line')" :class="type==='line' ? 'bg-white text-blue-700 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-3 py-1.5 font-semibold rounded-md transition-all">Line</button>
                            <button @click="setType('pie')" :class="type==='pie' ? 'bg-white text-blue-700 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-3 py-1.5 font-semibold rounded-md transition-all">Pie</button>
                        </div>
                        {{-- Batch filter --}}
                        <select x-model="filter" @change="renderChart()" class="text-xs py-1.5 px-2.5 rounded-lg bg-gray-100 border-0 font-medium text-gray-700 focus:ring-2 focus:ring-blue-500">
                            <option value="all">All Batches</option>
                            <option value="recent">2010–{{ date('Y') }}</option>
                            <option value="classic">1990–2009</option>
                            <option value="vintage">1962–1989</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Chart container --}}
            <div class="p-4 sm:p-5">
                <div id="chartContainer" style="height: 360px; width: 100%;"></div>
            </div>

            {{-- Batch breakdown grid --}}
            <div class="bg-gray-50/80 border-t border-gray-100 p-4 sm:p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">All Batches</h3>
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">{{ count($result) }} batches</span>
                </div>
                @php $maxTotal = $resultCollection->max('Total') ?: 1; @endphp
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-2">
                    @foreach ($result as $res)
                    <div class="group bg-white rounded-lg p-2.5 text-center border border-gray-100 hover:border-blue-200 hover:shadow-sm transition-all cursor-default">
                        <div class="font-bold text-blue-700 text-xs">{{ $res->Batch }}</div>
                        <div class="text-gray-500 text-[10px] mt-0.5">{{ $res->Total }}</div>
                        <div class="mt-1.5 h-1 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full" style="width: {{ min(100, ($res->Total / max($maxTotal, 1)) * 100) }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== MEMBERSHIP FEE SECTION ===== --}}

{{-- ===== VERIFY REGISTRATION SECTION ===== --}}
@if(isset($activeViewEvents) && $activeViewEvents->where('category', 1)->count() > 0)
<section class="py-12 sm:py-16 bg-gradient-to-b from-emerald-50/30 to-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wider mb-3 shadow-sm">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Verify
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Verify Your Registration</h2>
            <p class="text-gray-500 text-sm mt-1.5">Check your registration status, view token & download receipt</p>
        </div>

        {{-- If user is logged in --}}
        @if(isset($loggedInUser) && $loggedInUser)
            @php 
                $hasAnyRegistration = isset($userEventRegistrations) && $userEventRegistrations->count() > 0;
            @endphp
            
            @if($hasAnyRegistration)
            {{-- User is logged in AND has registrations --}}
            <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-2xl shadow-lg border-2 border-emerald-200 overflow-hidden">
                <div class="p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row items-start gap-6">
                        {{-- User Info --}}
                        <div class="flex-shrink-0 flex items-center gap-4">
                            @if($loggedInUser->FilePath)
                            <img src="{{ asset('Uploads/' . $loggedInUser->FilePath) }}" alt="{{ $loggedInUser->FullName }}" class="w-16 h-16 rounded-xl object-cover border-2 border-white shadow-md">
                            @else
                            <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            @endif
                            <div>
                                <p class="font-bold text-gray-900">{{ $loggedInUser->FullName }}</p>
                                <p class="text-xs text-gray-500">Batch {{ $loggedInUser->Batch }} • {{ $loggedInUser->UserId }}</p>
                            </div>
                        </div>

                        {{-- Registrations List --}}
                        <div class="flex-1 w-full">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-emerald-800 flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Your Event Registrations
                                </h3>
                                <a href="{{ route('verify.registration') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-medium rounded-lg hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    Verify Other
                                </a>
                            </div>
                            
                            <div class="space-y-3">
                                @foreach($activeViewEvents->where('category', 1) as $eventItem)
                                @php $registration = $userEventRegistrations->get($eventItem->id); @endphp
                                <div class="bg-white/80 rounded-xl p-4 border border-emerald-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800">{{ $eventItem->title }}</p>
                                        @if($registration)
                                        <div class="flex flex-wrap items-center gap-3 mt-2">
                                            <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                Registered
                                            </span>
                                            <span class="text-lg font-mono font-bold text-indigo-600 tracking-wide">{{ $registration->token }}</span>
                                            @if($registration->guest_count > 0)
                                            <span class="text-xs text-gray-500">+{{ $registration->guest_count }} guests</span>
                                            @endif
                                        </div>
                                        @else
                                        <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold mt-2">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            Not Registered
                                        </span>
                                        @endif
                                    </div>
                                    <div class="flex gap-2">
                                        @if($registration)
                                        <a href="{{ route('verify.registration') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-xs transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            View Token
                                        </a>
                                        @if($eventItem->guest_enabled || $eventItem->donation_enabled)
                                        <a href="{{ route('event.register', [$eventItem->id]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg text-xs transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                            Add Guest/Donate
                                        </a>
                                        @endif
                                        @else
                                        <a href="{{ route('event.register', [$eventItem->id]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg text-xs transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                            Join Now
                                        </a>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            {{-- User is logged in but has NO registrations --}}
            <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl shadow-lg border-2 border-amber-200 overflow-hidden">
                <div class="p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        {{-- User Info --}}
                        <div class="flex-shrink-0 flex items-center gap-4">
                            @if($loggedInUser->FilePath)
                            <img src="{{ asset('Uploads/' . $loggedInUser->FilePath) }}" alt="{{ $loggedInUser->FullName }}" class="w-16 h-16 rounded-xl object-cover border-2 border-white shadow-md">
                            @else
                            <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            @endif
                            <div>
                                <p class="font-bold text-gray-900">{{ $loggedInUser->FullName }}</p>
                                <p class="text-xs text-gray-500">Batch {{ $loggedInUser->Batch }} • {{ $loggedInUser->UserId }}</p>
                            </div>
                        </div>

                        {{-- Message --}}
                        <div class="flex-1 text-center sm:text-left">
                            <h3 class="text-lg font-bold text-amber-800 mb-2 flex items-center gap-2 justify-center sm:justify-start">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                You're Not Registered Yet!
                            </h3>
                            <p class="text-amber-700 text-sm mb-4">Register now to join the following active events:</p>
                            
                            <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
                                @foreach($activeViewEvents->where('category', 1) as $eventItem)
                                <a href="{{ route('event.register', [$eventItem->id]) }}" class="inline-flex items-center gap-1.5 bg-amber-100 hover:bg-amber-200 text-amber-800 px-4 py-2 rounded-lg text-sm font-semibold transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                    {{ $eventItem->title }}
                                </a>
                                @endforeach
                            </div>
                        </div>

                        {{-- Verify Other Button --}}
                        <div class="flex-shrink-0">
                            <a href="{{ route('verify.registration') }}" class="inline-flex items-center justify-center gap-2 bg-white border-2 border-amber-300 hover:bg-amber-50 text-amber-700 font-semibold py-3 px-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 text-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                Verify Other
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @else
        {{-- Not logged in - show original verify section --}}
        <div class="bg-white rounded-2xl shadow-lg shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <div class="p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    {{-- Icon --}}
                    <div class="flex-shrink-0">
                        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 text-center sm:text-left">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Already Registered for an Event?</h3>
                        <p class="text-gray-600 text-sm mb-4">Enter your phone number to verify your registration, view your unique token number, and download your receipt.</p>
                        
                        <div class="flex flex-wrap gap-2 justify-center sm:justify-start mb-4">
                            @foreach($activeViewEvents->where('category', 1) as $eventItem)
                            <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                {{ $eventItem->title }}
                            </span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Button --}}
                    <div class="flex-shrink-0">
                        <a href="{{ route('verify.registration') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-3 px-6 rounded-xl shadow-md shadow-blue-600/25 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            Verify Now
                        </a>
                    </div>
                </div>
            </div>

            {{-- Footer info --}}
            <div class="bg-gray-50 border-t border-gray-100 px-6 py-4">
                <div class="flex flex-wrap items-center justify-center gap-4 text-xs text-gray-500">
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Secure OTP Verification
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        QR Code Token
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        Download Receipt
                    </span>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endif

{{-- ===== MEMBERSHIP FEE SECTION ===== --}}
<section class="py-16 sm:py-20 bg-gradient-to-b from-gray-50 to-white relative">
    {{-- Subtle decorative --}}
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section heading --}}
        <div class="text-center mb-12 animate-fade-in">
            <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 rounded-full px-4 py-1.5 text-xs font-bold uppercase tracking-widest mb-4">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Pricing
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">Membership Registration Fee</h2>
            <p class="page-subtitle mt-2 mx-auto">Transparent, affordable, and all-inclusive for every batch</p>
        </div>

        <div class="grid lg:grid-cols-5 gap-8 items-start">

            {{-- Fee Card (spans 3 cols) --}}
            <div class="lg:col-span-3 animate-slide-up">
                <div class="relative">
                    {{-- Gradient border effect --}}
                    <div class="absolute -inset-[1px] bg-gradient-to-r from-blue-500 via-purple-500 to-emerald-500 rounded-2xl opacity-20"></div>
                    <div class="relative bg-white rounded-2xl shadow-xl shadow-gray-200/50 overflow-hidden">
                        {{-- Pricing header --}}
                        <div class="bg-gradient-to-r from-slate-900 via-blue-900 to-indigo-900 px-7 py-8 text-white text-center relative overflow-hidden">
                            <div class="absolute inset-0 hero-grid opacity-50"></div>
                            <div class="relative">
                                <p class="text-blue-200 text-sm font-semibold uppercase tracking-widest mb-2">Lifetime Membership</p>
                                <div class="flex items-baseline justify-center gap-1">
                                    <span class="text-5xl sm:text-6xl font-extrabold tracking-tight">৳{{ $siteSettings['registration_amount'] ?? 100 }}</span>
                                    <span class="text-blue-300 text-lg font-medium">/one-time</span>
                                </div>
                                <p class="text-blue-300/80 text-sm mt-2">For all batches from 1962 to {{ date('Y') }}</p>
                            </div>
                        </div>

                        {{-- Fee table --}}
                        <div class="p-0">
                            <table class="table-auto">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th class="text-center">Amount</th>
                                        <th class="text-center">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="font-semibold text-gray-800">Registration Fee</div>
                                            <div class="text-xs text-gray-500">All batches (1962–{{ date('Y') }})</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-green text-sm font-bold px-3 py-1">৳{{ $siteSettings['registration_amount'] ?? 100 }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="flex flex-wrap gap-1 justify-center">
                                                <span class="badge-blue">{{ $siteSettings['registration_product'] ?? 'ID Card' }}</span>
                                                <span class="badge-purple">Digital Profile</span>
                                                <span class="badge-yellow">Events</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="font-semibold text-gray-800">Gateway Charge</div>
                                            <div class="text-xs text-gray-500">Processing fee by payment provider</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-yellow text-sm font-bold px-3 py-1">{{ $siteSettings['gateway_charge'] ?? 2.5 }}%</span>
                                        </td>
                                        <td class="text-center text-sm text-gray-500">Secure payment</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- Payment Methods --}}
                        <div class="px-7 py-5 bg-gray-50/80 border-t border-gray-100">
                            <h4 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Accepted Payment Methods</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach([
                                    ['bKash', 'badge-blue'],
                                    ['Nagad', 'badge-green'],
                                    ['Rocket', 'badge-orange'],
                                    ['VISA', 'badge-purple'],
                                    ['MasterCard', 'badge-gray'],
                                    ['AMEX', 'badge-gray'],
                                ] as [$method, $badge])
                                <span class="{{ $badge }} font-semibold">{{ $method }}</span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Footer CTA --}}
                        <div class="px-7 py-4 bg-white border-t border-gray-100 flex items-center justify-between flex-wrap gap-3">
                            <p class="text-xs text-gray-500 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                Fees are non-refundable and non-transferable
                            </p>
                            @if(session()->has('Userlog'))
                            <a href="{{ route('user_dashboard') }}" class="btn-primary btn-sm">Dashboard →</a>
                            @elseif($siteSettings['registration_enabled'] ?? true)
                            <a href="{{ route('data_entry') }}" class="btn-primary btn-sm">Register Now →</a>
                            @else
                            <span class="btn-secondary btn-sm cursor-not-allowed opacity-75">Registration Closed</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right side: Steps + Warning (spans 2 cols) --}}
            <div class="lg:col-span-2 space-y-6 animate-slide-up" style="animation-delay: 0.15s;">

                {{-- Registration Process Steps --}}
                <div class="card border-0 shadow-lg shadow-gray-200/50 overflow-hidden">
                    <div class="card-header bg-gradient-to-r from-gray-50 to-blue-50/50 border-b border-gray-100">
                        <h3 class="font-bold text-gray-900 flex items-center gap-2.5 text-base">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            </div>
                            How to Register
                        </h3>
                    </div>
                    <div class="card-body py-6">
                        <div class="space-y-0">
                            @foreach([
                                ['1', 'Online Registration', "Click 'Register' for instant online registration", 'from-blue-500 to-blue-600', 'bg-blue-50 text-blue-600'],
                                ['2', 'Offline Option', 'Contact EX-SGHS office directly for help', 'from-violet-500 to-purple-600', 'bg-purple-50 text-purple-600'],
                                ['3', 'Need Support?', 'Contact your Batch Representative for queries', 'from-indigo-500 to-blue-600', 'bg-indigo-50 text-indigo-600'],
                            ] as [$step, $title, $desc, $gradient, $numBg])
                            <div class="step-connector flex items-start gap-4 pb-5">
                                <div class="flex-shrink-0 w-9 h-9 bg-gradient-to-br {{ $gradient }} text-white rounded-xl flex items-center justify-center text-sm font-extrabold shadow-lg shadow-blue-500/20 relative z-10">{{ $step }}</div>
                                <div class="pt-1">
                                    <div class="font-bold text-gray-900 text-sm">{{ $title }}</div>
                                    <div class="text-gray-500 text-xs mt-0.5 leading-relaxed">{{ $desc }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Non-refundable warning --}}
                <div class="relative">
                    <div class="absolute -inset-[1px] bg-gradient-to-r from-amber-400 to-orange-400 rounded-xl opacity-30"></div>
                    <div class="alert-warning relative rounded-xl">
                        <div class="flex gap-3">
                            <div class="flex-shrink-0 w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center mt-0.5">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-amber-900 text-sm mb-1">Non-Refundable Policy</div>
                                <div class="text-amber-800/80 text-xs leading-relaxed">Registration fees are non-refundable and non-transferable. For support, contact your Batch Representative first.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA SECTION ===== --}}
<section class="relative py-20 sm:py-24 overflow-hidden">
    {{-- Gradient background --}}
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900"></div>
    {{-- Grid pattern --}}
    <div class="absolute inset-0 hero-grid"></div>
    {{-- Decorative orbs --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/4 -left-20 w-80 h-80 bg-blue-500/15 rounded-full blur-3xl hero-pulse"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl hero-pulse" style="animation-delay: 3s;"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 text-center animate-fade-in">
        <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 rounded-full px-5 py-2 text-sm font-semibold text-blue-200 backdrop-blur-sm mb-6">
            <svg class="w-4 h-4 text-yellow-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.38 2.455a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.38-2.454a1 1 0 00-1.175 0l-3.38 2.454c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z"/></svg>
            Join {{ $totalMembers ?? 0 }}+ Members
        </span>

        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight tracking-tight mb-5">
            Ready to Join the
            <span class="bg-gradient-to-r from-yellow-300 via-amber-300 to-orange-300 bg-clip-text text-transparent">Ex-Students' Network</span>?
        </h2>
        <p class="text-blue-200/80 text-lg sm:text-xl mb-10 max-w-2xl mx-auto leading-relaxed">
            Register today and become part of a growing community of proud ex-students
            from Satkhira Govt. High School.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @if(session()->has('Userlog'))
            <a href="{{ route('user_dashboard') }}" class="group inline-flex items-center justify-center gap-2.5 bg-white text-blue-900 hover:bg-blue-50 font-bold py-4 px-9 rounded-2xl shadow-xl shadow-black/20 hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
            @else
            <a href="{{ route('data_entry') }}" class="group inline-flex items-center justify-center gap-2.5 bg-white text-blue-900 hover:bg-blue-50 font-bold py-4 px-9 rounded-2xl shadow-xl shadow-black/20 hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Register Now
                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
            @endif
            <a href="{{ route('public_br') }}" class="inline-flex items-center justify-center gap-2 border border-white/25 hover:bg-white/10 hover:border-white/40 backdrop-blur-sm transition-all duration-300 text-white font-semibold py-4 px-8 rounded-2xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Find Batch Representative
            </a>
        </div>
    </div>
</section>

{{-- ===== ID CARD REAPPLY SECTION ===== --}}
<section class="py-12 sm:py-16 bg-gradient-to-br from-amber-50 to-orange-50">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <div class="bg-white rounded-3xl shadow-xl shadow-amber-200/50 border border-amber-100 p-8 sm:p-10">
            <div class="flex justify-center mb-5">
                <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-300/50">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">Need a New ID Card?</h2>
            <p class="text-gray-600 mb-6 max-w-xl mx-auto">Lost your ID card or need an updated one with your latest information? Registered members can easily reapply for a new ID card.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('idcard.reapply') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-2xl shadow-lg shadow-orange-300/50 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                    </svg>
                    Reapply for ID Card
                </a>
                <span class="text-gray-500 text-sm flex items-center gap-1">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Fee: ৳100 per ID card
                </span>
            </div>
        </div>
    </div>
</section>

@endsection

@push('footer')
<script>
@if(isset($eventChartData) && count($eventChartData) > 0)
function eventRegChart() {
    var eventsData = @json($eventChartData);
    return {
        selectedEvent: 0,
        chartType: 'column',
        currentChart: null,
        currentTitle: eventsData.length > 0 ? eventsData[0].title : '',
        currentTotal: eventsData.length > 0 ? eventsData[0].total : 0,
        currentBatches: eventsData.length > 0 ? eventsData[0].batches.length : 0,
        guestCount: eventsData.length > 0 ? (eventsData[0].guest_count || 0) : 0,
        teacherCount: eventsData.length > 0 ? (eventsData[0].teacher_count || 0) : 0,
        grandTotal: eventsData.length > 0 ? (eventsData[0].total + (eventsData[0].guest_count || 0) + (eventsData[0].teacher_count || 0)) : 0,
        donationAmount: eventsData.length > 0 ? (eventsData[0].donation_amount || 0) : 0,
        topBatch: '—',
        avgPerBatch: 0,
        currentData: [],
        init() {
            this.selectEvent(0);
            this.$watch('chartType', () => this.renderChart());
        },
        selectEvent(idx) {
            this.selectedEvent = idx;
            var ev = eventsData[idx];
            if (!ev) return;
            this.currentTitle = ev.title;
            this.currentTotal = ev.total;
            this.currentBatches = ev.batches.length;
            this.guestCount = ev.guest_count || 0;
            this.teacherCount = ev.teacher_count || 0;
            this.grandTotal = ev.total + (ev.guest_count || 0) + (ev.teacher_count || 0);
            this.donationAmount = ev.donation_amount || 0;
            this.currentData = ev.batches.map(function(b) { return { label: String(b.Batch), y: Number(b.total) }; });
            // top batch
            var top = ev.batches.reduce(function(a, b) { return Number(a.total) > Number(b.total) ? a : b; }, {total:0, Batch:'—'});
            this.topBatch = top.Batch || '—';
            this.avgPerBatch = ev.batches.length > 0 ? Math.round(ev.total / ev.batches.length) : 0;
            this.renderChart();
            this.renderBatchGrid(ev);
        },
        setChartType(t) { this.chartType = t; },
        renderChart() {
            if (this.currentChart) { this.currentChart.destroy(); }
            var data = this.currentData;
            var colors = ['#10b981','#14b8a6','#06b6d4','#0ea5e9','#3b82f6','#6366f1','#8b5cf6','#a78bfa','#34d399','#4ade80'];
            var cfg = {
                theme: 'light2',
                backgroundColor: 'transparent',
                animationEnabled: true,
                animationDuration: 800,
                title: { text: '' },
                axisX: { labelFontFamily: 'Inter, sans-serif', labelFontSize: 11, labelFontColor: '#6b7280', gridThickness: 0, lineColor: '#e5e7eb', tickColor: '#e5e7eb', labelAngle: this.chartType === 'column' ? -45 : 0 },
                axisY: { labelFontFamily: 'Inter, sans-serif', labelFontSize: 11, labelFontColor: '#6b7280', gridColor: '#f3f4f6', lineThickness: 0, tickLength: 0, title: '' },
                toolTip: { cornerRadius: 8, fontFamily: 'Inter, sans-serif', fontSize: 13, borderThickness: 0, backgroundColor: '#1e293b', fontColor: '#ffffff' },
                data: [{ type: this.chartType, color: '#10b981', dataPoints: data.map(function(d, i) { return { label: d.label, y: d.y, color: undefined }; }) }]
            };
            if (this.chartType === 'pie') {
                cfg.data[0].dataPoints = data.map(function(d, i) { return { label: d.label, y: d.y, color: colors[i % colors.length] }; });
                cfg.data[0].showInLegend = true; cfg.data[0].legendText = '{label}';
                cfg.data[0].indexLabel = '{y}'; cfg.data[0].indexLabelFontFamily = 'Inter, sans-serif';
                cfg.data[0].indexLabelFontSize = 11; cfg.data[0].indexLabelFontColor = '#4b5563';
                cfg.legend = { fontFamily: 'Inter, sans-serif', fontSize: 12, fontColor: '#6b7280' };
            }
            if (this.chartType === 'column') { cfg.data[0].borderRadius = 4; }
            if (this.chartType === 'line') { cfg.data[0].lineThickness = 3; cfg.data[0].markerSize = 6; cfg.data[0].markerColor = '#10b981'; }
            this.currentChart = new CanvasJS.Chart('eventChartContainer', cfg);
            this.currentChart.render();
        },
        renderBatchGrid(ev) {
            var grid = document.getElementById('eventBatchGrid');
            if (!grid) return;
            var maxT = Math.max.apply(null, ev.batches.map(function(b){return b.total;})) || 1;
            var html = '';
            ev.batches.forEach(function(b) {
                html += '<div class="group bg-white rounded-lg p-2.5 text-center border border-gray-100 hover:border-emerald-200 hover:shadow-sm transition-all cursor-default">';
                html += '<div class="font-bold text-emerald-700 text-xs">' + b.Batch + '</div>';
                html += '<div class="text-gray-500 text-[10px] mt-0.5">' + b.total + '</div>';
                html += '<div class="mt-1.5 h-1 bg-gray-100 rounded-full overflow-hidden">';
                html += '<div class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full" style="width:' + Math.min(100, (b.total / maxT) * 100) + '%"></div>';
                html += '</div></div>';
            });
            grid.innerHTML = html;
        }
    };
}
@endif

function batchChart() {
    return {
        type: 'column',
        filter: 'all',
        currentChart: null,
        allData: [
            @foreach ($result as $res)
            { label: "{{ $res->Batch }}", y: {{ $res->Total }}, batch: {{ $res->Batch }} },
            @endforeach
        ],
        init() {
            this.renderChart();
            this.$watch('type', () => this.renderChart());
        },
        setType(t) {
            this.type = t;
        },
        filteredData() {
            switch(this.filter) {
                case 'recent':  return this.allData.filter(d => d.batch >= 2010);
                case 'classic': return this.allData.filter(d => d.batch >= 1990 && d.batch < 2010);
                case 'vintage': return this.allData.filter(d => d.batch < 1990);
                default:        return this.allData;
            }
        },
        renderChart() {
            if (this.currentChart) { this.currentChart.destroy(); }
            const data = this.filteredData();
            const colors = ['#3b82f6','#6366f1','#8b5cf6','#a78bfa','#60a5fa','#38bdf8','#2dd4bf','#34d399','#4ade80','#a3e635'];
            const cfg = {
                theme: 'light2',
                backgroundColor: 'transparent',
                animationEnabled: true,
                animationDuration: 800,
                title: { text: '' },
                axisX: {
                    labelFontFamily: 'Inter, sans-serif',
                    labelFontSize: 11,
                    labelFontColor: '#6b7280',
                    gridThickness: 0,
                    lineColor: '#e5e7eb',
                    tickColor: '#e5e7eb',
                    labelAngle: this.type === 'column' ? -45 : 0
                },
                axisY: {
                    labelFontFamily: 'Inter, sans-serif',
                    labelFontSize: 11,
                    labelFontColor: '#6b7280',
                    gridColor: '#f3f4f6',
                    lineThickness: 0,
                    tickLength: 0,
                    title: ''
                },
                toolTip: {
                    cornerRadius: 8,
                    fontFamily: 'Inter, sans-serif',
                    fontSize: 13,
                    borderThickness: 0,
                    backgroundColor: '#1e293b',
                    fontColor: '#ffffff'
                },
                data: [{
                    type: this.type,
                    color: '#3b82f6',
                    dataPoints: data.map((d, i) => ({
                        ...d,
                        color: this.type === 'pie' ? colors[i % colors.length] : undefined
                    }))
                }]
            };
            if (this.type === 'pie') {
                cfg.data[0].showInLegend = true;
                cfg.data[0].legendText = '{label}';
                cfg.data[0].indexLabel = '{y}';
                cfg.data[0].indexLabelFontFamily = 'Inter, sans-serif';
                cfg.data[0].indexLabelFontSize = 11;
                cfg.data[0].indexLabelFontColor = '#4b5563';
                cfg.legend = { fontFamily: 'Inter, sans-serif', fontSize: 12, fontColor: '#6b7280' };
            }
            if (this.type === 'column') {
                cfg.data[0].color = '#3b82f6';
                cfg.data[0].borderRadius = 4;
            }
            if (this.type === 'line') {
                cfg.data[0].lineThickness = 3;
                cfg.data[0].markerSize = 6;
                cfg.data[0].markerColor = '#3b82f6';
                cfg.data[0].color = '#3b82f6';
            }
            this.currentChart = new CanvasJS.Chart('chartContainer', cfg);
            this.currentChart.render();
        }
    };
}
</script>
@endpush
