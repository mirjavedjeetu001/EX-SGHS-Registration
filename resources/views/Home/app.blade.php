<!DOCTYPE html>
<html lang="en" x-data="{ mobileMenuOpen: false }">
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
    <link rel="shortcut icon" type="image/x-icon" href="https://ex-students-sghs.org/Uploads/Banner/1704208549.png">
    <title>@yield('title', 'EX-SGHS') | EX-Students' Association of SGHS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('header')
</head>
<body class="bg-gray-50 font-sans antialiased">

    {{-- ======= TOP NAVBAR ======= --}}
    <header class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="flex items-center gap-3 flex-shrink-0">
                    <img src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/logo-png1667227905.png"
                         alt="EX-SGHS" class="h-9 w-auto">
                    <div class="hidden sm:block leading-tight">
                        <p class="text-sm font-bold text-gray-900">EX-SGHS</p>
                        <p class="text-xs text-gray-500">Alumni Association</p>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden lg:flex items-center gap-1">
                    <a href="{{ url('/') }}"
                       class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->is('/') ? 'text-primary-700 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        Home
                    </a>
                    <a href="{{ route('events') }}"
                       class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('events') ? 'text-primary-700 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        Events
                    </a>
                    <a href="{{ route('batchwise_chart') }}"
                       class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('batchwise_chart') ? 'text-primary-700 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        Batchwise
                    </a>
                    <a href="{{ route('public_br') }}"
                       class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('public_br') ? 'text-primary-700 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        BR List
                    </a>
                    <a href="{{ route('public_teacher') }}"
                       class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('public_teacher') ? 'text-primary-700 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        Teachers
                    </a>
                    <a href="{{ route('public_admin') }}"
                       class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('public_admin') ? 'text-primary-700 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        Admin List
                    </a>
                    <a href="{{ route('donation_form') }}"
                       class="px-3 py-2 text-sm font-medium rounded-lg transition-colors text-gray-600 hover:text-gray-900 hover:bg-gray-100">
                        Donate
                    </a>
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-2">
                    {{-- Membership Form --}}
                    <a href="{{ route('data_entry') }}"
                       class="hidden sm:inline-flex btn-secondary btn-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Join
                    </a>

                    {{-- Login/Profile --}}
                    @if(session()->has('Userlog'))
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" @keydown.escape="open = false"
                                    class="flex items-center gap-1.5 btn-primary btn-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span>{{ session('UserlogName', 'Profile') }}</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-cloak x-show="open" @click.outside="open = false"
                                 x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                                <a href="{{ route('user_dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    My Dashboard
                                </a>
                                <a href="{{ route('edit_profile') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Edit Profile
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <a href="{{ route('user_logout') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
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
                            class="lg:hidden p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg">
                        <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-cloak x-show="mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

            </div>

            {{-- Mobile Menu --}}
            <div x-cloak x-show="mobileMenuOpen" @click.outside="mobileMenuOpen = false"
                 x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                 class="lg:hidden border-t border-gray-100 py-3 space-y-1">
                <a href="{{ url('/') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg">Home</a>
                <a href="{{ route('events') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg">Events</a>
                <a href="{{ route('batchwise_chart') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg">Batchwise Chart</a>
                <a href="{{ route('public_br') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg">BR List</a>
                <a href="{{ route('public_teacher') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg">Teachers</a>
                <a href="{{ route('public_admin') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg">Admin List</a>
                <a href="{{ route('donation_form') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg">Donate</a>
                <div class="border-t border-gray-100 pt-3 flex gap-2">
                    <a href="{{ route('data_entry') }}" class="btn-secondary btn-sm flex-1 justify-center">Join / Register</a>
                    @if(!session()->has('Userlog'))
                        <a href="{{ route('member_login') }}" class="btn-primary btn-sm flex-1 justify-center">Login</a>
                    @endif
                </div>
            </div>
        </nav>
    </header>

    {{-- ======= MAIN CONTENT ======= --}}
    <main>
        @yield('content')
    </main>

    {{-- ======= FOOTER ======= --}}
    <footer class="bg-primary-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- Brand --}}
                <div>
                    <img src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/logo-png1667227905.png"
                         alt="EX-SGHS" class="h-10 w-auto mb-3">
                    <p class="text-sm font-semibold text-white mb-1">EX-SGHS</p>
                    <p class="text-xs text-primary-300 mb-4">Ex-Students' Association of Satkhira Govt. High School</p>
                    <p class="text-xs text-primary-400">A non-profit organisation dedicated to members, families, and SGHS. United forever.</p>
                </div>

                {{-- Links --}}
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ url('/') }}" class="text-xs text-primary-300 hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ route('events') }}" class="text-xs text-primary-300 hover:text-white transition-colors">Events</a></li>
                        <li><a href="{{ route('public_br') }}" class="text-xs text-primary-300 hover:text-white transition-colors">BR List</a></li>
                        <li><a href="{{ route('public_teacher') }}" class="text-xs text-primary-300 hover:text-white transition-colors">Teachers</a></li>
                        <li><a href="{{ route('batchwise_chart') }}" class="text-xs text-primary-300 hover:text-white transition-colors">Batchwise Chart</a></li>
                        <li><a href="{{ route('donation_form') }}" class="text-xs text-primary-300 hover:text-white transition-colors">Donate</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Contact</h4>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-xs text-primary-300">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:+8801811480222" class="hover:text-white">01811480222</a>
                        </li>
                        <li class="flex items-center gap-2 text-xs text-primary-300">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:exstudents.sghs@gmail.com" class="hover:text-white">exstudents.sghs@gmail.com</a>
                        </li>
                        <li class="flex items-center gap-2 text-xs text-primary-300">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <a href="https://ex-students-sghs.org" target="_blank" class="hover:text-white">Main Website</a>
                        </li>
                        <li class="flex items-center gap-2 text-xs text-primary-300">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <a href="https://www.facebook.com/exstudentsghs" target="_blank" class="hover:text-white">Facebook Page</a>
                        </li>
                    </ul>
                    <div class="mt-4">
                        <a href="{{ route('data_entry') }}" class="btn-primary btn-sm w-full justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            Membership Registration
                        </a>
                    </div>
                </div>

            </div>

            <div class="border-t border-primary-800 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-primary-400">&copy; {{ date('Y') }} EX-SGHS. All rights reserved.</p>
                <div class="flex items-center gap-4 text-xs text-primary-400">
                    <a href="https://ex-students-sghs.org/terms-and-condition" class="hover:text-white">Terms & Conditions</a>
                    <a href="https://ex-students-sghs.org/contact_us" class="hover:text-white">Contact Us</a>
                    <a href="https://ex-students-sghs.org/about_us" class="hover:text-white">About Us</a>
                </div>
                <p class="text-xs text-primary-500">Developed by <a href="https://metasoftinfo.com/" class="hover:text-white">Metasoft Info</a></p>
            </div>
        </div>
    </footer>

    @stack('footer')
</body>
</html>
