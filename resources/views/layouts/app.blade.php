<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'EX-SGHS') }} — @yield('title', 'Administration')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">

    {{-- Minimal top bar --}}
    <header class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-primary-900 shadow-sm">
                        <img loading="lazy" src="{{ asset('Uploads/Banner/1704208549.png') }}"
                             alt="EX-SGHS" class="h-8 w-8 object-contain" />
                    </span>
                    <span class="font-bold text-gray-800 text-sm hidden sm:block">{{ config('app.name', 'EX-SGHS') }}</span>
                </a>

                <nav class="flex items-center gap-4 text-sm font-medium">
                    @guest
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Login</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary btn-sm">Register</a>
                        @endif
                    @else
                        <span class="text-gray-600 hidden sm:inline">{{ Auth::user()->name }}</span>
                        <form id="logout-form-nav" action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-red-600 transition-colors">Logout</button>
                        </form>
                    @endguest
                </nav>
            </div>
        </div>
    </header>

    <main class="py-10">
        @yield('content')
    </main>

</body>
</html>
