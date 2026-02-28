<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: window.innerWidth >= 1024 }" @resize.window="sidebarOpen = window.innerWidth >= 1024">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield("title", "EX-SGHS Admin") | EX-SGHS Administration</title>
    <link rel="icon" type="image/png" href="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/screenshot-41667242655.png">

    {{-- Vite compiled CSS + JS --}}
    @vite(["resources/css/app.css", "resources/js/app.js"])

    {{-- DataTables --}}
    <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css" rel="stylesheet">

    @stack("header")
</head>
<body class="bg-gray-100 font-sans antialiased">

    {{-- ======= SIDEBAR ======= --}}
    <div x-cloak :class="sidebarOpen ? "translate-x-0" : "-translate-x-full""
         class="fixed inset-y-0 left-0 z-50 w-64 bg-primary-900 flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0">

        {{-- Logo --}}
        <div class="flex items-center justify-between h-16 px-4 bg-primary-950 flex-shrink-0">
            <a href="{{ route("dashboard_index") }}" class="flex items-center gap-2">
                <img src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/logo-png1667227905.png"
                     alt="EX-SGHS" class="h-8 w-auto">
                <span class="text-white font-bold text-sm leading-tight">EX-SGHS<br><span class="text-primary-300 text-xs font-normal">Administration</span></span>
            </a>
            <button @click="sidebarOpen = false" class="text-primary-300 hover:text-white lg:hidden">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 scrollbar-hide">

            <p class="px-3 mb-2 text-xs font-semibold text-primary-400 uppercase tracking-wider">Main</p>

            <a href="{{ route("dashboard_index") }}"
               class="{{ request()->routeIs("dashboard_index") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <p class="px-3 mt-4 mb-2 text-xs font-semibold text-primary-400 uppercase tracking-wider">Members</p>

            <a href="{{ route("registration_report") }}"
               class="{{ request()->routeIs("registration_report") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Registration Report
            </a>

            <a href="{{ route("student_detail") }}"
               class="{{ request()->routeIs("student_detail") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                BR Selection
            </a>

            <a href="{{ route("manage_member") }}"
               class="{{ request()->routeIs("manage_member") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Manage Members
            </a>

            <p class="px-3 mt-4 mb-2 text-xs font-semibold text-primary-400 uppercase tracking-wider">Finance</p>

            <a href="{{ route("donation_report") }}"
               class="{{ request()->routeIs("donation_report") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Donation Report
            </a>

            <p class="px-3 mt-4 mb-2 text-xs font-semibold text-primary-400 uppercase tracking-wider">Other</p>

            <a href="{{ route("teachers_info") }}"
               class="{{ request()->routeIs("teachers_info") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                Teacher's Information
            </a>

            <a href="{{ route("user_info") }}"
               class="{{ request()->routeIs("user_info") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Manage Users
            </a>

            <p class="px-3 mt-4 mb-2 text-xs font-semibold text-primary-400 uppercase tracking-wider">ID Card</p>

            <a href="{{ route("idcard.view") }}"
               class="{{ request()->routeIs("idcard.view") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                ID Card Generator
            </a>

            <a href="{{ route("idcard.search") }}"
               class="{{ request()->routeIs("idcard.search") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Search ID Card
            </a>

            <p class="px-3 mt-4 mb-2 text-xs font-semibold text-primary-400 uppercase tracking-wider">Events</p>

            <a href="{{ route("event.view") }}"
               class="{{ request()->routeIs("event.view") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Events
            </a>

            <a href="{{ route("event.report.view") }}"
               class="{{ request()->routeIs("event.report.view") ? "sidebar-link-active" : "sidebar-link-inactive" }} flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Event Report
            </a>

        </nav>

        {{-- Sidebar Footer --}}
        <div class="p-4 border-t border-primary-800 flex-shrink-0">
            <p class="text-xs text-primary-400 text-center">EX-SGHS &copy; {{ date("Y") }}</p>
        </div>
    </div>

    {{-- ======= SIDEBAR OVERLAY (mobile) ======= --}}
    <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden transition-opacity duration-300"></div>

    {{-- ======= MAIN AREA ======= --}}
    <div :class="sidebarOpen ? "lg:pl-64" : """ class="min-h-screen flex flex-col transition-all duration-300 ease-in-out">

        {{-- TOP NAVBAR --}}
        <header class="sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6">

                {{-- Left: Hamburger --}}
                <div class="flex items-center gap-3">
                            class="text-gray-500 hover:text-gray-700 hover:bg-gray-100 p-2 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="hidden sm:block">
                        <h1 class="text-base font-semibold text-gray-800">@yield("title", "Dashboard")</h1>
                    </div>
                </div>

                {{-- Right: user menu --}}
                <div class="flex items-center gap-2">
                    <div x-data="{ open: false }" class="relative">
                                class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <span class="w-7 h-7 rounded-full bg-primary-600 text-white flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr(session("Userlog", "A"), 0, 1)) }}
                            </span>
                            <span class="hidden sm:block font-medium">{{ session("Userlog", "Admin") }}</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-cloak x-show="open" @click.outside="open = false"
                             x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                            <a href="{{ route("dashboard_index") }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                Dashboard
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <form action="{{ route("logout") }}" method="POST">
                                @csrf
                                <button type="submit" class="flex items-center gap-2 w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <main class="flex-1 p-4 sm:p-6">

            {{-- Flash Messages --}}
            @if(session("success"))
                <div class="alert-success mb-4" x-data="{ show: true }" x-show="show">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="flex-1">{{ session("success") }}</span>
                    <button @click="show = false" class="ml-auto text-green-600 hover:text-green-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
            @if(session("error"))
                <div class="alert-error mb-4" x-data="{ show: true }" x-show="show">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="flex-1">{{ session("error") }}</span>
                    <button @click="show = false" class="ml-auto text-red-600 hover:text-red-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @yield("content")

        </main>

        {{-- FOOTER --}}
        <footer class="bg-white border-t border-gray-200 py-4 px-6 text-center text-xs text-gray-500">
            All Rights Reserved &copy; {{ date("Y") }} EX-SGHS &mdash; Designed &amp; Developed by
            <a href="https://metasoftinfo.com/" class="text-primary-600 hover:underline">Metasoft Info</a>
        </footer>
    </div>

    {{-- Scripts --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script>
        $(document).ready(function () {
            if ($("#dataTable").length) {
                $("#dataTable").DataTable({
                    dom: "Bfrtip",
                    buttons: ["copy", "csv", "excel", "pdf", "print"]
                });
            }
        });
    </script>
    @stack("footer")
</body>
</html>
