@php
$navUser = isset($loggeduserinfo) ? $loggeduserinfo : (isset($loginginfo) ? $loginginfo : null);
@endphp
@if($navUser)
<div class="sticky top-16 z-40 border-b border-gray-200/60 shadow-sm bg-white/95 backdrop-blur-md"
     x-data="{ navOpen: false, dropdownOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Mobile toggle --}}
        <div class="flex items-center justify-between py-2.5 lg:hidden">
            <span class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-indigo-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                {{ Str::limit($navUser->FullName, 15) }}
            </span>
            <button @click="navOpen = !navOpen"
                    class="p-2 rounded-lg hover:bg-gray-100 text-gray-500 transition-colors">
                <svg x-show="!navOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-cloak x-show="navOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Desktop Nav --}}
        <div class="hidden lg:flex lg:items-center lg:justify-between lg:py-1.5">
            {{-- Left Section: Main Navigation --}}
            <div class="flex items-center gap-0.5">
                {{-- Profile --}}
                <a href="{{ route('user_dashboard') }}"
                   class="px-3 py-2 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('user_dashboard') ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                    Profile
                </a>

                {{-- Batchmates --}}
                <a href="{{ route('batchmates') }}"
                   class="px-3 py-2 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('batchmates') ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                    Batchmates
                </a>

                {{-- Members Dropdown --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false"
                            class="flex items-center gap-1 px-3 py-2 text-xs font-medium rounded-lg transition-colors text-gray-600 hover:bg-gray-100">
                        Directory
                        <svg class="w-3 h-3" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-cloak x-transition
                         class="absolute left-0 mt-1 w-40 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                        <a href="{{ route('member_list') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-gray-50">All Members</a>
                        <a href="{{ route('admin_list') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-gray-50">Admins</a>
                        <a href="{{ route('br_list') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-gray-50">BR List</a>
                    </div>
                </div>

                {{-- ID Card --}}
                <a href="{{ route('registration_copy') }}"
                   class="px-3 py-2 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('registration_copy') ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                    ID Card
                </a>

                @if($navUser->br_status == 1 || $navUser->br_status == 2)
                {{-- Events Dropdown --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false"
                            class="flex items-center gap-1 px-3 py-2 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('member_events') || request()->routeIs('bulk_event_registration') ? 'bg-emerald-100 text-emerald-700' : 'text-emerald-600 hover:bg-emerald-50' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Events
                        <svg class="w-3 h-3" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-cloak x-transition
                         class="absolute left-0 mt-1 w-44 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                        <a href="{{ route('member_events') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-gray-50">Event Registrations</a>
                        <a href="{{ route('bulk_event_registration') }}" class="block px-4 py-2 text-xs text-emerald-600 hover:bg-emerald-50 font-medium">
                            <span class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Bulk Registration
                            </span>
                        </a>
                    </div>
                </div>
                @endif

                @if($navUser->br_status != NULL)
                {{-- BR Panel --}}
                <a href="{{ route('br_panel') }}"
                   class="px-3 py-2 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('br_panel') ? 'bg-amber-100 text-amber-700' : 'text-amber-600 hover:bg-amber-50' }}">
                    BR Panel
                </a>
                @endif

                @if($navUser->br_status == 2)
                <a href="{{ route('manage_member_view') }}"
                   class="px-3 py-2 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('manage_member_view') ? 'bg-purple-100 text-purple-700' : 'text-purple-600 hover:bg-purple-50' }}">
                    Admin
                </a>
                @endif
            </div>

            {{-- Right Section: CSR Button --}}
            <a href="{{ route('sghs_donation') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white rounded-lg bg-gradient-to-r from-emerald-500 to-teal-500 shadow-md hover:shadow-lg transition-all">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                CSR Donate
            </a>
        </div>

        {{-- Mobile Nav --}}
        <div x-show="navOpen" x-cloak x-transition
             class="lg:hidden pb-3 space-y-1">
            
            <a href="{{ route('user_dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('user_dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span class="text-sm font-medium">Profile</span>
            </a>

            <a href="{{ route('batchmates') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('batchmates') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="text-sm font-medium">Batchmates</span>
            </a>

            <a href="{{ route('member_list') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('member_list') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span class="text-sm font-medium">All Members</span>
            </a>

            <a href="{{ route('registration_copy') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('registration_copy') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                <span class="text-sm font-medium">ID Card</span>
            </a>

            @if($navUser->br_status == 1 || $navUser->br_status == 2)
            <div class="border-t border-gray-100 pt-2 mt-2">
                <p class="px-3 py-1 text-xs font-semibold text-gray-400 uppercase">Events</p>
                <a href="{{ route('member_events') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('member_events') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="text-sm font-medium">Event Registrations</span>
                </a>
                <a href="{{ route('bulk_event_registration') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('bulk_event_registration') ? 'bg-emerald-50 text-emerald-700' : 'text-emerald-600 hover:bg-emerald-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="text-sm font-medium">Bulk Registration</span>
                </a>
            </div>
            @endif

            @if($navUser->br_status != NULL)
            <div class="border-t border-gray-100 pt-2 mt-2">
                <p class="px-3 py-1 text-xs font-semibold text-gray-400 uppercase">Management</p>
                <a href="{{ route('br_panel') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('br_panel') ? 'bg-amber-50 text-amber-700' : 'text-amber-600 hover:bg-amber-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/></svg>
                    <span class="text-sm font-medium">BR Panel</span>
                </a>
                @if($navUser->br_status == 2)
                <a href="{{ route('manage_member_view') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('manage_member_view') ? 'bg-purple-50 text-purple-700' : 'text-purple-600 hover:bg-purple-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="text-sm font-medium">Admin Panel</span>
                </a>
                @endif
            </div>
            @endif

            <div class="border-t border-gray-100 pt-3 mt-2">
                <a href="{{ route('sghs_donation') }}"
                   class="flex items-center justify-center gap-2 px-4 py-3 text-sm font-bold text-white rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    CSR Donate
                </a>
            </div>
        </div>
    </div>
</div>
@endif
