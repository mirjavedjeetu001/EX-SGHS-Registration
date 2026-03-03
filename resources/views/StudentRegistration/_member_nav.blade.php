@php
$navUser = isset($loggeduserinfo) ? $loggeduserinfo : (isset($loginginfo) ? $loginginfo : null);
@endphp
@if($navUser)
<div class="sticky top-16 z-40 border-b border-gray-200/60 shadow-sm bg-white/80 backdrop-blur-md transition-all duration-300"
     x-data="{ navOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Mobile toggle --}}
        <div class="flex items-center justify-between py-3 lg:hidden">
            <span class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"/></svg>
                Member Menu
            </span>
            <button @click="navOpen = !navOpen"
                    class="relative p-2 rounded-xl hover:bg-indigo-50 text-gray-500 hover:text-indigo-600 transition-all duration-200 group">
                <svg x-show="!navOpen" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-cloak x-show="navOpen" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Nav links --}}
        <div :class="navOpen ? 'block pb-3' : 'hidden'"
             class="lg:flex lg:items-center lg:gap-1 lg:py-0"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2">

            {{-- Profile --}}
            <a href="{{ route('user_dashboard') }}"
               class="relative flex items-center gap-2 px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 group
                      {{ request()->routeIs('user_dashboard') ? 'bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:text-indigo-700 hover:bg-indigo-50/70' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('user_dashboard') ? 'text-indigo-500' : 'text-gray-400 group-hover:text-indigo-500' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Profile
                @if(request()->routeIs('user_dashboard'))
                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gradient-to-r from-indigo-500 to-blue-500 rounded-full hidden lg:block"></span>
                @endif
            </a>

            {{-- Batchmates --}}
            <a href="{{ route('batchmates') }}"
               class="relative flex items-center gap-2 px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 group
                      {{ request()->routeIs('batchmates') ? 'bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:text-indigo-700 hover:bg-indigo-50/70' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('batchmates') ? 'text-indigo-500' : 'text-gray-400 group-hover:text-indigo-500' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Batchmates
                @if(request()->routeIs('batchmates'))
                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gradient-to-r from-indigo-500 to-blue-500 rounded-full hidden lg:block"></span>
                @endif
            </a>

            {{-- Members --}}
            <a href="{{ route('member_list') }}"
               class="relative flex items-center gap-2 px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 group
                      {{ request()->routeIs('member_list') ? 'bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:text-indigo-700 hover:bg-indigo-50/70' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('member_list') ? 'text-indigo-500' : 'text-gray-400 group-hover:text-indigo-500' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Members
                @if(request()->routeIs('member_list'))
                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gradient-to-r from-indigo-500 to-blue-500 rounded-full hidden lg:block"></span>
                @endif
            </a>

            {{-- Admins --}}
            <a href="{{ route('admin_list') }}"
               class="relative flex items-center gap-2 px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 group
                      {{ request()->routeIs('admin_list') ? 'bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:text-indigo-700 hover:bg-indigo-50/70' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('admin_list') ? 'text-indigo-500' : 'text-gray-400 group-hover:text-indigo-500' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Admins
                @if(request()->routeIs('admin_list'))
                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gradient-to-r from-indigo-500 to-blue-500 rounded-full hidden lg:block"></span>
                @endif
            </a>

            {{-- BR List --}}
            <a href="{{ route('br_list') }}"
               class="relative flex items-center gap-2 px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 group
                      {{ request()->routeIs('br_list') ? 'bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:text-indigo-700 hover:bg-indigo-50/70' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('br_list') ? 'text-indigo-500' : 'text-gray-400 group-hover:text-indigo-500' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                BR List
                @if(request()->routeIs('br_list'))
                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gradient-to-r from-indigo-500 to-blue-500 rounded-full hidden lg:block"></span>
                @endif
            </a>

            {{-- ID Card --}}
            <a href="{{ route('registration_copy') }}"
               class="relative flex items-center gap-2 px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 group
                      {{ request()->routeIs('registration_copy') ? 'bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:text-indigo-700 hover:bg-indigo-50/70' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('registration_copy') ? 'text-indigo-500' : 'text-gray-400 group-hover:text-indigo-500' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                ID Card
                @if(request()->routeIs('registration_copy'))
                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gradient-to-r from-indigo-500 to-blue-500 rounded-full hidden lg:block"></span>
                @endif
            </a>

            {{-- Events (BR & Admin only) --}}
            @if($navUser->br_status == 1 || $navUser->br_status == 2)
            <a href="{{ route('member_events') }}"
               class="relative flex items-center gap-2 px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 group
                      {{ request()->routeIs('member_events') ? 'bg-emerald-50 text-emerald-700 shadow-sm shadow-emerald-100' : 'text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50/70' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('member_events') ? 'text-emerald-500' : 'text-emerald-400 group-hover:text-emerald-500' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Events
                @if(request()->routeIs('member_events'))
                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full hidden lg:block"></span>
                @endif
            </a>

            {{-- Bulk Registration (BR & Admin only) --}}
            <a href="{{ route('bulk_event_registration') }}"
               class="relative flex items-center gap-2 px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 group
                      {{ request()->routeIs('bulk_event_registration') ? 'bg-pink-50 text-pink-700 shadow-sm shadow-pink-100' : 'text-pink-600 hover:text-pink-800 hover:bg-pink-50/70' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('bulk_event_registration') ? 'text-pink-500' : 'text-pink-400 group-hover:text-pink-500' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Bulk Reg.
                @if(request()->routeIs('bulk_event_registration'))
                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gradient-to-r from-pink-500 to-rose-500 rounded-full hidden lg:block"></span>
                @endif
            </a>
            @endif

            {{-- BR Panel (conditional) --}}
            @if($navUser->br_status != NULL)
            <a href="{{ route('br_panel') }}"
               class="relative flex items-center gap-2 px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 group
                      {{ request()->routeIs('br_panel') ? 'bg-amber-50 text-amber-700 shadow-sm shadow-amber-100' : 'text-amber-600 hover:text-amber-800 hover:bg-amber-50/70' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('br_panel') ? 'text-amber-500' : 'text-amber-400 group-hover:text-amber-500' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/></svg>
                BR Panel
                @if(request()->routeIs('br_panel'))
                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gradient-to-r from-amber-400 to-orange-400 rounded-full hidden lg:block"></span>
                @endif
            </a>
            @endif

            {{-- Admin Panel (conditional) --}}
            @if($navUser->br_status == 2)
            <a href="{{ route('manage_member_view') }}"
               class="relative flex items-center gap-2 px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 group
                      {{ request()->routeIs('manage_member_view') ? 'bg-purple-50 text-purple-700 shadow-sm shadow-purple-100' : 'text-purple-600 hover:text-purple-800 hover:bg-purple-50/70' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('manage_member_view') ? 'text-purple-500' : 'text-purple-400 group-hover:text-purple-500' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Admin Panel
                @if(request()->routeIs('manage_member_view'))
                <span class="absolute bottom-0 left-3 right-3 h-0.5 bg-gradient-to-r from-purple-500 to-violet-500 rounded-full hidden lg:block"></span>
                @endif
            </a>
            @endif

            {{-- CSR Donation — Right aligned gradient button --}}
            <div class="lg:ml-auto mt-2 lg:mt-0">
                <a href="{{ route('sghs_donation') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-white rounded-xl
                          bg-gradient-to-r from-emerald-500 via-green-500 to-teal-500
                          shadow-md shadow-green-500/25
                          hover:shadow-lg hover:shadow-green-500/30 hover:-translate-y-0.5
                          active:translate-y-0
                          transition-all duration-300 ease-out group">
                    <svg class="w-4 h-4 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    EX-SGHS CSR
                </a>
            </div>
        </div>
    </div>
</div>
@endif
