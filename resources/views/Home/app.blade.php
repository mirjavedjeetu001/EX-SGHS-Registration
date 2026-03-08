<!DOCTYPE html>
<html lang="en" x-data="{ mobileMenuOpen: false, showScrollTop: false }" @scroll.window="showScrollTop = (window.scrollY > 400)">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="EX-SGHS - Ex-Students' Association of Satkhira Govt. High School">
    <meta name="keywords" content="EX-SGHS, Satkhira Govt High School, ex-students, alumni">
    <meta name="robots" content="index,follow">
    <meta property="og:title" content="EX-SGHS">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://reg.ex-students-sghs.org/">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('Uploads/Banner/1704208549.png') }}">
    <title>@yield('title', 'EX-SGHS') | EX-Students' Association of SGHS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('header')

    <style>
        /* Preloader */
        #page-preloader{position:fixed;inset:0;z-index:9999;background:rgba(255,255,255,.97);display:flex;align-items:center;justify-content:center;transition:opacity .5s cubic-bezier(.4,0,.2,1)}
        #page-preloader.loaded{opacity:0;pointer-events:none}
        .preloader-spinner{width:48px;height:48px;border:3px solid #e5e7eb;border-top-color:#2563eb;border-radius:50%;animation:spin .65s linear infinite}
        @keyframes spin{to{transform:rotate(360deg)}}
        
        /* Prevent FOUC - hide content until loaded */
        [x-cloak]{display:none!important}
        .page-content{opacity:1;transition:opacity .3s ease-out}

        /* Nav link animated underline */
        .nav-link-premium{position:relative}
        .nav-link-premium::after{content:'';position:absolute;bottom:4px;left:50%;width:0;height:2px;background:linear-gradient(90deg,#2563eb,#60a5fa);border-radius:999px;transition:all .3s cubic-bezier(.4,0,.2,1);transform:translateX(-50%)}
        .nav-link-premium:hover::after,.nav-link-premium.active::after{width:60%}

        /* Mobile menu slide-in from right */
        .mobile-menu-enter{transform:translateX(100%);opacity:0}
        .mobile-menu-enter-active{transform:translateX(0);opacity:1}
        .mobile-menu-leave{transform:translateX(0);opacity:1}
        .mobile-menu-leave-active{transform:translateX(100%);opacity:0}

        /* Smooth gradient shift on footer */
        .footer-gradient{background:linear-gradient(135deg,#172554 0%,#1e3a8a 40%,#1e40af 100%)}

        /* Scroll-to-top pulse */
        .scroll-top-btn{transition:all .3s cubic-bezier(.4,0,.2,1)}
        .scroll-top-btn:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(37,99,235,.35)}
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">
    {{-- Preloader --}}
    <div id="page-preloader">
        <div class="preloader-spinner"></div>
    </div>
    <script>window.addEventListener('load',function(){document.getElementById('page-preloader').classList.add('loaded');setTimeout(function(){document.getElementById('page-preloader').style.display='none'},500)});</script>

    {{-- ======= TOP NAVBAR — Glass Morphism ======= --}}
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-lg border-b border-gray-200/60 shadow-sm transition-all duration-300">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo — dark pill --}}
                <a href="{{ url('/') }}" class="flex items-center gap-3 flex-shrink-0 group">
                    <span class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-primary-900 shadow-md shadow-primary-900/30 group-hover:shadow-lg group-hover:shadow-primary-900/40 transition-all duration-300">
                        <img loading="lazy" src="{{ asset('Uploads/Banner/1704208549.png') }}"
                             alt="EX-SGHS" class="h-8 w-8 object-contain">
                    </span>
                    <div class="hidden sm:block leading-tight">
                        <p class="text-sm font-bold text-gray-900 tracking-tight">EX-SGHS</p>
                        <p class="text-[10px] text-gray-500 font-medium leading-tight">Ex-Students' Association<br>of Satkhira Govt. High School</p>
                    </div>
                </a>

                {{-- Desktop Navigation — animated underline links --}}
                <div class="hidden lg:flex items-center gap-0.5">
                    <a href="{{ url('/') }}"
                       class="nav-link-premium px-3.5 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->is('/') ? 'active text-primary-700 bg-primary-50/70' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                        Home
                    </a>
                    @if(session()->has('Userlog'))
                    <a href="{{ route('user_dashboard') }}"
                       class="nav-link-premium px-3.5 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('user_dashboard') ? 'active text-primary-700 bg-primary-50/70' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                        Dashboard
                    </a>
                    @endif
                    <a href="{{ route('events') }}"
                       class="nav-link-premium px-3.5 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('events') ? 'active text-primary-700 bg-primary-50/70' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                        Events
                    </a>
                    <a href="{{ route('batchwise_chart') }}"
                       class="nav-link-premium px-3.5 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('batchwise_chart') ? 'active text-primary-700 bg-primary-50/70' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                        Batchwise
                    </a>
                    <a href="{{ route('public_br') }}"
                       class="nav-link-premium px-3.5 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('public_br') ? 'active text-primary-700 bg-primary-50/70' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                        BR Panel
                    </a>
                    <a href="{{ route('public_teacher') }}"
                       class="nav-link-premium px-3.5 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('public_teacher') ? 'active text-primary-700 bg-primary-50/70' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                        Teachers
                    </a>
                    <a href="{{ route('public_admin') }}"
                       class="nav-link-premium px-3.5 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('public_admin') ? 'active text-primary-700 bg-primary-50/70' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                        Admin Panel
                    </a>
                    <a href="{{ route('donation_form') }}"
                       class="nav-link-premium px-3.5 py-2 text-sm font-medium rounded-lg transition-all duration-200 text-gray-600 hover:text-gray-900 hover:bg-gray-50">
                        Donate
                    </a>
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-2.5">
                    @php
                        $navLoggedUser = session()->has('Userlog') ? \App\Models\students::find(session('Userlog')) : null;
                    @endphp
                    
                    {{-- Register CTA — only for non-logged in users --}}
                    @if(!session()->has('Userlog'))
                    <a href="{{ route('data_entry') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white rounded-xl
                              bg-gradient-to-r from-primary-600 to-primary-500
                              shadow-md shadow-primary-500/30 hover:shadow-lg hover:shadow-primary-500/40
                              hover:-translate-y-0.5 active:translate-y-0
                              transition-all duration-200 ease-out animate-pulse-glow">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        Register
                    </a>
                    @endif

                    {{-- Login / Profile --}}
                    @if(session()->has('Userlog'))
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" @keydown.escape="open = false"
                                    class="flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 rounded-full shadow-md shadow-primary-500/30 hover:shadow-lg transition-all duration-200">
                                @if($navLoggedUser && $navLoggedUser->FilePath)
                                    <img src="{{ asset('Uploads/' . $navLoggedUser->FilePath) }}" alt="Profile" class="w-7 h-7 rounded-full object-cover border-2 border-white/30">
                                @else
                                    <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center border-2 border-white/30">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                @endif
                                <span class="text-white text-sm font-semibold hidden sm:inline">{{ session('UserlogName', 'Profile') }}</span>
                                <svg class="w-3 h-3 text-white/80 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-cloak x-show="open" @click.outside="open = false"
                                 x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95 -translate-y-1" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                                 class="absolute right-0 mt-2.5 w-52 bg-white/95 backdrop-blur-xl rounded-2xl shadow-xl shadow-black/10 border border-gray-100/80 py-1.5 z-50">
                                <a href="{{ route('user_dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-lg mx-1.5 transition-colors duration-150">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    My Dashboard
                                </a>
                                <a href="{{ route('user_dashboard') }}#edit-profile" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-lg mx-1.5 transition-colors duration-150">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Edit Profile
                                </a>
                                <div class="border-t border-gray-100 my-1.5 mx-3"></div>
                                <a href="{{ route('user_logout') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 rounded-lg mx-1.5 transition-colors duration-150">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Sign Out
                                </a>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('member_login') }}" class="btn-primary btn-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            Login
                        </a>
                    @endif

                    {{-- Mobile hamburger --}}
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                            class="lg:hidden p-2 text-gray-500 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all duration-200">
                        <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-cloak x-show="mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

            </div>
        </nav>

        {{-- Mobile Menu — Slide-in panel from right with glass bg --}}
        <div x-cloak x-show="mobileMenuOpen"
             class="lg:hidden fixed inset-0 z-40" style="top:64px">
            {{-- Backdrop --}}
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 @click="mobileMenuOpen = false"
                 class="absolute inset-0 bg-black/20 backdrop-blur-sm"></div>
            {{-- Panel --}}
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                 class="absolute right-0 top-0 h-[calc(100vh-64px)] w-72 bg-white/95 backdrop-blur-xl shadow-2xl border-l border-gray-200/50">
                <div class="p-5 space-y-1 overflow-y-auto h-full">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 px-3.5 py-3 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-xl transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Home
                    </a>
                    @if(session()->has('Userlog'))
                    <a href="{{ route('user_dashboard') }}" class="flex items-center gap-3 px-3.5 py-3 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-xl transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                        Dashboard
                    </a>
                    @endif
                    <a href="{{ route('events') }}" class="flex items-center gap-3 px-3.5 py-3 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-xl transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Events
                    </a>
                    <a href="{{ route('batchwise_chart') }}" class="flex items-center gap-3 px-3.5 py-3 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-xl transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Batchwise Chart
                    </a>
                    <a href="{{ route('public_br') }}" class="flex items-center gap-3 px-3.5 py-3 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-xl transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        BR Panel
                    </a>
                    <a href="{{ route('public_teacher') }}" class="flex items-center gap-3 px-3.5 py-3 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-xl transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Teachers
                    </a>
                    <a href="{{ route('public_admin') }}" class="flex items-center gap-3 px-3.5 py-3 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-xl transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Admin Panel
                    </a>
                    <a href="{{ route('donation_form') }}" class="flex items-center gap-3 px-3.5 py-3 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-xl transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        Donate
                    </a>

                    <div class="border-t border-gray-200/60 pt-4 mt-4 space-y-2">
                        @if(session()->has('Userlog'))
                            {{-- Logged in user profile card in mobile menu --}}
                            <div class="flex items-center gap-3 p-3 bg-gradient-to-r from-primary-50 to-blue-50 rounded-xl mb-3">
                                @if($navLoggedUser && $navLoggedUser->FilePath)
                                    <img src="{{ asset('Uploads/' . $navLoggedUser->FilePath) }}" alt="Profile" class="w-12 h-12 rounded-full object-cover border-2 border-primary-200 shadow-md">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center border-2 border-primary-200">
                                        <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-800 truncate">{{ session('UserlogName', 'Member') }}</p>
                                    <p class="text-xs text-gray-500">Batch {{ $navLoggedUser->Batch ?? '' }}</p>
                                </div>
                            </div>
                            <a href="{{ route('user_dashboard') }}"
                               class="flex items-center justify-center gap-2 w-full px-4 py-2.5 text-sm font-bold text-white rounded-xl
                                      bg-gradient-to-r from-primary-600 to-primary-500 shadow-md shadow-primary-500/25
                                      hover:shadow-lg transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                My Dashboard
                            </a>
                            <a href="{{ route('user_logout') }}" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Sign Out
                            </a>
                        @else
                            <a href="{{ route('data_entry') }}"
                               class="flex items-center justify-center gap-2 w-full px-4 py-2.5 text-sm font-bold text-white rounded-xl
                                      bg-gradient-to-r from-primary-600 to-primary-500 shadow-md shadow-primary-500/25
                                      hover:shadow-lg transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                Join / Register
                            </a>
                            <a href="{{ route('member_login') }}" class="btn-primary btn-sm w-full justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                Login
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- ======= MAIN CONTENT ======= --}}
    <main class="min-h-[60vh]">
        @yield('content')
    </main>

    {{-- ======= WAVE DIVIDER — between content & footer ======= --}}
    <div class="relative -mb-1">
        <svg class="w-full h-16 sm:h-24" viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0 40C240 80 480 0 720 40C960 80 1200 0 1440 40V100H0V40Z" fill="#172554"/>
            <path d="M0 60C360 20 720 90 1080 50C1260 30 1380 60 1440 70V100H0V60Z" fill="#1e3a8a" fill-opacity="0.6"/>
        </svg>
    </div>

    {{-- ======= FOOTER — Premium gradient ======= --}}
    <footer class="footer-gradient text-white relative overflow-hidden">
        {{-- Decorative circles --}}
        <div class="absolute top-0 left-0 w-96 h-96 bg-white/[0.03] rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-white/[0.02] rounded-full translate-x-1/3 translate-y-1/3"></div>
        <div class="absolute top-1/2 right-1/4 w-40 h-40 bg-white/[0.02] rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                {{-- Brand Column --}}
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="inline-flex items-center justify-center h-13 w-13 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 shadow-lg shadow-black/10">
                            <img loading="lazy" src="{{ asset('Uploads/Banner/1704208549.png') }}"
                                 alt="EX-SGHS" class="h-10 w-10 object-contain">
                        </span>
                        <div>
                            <p class="text-lg font-bold text-white tracking-tight">EX-SGHS</p>
                            <p class="text-[11px] text-primary-300 font-medium">Since Establishment</p>
                        </div>
                    </div>
                    <p class="text-sm text-primary-200/90 mb-4 leading-relaxed">Ex-Students' Association of Satkhira Govt. High School</p>
                    <p class="text-xs text-primary-400 leading-relaxed mb-6">A non-profit organisation dedicated to members, families, and SGHS. United forever in service of education and community.</p>

                    {{-- Social —  Facebook --}}
                    <div class="flex items-center gap-3">
                        <a href="https://www.facebook.com/exstudentsghs" target="_blank"
                           class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-primary-200 hover:text-white transition-all duration-200 backdrop-blur-sm">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="https://ex-students-sghs.org" target="_blank"
                           class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-primary-200 hover:text-white transition-all duration-200 backdrop-blur-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Quick Links Column --}}
                <div>
                    <h4 class="text-sm font-bold text-white mb-5 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-8 h-0.5 bg-gradient-to-r from-primary-400 to-transparent rounded-full"></span>
                        Quick Links
                    </h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/') }}" class="group flex items-center gap-2 text-sm text-primary-300 hover:text-white transition-all duration-200"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 group-hover:bg-primary-300 transition-colors"></span> Home</a></li>
                        @if(session()->has('Userlog'))
                        <li><a href="{{ route('user_dashboard') }}" class="group flex items-center gap-2 text-sm text-primary-300 hover:text-white transition-all duration-200"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 group-hover:bg-primary-300 transition-colors"></span> Dashboard</a></li>
                        @endif
                        <li><a href="{{ route('events') }}" class="group flex items-center gap-2 text-sm text-primary-300 hover:text-white transition-all duration-200"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 group-hover:bg-primary-300 transition-colors"></span> Events</a></li>
                        <li><a href="{{ route('public_br') }}" class="group flex items-center gap-2 text-sm text-primary-300 hover:text-white transition-all duration-200"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 group-hover:bg-primary-300 transition-colors"></span> BR Panel</a></li>
                        <li><a href="{{ route('public_teacher') }}" class="group flex items-center gap-2 text-sm text-primary-300 hover:text-white transition-all duration-200"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 group-hover:bg-primary-300 transition-colors"></span> Teachers</a></li>
                        <li><a href="{{ route('batchwise_chart') }}" class="group flex items-center gap-2 text-sm text-primary-300 hover:text-white transition-all duration-200"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 group-hover:bg-primary-300 transition-colors"></span> Batchwise Chart</a></li>
                        <li><a href="{{ route('donation_form') }}" class="group flex items-center gap-2 text-sm text-primary-300 hover:text-white transition-all duration-200"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 group-hover:bg-primary-300 transition-colors"></span> Donate</a></li>
                    </ul>

                    {{-- Newsletter-style CTA / Profile CTA --}}
                    <div class="mt-8 p-4 rounded-2xl bg-white/[0.07] border border-white/10 backdrop-blur-sm">
                        @if(session()->has('Userlog'))
                            <p class="text-xs font-semibold text-white mb-2">Welcome Back!</p>
                            <p class="text-[11px] text-primary-300 mb-3">Access your dashboard and connect with batchmates.</p>
                            <a href="{{ route('user_dashboard') }}"
                               class="inline-flex items-center justify-center w-full gap-2 px-4 py-2.5 text-xs font-bold text-white rounded-xl
                                      bg-gradient-to-r from-primary-500 to-primary-400
                                      shadow-lg shadow-primary-600/30 hover:shadow-xl hover:shadow-primary-600/40
                                      hover:-translate-y-0.5 transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                My Dashboard
                            </a>
                        @else
                            <p class="text-xs font-semibold text-white mb-2">Join our Ex-Students' Network</p>
                            <p class="text-[11px] text-primary-300 mb-3">Register to connect with fellow ex-students.</p>
                            <a href="{{ route('data_entry') }}"
                               class="inline-flex items-center justify-center w-full gap-2 px-4 py-2.5 text-xs font-bold text-white rounded-xl
                                      bg-gradient-to-r from-primary-500 to-primary-400
                                      shadow-lg shadow-primary-600/30 hover:shadow-xl hover:shadow-primary-600/40
                                      hover:-translate-y-0.5 transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                Membership Registration
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Contact Column --}}
                <div>
                    <h4 class="text-sm font-bold text-white mb-5 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-8 h-0.5 bg-gradient-to-r from-primary-400 to-transparent rounded-full"></span>
                        Contact
                    </h4>
                    <ul class="space-y-3.5">
                        <li>
                            <a href="tel:+8801811480222" class="group flex items-center gap-3 text-sm text-primary-300 hover:text-white transition-all duration-200">
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white/10 group-hover:bg-white/20 transition-colors duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </span>
                                01811480222
                            </a>
                        </li>
                        <li>
                            <a href="mailto:exstudents.sghs@gmail.com" class="group flex items-center gap-3 text-sm text-primary-300 hover:text-white transition-all duration-200">
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white/10 group-hover:bg-white/20 transition-colors duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </span>
                                exstudents.sghs@gmail.com
                            </a>
                        </li>
                        <li>
                            <a href="https://ex-students-sghs.org" target="_blank" class="group flex items-center gap-3 text-sm text-primary-300 hover:text-white transition-all duration-200">
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white/10 group-hover:bg-white/20 transition-colors duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </span>
                                Main Website
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            {{-- Payment Methods — prominent SSLCommerz section --}}
            <div class="border-t border-white/10 mt-10 pt-8">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-5">
                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span class="text-xs text-primary-300 font-semibold uppercase tracking-wider">Secure Payment via</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2.5 border border-white/10">
                            <img loading="lazy" src="{{ asset('assets/img/SSLCommerz-Pay-With-logo-All-Size-01.png') }}" alt="SSLCommerz Payment Methods" class="h-9 opacity-90">
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-2">
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-pink-500/15 border border-pink-400/20 text-pink-300 text-xs font-semibold backdrop-blur-sm">bKash</span>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-orange-500/15 border border-orange-400/20 text-orange-300 text-xs font-semibold backdrop-blur-sm">Nagad</span>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-500/15 border border-blue-400/20 text-blue-300 text-xs font-semibold backdrop-blur-sm">Visa</span>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-yellow-500/15 border border-yellow-400/20 text-yellow-300 text-xs font-semibold backdrop-blur-sm">Mastercard</span>
                    </div>
                </div>
            </div>

            {{-- Copyright --}}
            <div class="border-t border-white/10 mt-8 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-primary-400">&copy; {{ date('Y') }} EX-SGHS. All rights reserved.</p>
                <div class="flex items-center gap-5 text-xs text-primary-400">
                    <a href="{{ route('terms') }}" class="hover:text-white transition-colors duration-200">Terms &amp; Conditions</a>
                    <span class="w-1 h-1 rounded-full bg-primary-600"></span>
                    <a href="{{ route('contact') }}" class="hover:text-white transition-colors duration-200">Contact Us</a>
                    <span class="w-1 h-1 rounded-full bg-primary-600"></span>
                    <a href="{{ route('about') }}" class="hover:text-white transition-colors duration-200">About Us</a>
                </div>
                <p class="text-xs text-primary-500">Developed by <a href="https://metasoftinfo.com/" class="text-primary-400 hover:text-white transition-colors duration-200 font-medium">Metasoft Info</a></p>
            </div>
        </div>
    </footer>

    {{-- ======= SCROLL TO TOP BUTTON ======= --}}
    <button x-cloak x-show="showScrollTop"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 scale-90" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-4 scale-90"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="scroll-top-btn fixed bottom-6 right-6 z-50 inline-flex items-center justify-center w-11 h-11
                   bg-gradient-to-br from-primary-600 to-primary-700 text-white rounded-xl
                   shadow-lg shadow-primary-600/30 hover:shadow-xl
                   focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
            aria-label="Scroll to top">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
    </button>

    {{-- jQuery (required for countdown plugin) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    @stack('footer')
</body>
</html>
