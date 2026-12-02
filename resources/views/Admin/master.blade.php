<!DOCTYPE html>
<html lang="en" x-data="adminLayout()" x-init="init()">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield("title", "EX-SGHS Admin") | EX-SGHS Administration</title>
    <link rel="icon" type="image/png" href="{{ asset('Uploads/Banner/1704208549.png') }}">

    {{-- Vite compiled CSS + JS --}}
    @vite(["resources/css/app.css", "resources/js/app.js"])

    {{-- DataTables --}}
    <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css" rel="stylesheet">

    @stack("header")
    <style>
        [x-cloak] { display: none !important; }
        
        /* Preloader */
        #page-preloader{position:fixed;inset:0;z-index:9999;background:linear-gradient(135deg,#0f172a,#1e293b);display:flex;align-items:center;justify-content:center;transition:opacity .5s cubic-bezier(.4,0,.2,1)}
        #page-preloader.loaded{opacity:0;pointer-events:none}
        .preloader-spinner{width:44px;height:44px;border:3px solid rgba(255,255,255,0.1);border-top-color:#6366f1;border-radius:50%;animation:spin .7s linear infinite}
        @keyframes spin{to{transform:rotate(360deg)}}

        /* Sidebar deep gradient */
        .sidebar-gradient {
            background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 40%, #172554 70%, #0f172a 100%);
        }

        /* Sidebar logo glow */
        .logo-glow {
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.3), 0 0 40px rgba(99, 102, 241, 0.1);
        }

        /* Active indicator bar */
        .sidebar-active-bar {
            position: relative;
        }
        .sidebar-active-bar::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: linear-gradient(to bottom, #818cf8, #6366f1);
            border-radius: 0 4px 4px 0;
            box-shadow: 0 0 8px rgba(99, 102, 241, 0.5);
        }

        /* Section divider */
        .sidebar-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(148, 163, 184, 0.15), transparent);
        }

        /* Scrollbar hide for sidebar */
        .sidebar-scroll::-webkit-scrollbar { width: 0; display: none; }
        .sidebar-scroll { -ms-overflow-style: none; scrollbar-width: none; }

        /* Top navbar glass */
        .navbar-glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
        }

        /* Content area subtle pattern */
        .content-bg {
            background-color: #f8fafc;
            background-image: radial-gradient(circle at 1px 1px, rgba(148, 163, 184, 0.06) 1px, transparent 0);
            background-size: 24px 24px;
        }

        /* User avatar gradient ring */
        .avatar-ring {
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a78bfa);
            padding: 2px;
        }

        /* Footer gradient line */
        .footer-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, #6366f1, #8b5cf6, #6366f1, transparent);
        }

        /* Sidebar link hover glow */
        .sidebar-nav-link {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.05);
        }

        /* Mobile overlay */
        .sidebar-overlay-enter {
            transition: opacity 0.3s ease, backdrop-filter 0.3s ease;
        }
    </style>
</head>
<body class="content-bg font-sans antialiased">
    {{-- Preloader --}}
    <div id="page-preloader">
        <div class="preloader-spinner"></div>
    </div>
    <script>window.addEventListener('load',function(){document.getElementById('page-preloader').classList.add('loaded');setTimeout(function(){document.getElementById('page-preloader').style.display='none'},500)});</script>

    {{-- ======= SIDEBAR ======= --}}
    <div x-cloak :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
         class="fixed inset-y-0 left-0 z-50 w-[270px] sidebar-gradient flex flex-col transition-transform duration-300 ease-in-out shadow-2xl shadow-black/30">

        {{-- Logo Section --}}
        <div class="flex items-center justify-between h-[72px] px-5 flex-shrink-0 border-b border-white/[0.06]">
            <a href="{{ route("dashboard_index") }}" class="flex items-center gap-3 group">
                <span class="inline-flex items-center justify-center h-11 w-11 rounded-xl bg-gradient-to-br from-indigo-500/20 to-purple-600/20 border border-indigo-400/20 logo-glow group-hover:shadow-[0_0_25px_rgba(99,102,241,0.4)] transition-shadow duration-500">
                    <img loading="lazy" src="{{ asset('Uploads/Banner/1704208549.png') }}"
                         alt="EX-SGHS" class="h-8 w-8 object-contain">
                </span>
                <div>
                    <span class="text-white font-bold text-sm tracking-tight block">EX-SGHS</span>
                    <span class="text-indigo-300/70 text-[11px] font-medium tracking-wide">Administration Panel</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition-all duration-200 lg:hidden">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto py-5 px-3 sidebar-scroll">

            {{-- Main Section --}}
            <p class="px-3 mb-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Main</p>

            <a href="{{ route("dashboard_index") }}"
               class="sidebar-nav-link {{ request()->routeIs("dashboard_index") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("dashboard_index") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                Dashboard
            </a>

            {{-- Members Section --}}
            <div class="sidebar-divider my-4 mx-2"></div>
            <p class="px-3 mb-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Members</p>

            <a href="{{ route("registration_report") }}"
               class="sidebar-nav-link {{ request()->routeIs("registration_report") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("registration_report") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                Registration Report
            </a>

            <a href="{{ route("admin.incomplete_registrations") }}"
               class="sidebar-nav-link {{ request()->routeIs("admin.incomplete_registrations") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("admin.incomplete_registrations") ? "bg-amber-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                Incomplete Registrations
            </a>

            <a href="{{ route("student_detail") }}"
               class="sidebar-nav-link {{ request()->routeIs("student_detail") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("student_detail") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                BR Selection
            </a>

            {{-- Finance Section --}}
            <div class="sidebar-divider my-4 mx-2"></div>
            <p class="px-3 mb-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Finance</p>

            <a href="{{ route("donation_report") }}"
               class="sidebar-nav-link {{ request()->routeIs("donation_report") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("donation_report") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                Donation & Sponsorship Report
            </a>

            {{-- Other Section --}}
            <div class="sidebar-divider my-4 mx-2"></div>
            <p class="px-3 mb-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Other</p>

            <a href="{{ route("teachers_info") }}"
               class="sidebar-nav-link {{ request()->routeIs("teachers_info") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("teachers_info") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                </div>
                Teacher's Information
            </a>

            <a href="{{ route("user_info") }}"
               class="sidebar-nav-link {{ request()->routeIs("user_info") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("user_info") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                Manage Users
            </a>

            {{-- ID Card Section --}}
            <div class="sidebar-divider my-4 mx-2"></div>
            <p class="px-3 mb-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">ID Card</p>

            <a href="{{ route("idcard.view") }}"
               class="sidebar-nav-link {{ request()->routeIs("idcard.view") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("idcard.view") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                </div>
                ID Card Generator
            </a>

            <a href="{{ route("idcard.search") }}"
               class="sidebar-nav-link {{ request()->routeIs("idcard.search") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("idcard.search") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                Search ID Card
            </a>

            <a href="{{ route("idcard.report") }}"
               class="sidebar-nav-link {{ request()->routeIs("idcard.report") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("idcard.report") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                ID Card Report
            </a>

            <a href="{{ route("admin.idcard_deliveries.index") }}"
               class="sidebar-nav-link {{ request()->routeIs("admin.idcard_deliveries.*") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("admin.idcard_deliveries.*") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M5 7l1 13h12l1-13M9 7V4h6v3m-5 5v4m4-4v4"/></svg>
                </div>
                Card Delivery
            </a>

            <a href="{{ route("admin.idcard_applications") }}"
               class="sidebar-nav-link {{ request()->routeIs("admin.idcard_applications") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("admin.idcard_applications") ? "bg-amber-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
                <span>Reapply Requests</span>
                @php
                    $pendingReapply = \App\Models\IdCardApplication::where('payment_status', 'paid')->where('application_status', 'pending')->count();
                @endphp
                @if($pendingReapply > 0)
                <span class="ml-auto bg-amber-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $pendingReapply }}</span>
                @endif
            </a>

            {{-- Advertisement Section --}}
            <div class="sidebar-divider my-4 mx-2"></div>
            <p class="px-3 mb-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Website</p>

            <a href="{{ route("advertisement_list") }}"
               class="sidebar-nav-link {{ request()->routeIs("advertisement_list", "advertisement_create", "advertisement_edit") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("advertisement_list", "advertisement_create", "advertisement_edit") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                Advertisements
            </a>

            {{-- Events Section --}}
            <div class="sidebar-divider my-4 mx-2"></div>
            <p class="px-3 mb-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Events</p>

            <a href="{{ route("event.view") }}"
               class="sidebar-nav-link {{ request()->routeIs("event.view") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("event.view") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                Events
            </a>

            <a href="{{ route("event.report.view") }}"
               class="sidebar-nav-link {{ request()->routeIs("event.report.view") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("event.report.view") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                Event Report
            </a>

            <a href="{{ route("event.manual_registration") }}"
               class="sidebar-nav-link {{ request()->routeIs("event.manual_registration*") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("event.manual_registration*") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                Manual Registration
            </a>

            {{-- Settings Section --}}
            <div class="sidebar-divider my-4 mx-2"></div>
            <p class="px-3 mb-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-[0.15em]">Settings</p>

            <a href="{{ route("admin.settings") }}"
               class="sidebar-nav-link {{ request()->routeIs("admin.settings") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("admin.settings") ? "bg-indigo-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                Site Settings
            </a>

            <a href="{{ route("admin.phone_update") }}"
               class="sidebar-nav-link {{ request()->routeIs("admin.phone_update*") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("admin.phone_update*") ? "bg-cyan-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                Phone Update
            </a>

            <a href="{{ route("admin.message_templates") }}"
               class="sidebar-nav-link {{ request()->routeIs("admin.message_templates*") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("admin.message_templates*") ? "bg-purple-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
                Message Templates
            </a>

            <a href="{{ route("admin.payment_logs") }}"
               class="sidebar-nav-link {{ request()->routeIs("admin.payment_logs*") ? "sidebar-link-active sidebar-active-bar" : "sidebar-link-inactive" }} flex items-center gap-3 px-3.5 py-2.5 text-[13px] font-medium rounded-xl mb-0.5">
                <div class="w-8 h-8 rounded-lg {{ request()->routeIs("admin.payment_logs*") ? "bg-pink-500/20" : "bg-white/5" }} flex items-center justify-center transition-colors duration-200">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
                Payment Logs
            </a>

        </nav>

        {{-- Sidebar Footer --}}
        <div class="flex-shrink-0 px-5 py-4 border-t border-white/[0.06]">
            <div class="flex items-center gap-3">
                <div class="avatar-ring rounded-lg">
                    <div class="w-8 h-8 rounded-[6px] bg-slate-800 flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-slate-300 truncate">EX-SGHS Admin</p>
                    <p class="text-[10px] text-slate-500">&copy; {{ date("Y") }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ======= SIDEBAR OVERLAY (mobile) ======= --}}
    <div x-cloak x-show="sidebarOpen && !isLargeScreen" @click="closeSidebarMobile()"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden"></div>

    {{-- ======= MAIN AREA ======= --}}
    <div :class="sidebarOpen ? 'pl-0 lg:pl-[270px]' : 'pl-0'" class="min-h-screen w-full flex flex-col transition-all duration-300 ease-in-out">

        {{-- TOP NAVBAR --}}
        <header class="sticky top-0 z-30 navbar-glass border-b border-gray-200/60 shadow-sm shadow-gray-200/20">
            <div class="flex items-center justify-between h-[68px] px-4 sm:px-6 lg:px-8">

                {{-- Left: Sidebar Toggle + Breadcrumb --}}
                <div class="flex items-center gap-4">
                    {{-- Sidebar Toggle Button --}}
                    <button @click="toggleSidebar()" 
                            title="Toggle Sidebar"
                            class="relative group flex items-center justify-center w-10 h-10 text-gray-600 hover:text-indigo-600 bg-gray-100 hover:bg-indigo-50 rounded-xl transition-all duration-200 active:scale-95 border border-gray-200 hover:border-indigo-200 shadow-sm">
                        {{-- Hamburger icon when closed, X icon when open --}}
                        <svg x-show="!sidebarOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="sidebarOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                        </svg>
                        {{-- Tooltip --}}
                        <span class="absolute -bottom-8 left-1/2 -translate-x-1/2 px-2 py-1 text-[10px] font-semibold text-white bg-gray-900 rounded-md opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                            <span x-text="sidebarOpen ? 'Collapse Menu' : 'Expand Menu'"></span>
                        </span>
                    </button>
                    <div class="hidden sm:flex items-center gap-2">
                        <span class="text-gray-400 text-sm">
                            <svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </span>
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/></svg>
                        <h1 class="text-sm font-bold text-gray-900 tracking-tight">@yield("title", "Dashboard")</h1>
                    </div>
                </div>

                {{-- Right: User menu --}}
                <div class="flex items-center gap-3">
                    {{-- Mobile title --}}
                    <h1 class="sm:hidden text-sm font-bold text-gray-900 tracking-tight">@yield("title", "Dashboard")</h1>

                    {{-- User dropdown --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                                class="flex items-center gap-2.5 px-3 py-2 text-sm text-gray-700 hover:bg-gray-100/80 rounded-xl transition-all duration-200 active:scale-[0.98]">
                            <div class="avatar-ring rounded-full">
                                <span class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-600 to-purple-600 text-white flex items-center justify-center text-xs font-bold shadow-sm">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                                </span>
                            </div>
                            <span class="hidden sm:block font-semibold text-gray-800">{{ auth()->user()->name ?? 'Admin' }}</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-cloak x-show="open" @click.outside="open = false"
                             x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95 -translate-y-1" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 py-2 z-50">
                            {{-- User info header --}}
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-bold text-gray-900">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ auth()->user()->email ?? 'Administrator' }}</p>
                            </div>
                            <div class="py-1">
                                <a href="{{ route("dashboard_index") }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-150">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    Dashboard
                                </a>
                            </div>
                            <div class="border-t border-gray-100 pt-1 mt-1">
                                <form action="{{ route("logout") }}" method="POST">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-3 w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors duration-150">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8">

            {{-- Flash Messages with auto-dismiss --}}
            @if(session("success"))
                <div class="mb-6 animate-slide-up" x-data="{ show: true }" x-show="show"
                     x-init="setTimeout(() => show = false, 3000)"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2">
                    <div class="alert-success">
                        <div class="flex-shrink-0 w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="flex-1 font-medium">{{ session("success") }}</span>
                        <button @click="show = false" class="ml-auto text-green-500 hover:text-green-700 p-1 rounded-lg hover:bg-green-100 transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            @endif
            @if(session("error"))
                <div class="mb-6 animate-slide-up" x-data="{ show: true }" x-show="show"
                     x-init="setTimeout(() => show = false, 3000)"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2">
                    <div class="alert-error">
                        <div class="flex-shrink-0 w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="flex-1 font-medium">{{ session("error") }}</span>
                        <button @click="show = false" class="ml-auto text-red-500 hover:text-red-700 p-1 rounded-lg hover:bg-red-100 transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            @endif

            @yield("content")

        </main>

        {{-- FOOTER --}}
        <footer class="mt-auto">
            <div class="footer-line"></div>
            <div class="bg-white/60 backdrop-blur-sm py-5 px-6 text-center">
                <p class="text-xs text-gray-500">
                    All Rights Reserved &copy; {{ date("Y") }}
                    <span class="font-semibold text-gray-700">EX-SGHS</span>
                    &mdash; Designed &amp; Developed by
                    <a href="https://metasoftinfo.com/" class="font-semibold text-indigo-600 hover:text-indigo-700 hover:underline underline-offset-2 transition-colors duration-200">Metasoft Info</a>
                </p>
            </div>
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
                    buttons: ["copy", "csv", "excel", "pdf", "print"],
                    pageLength: 25,
                    deferRender: true,
                    stateSave: true,
                    language: {
                        search: "",
                        searchPlaceholder: "Search records...",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        paginate: {
                            first: "First",
                            last: "Last",
                            next: "Next",
                            previous: "Prev"
                        }
                    },
                    initComplete: function() {
                        $('.dataTables_filter input').addClass('form-input !py-2 !text-sm');
                    }
                });
            }
        });
    </script>
    
    {{-- Admin Layout Script --}}
    <script>
        function adminLayout() {
            return {
                sidebarOpen: window.innerWidth >= 1024,
                isLargeScreen: window.innerWidth >= 1024,
                userToggledClosed: false,
                
                init() {
                    // Remember sidebar preference from localStorage
                    const savedState = localStorage.getItem('sidebarOpen');
                    if (savedState !== null && window.innerWidth >= 1024) {
                        this.sidebarOpen = savedState === 'true';
                        this.userToggledClosed = savedState === 'false';
                    }
                    
                    // Handle window resize
                    window.addEventListener('resize', () => this.handleResize());
                },
                
                handleResize() {
                    const wasLarge = this.isLargeScreen;
                    this.isLargeScreen = window.innerWidth >= 1024;
                    
                    // Only auto-open/close when crossing the breakpoint threshold
                    if (wasLarge !== this.isLargeScreen) {
                        if (this.isLargeScreen) {
                            // Going from mobile to desktop - only open if user hasn't manually closed
                            if (!this.userToggledClosed) {
                                this.sidebarOpen = true;
                            }
                        } else {
                            // Going from desktop to mobile - always close
                            this.sidebarOpen = false;
                        }
                    }
                },
                
                toggleSidebar() {
                    this.sidebarOpen = !this.sidebarOpen;
                    
                    // Track user preference on large screens
                    if (this.isLargeScreen) {
                        this.userToggledClosed = !this.sidebarOpen;
                        localStorage.setItem('sidebarOpen', this.sidebarOpen);
                    }
                },
                
                closeSidebarMobile() {
                    // Only close on mobile
                    if (!this.isLargeScreen) {
                        this.sidebarOpen = false;
                    }
                }
            }
        }
    </script>
    
    @stack("footer")
</body>
</html>
