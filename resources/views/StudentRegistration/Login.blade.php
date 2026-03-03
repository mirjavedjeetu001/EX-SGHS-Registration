@extends('Home.app')
@section('title') Login @endsection
@section('content')

<div class="min-h-[85vh] flex items-center justify-center py-12 px-4 relative overflow-hidden"
     x-data="{ showPass: false, loading: false }">

    {{-- Animated Background --}}
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-100 via-white to-blue-100"></div>
    <div class="absolute inset-0 opacity-40"
         style="background-image: radial-gradient(circle at 25% 25%, rgba(99,102,241,0.15) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(59,130,246,0.12) 0%, transparent 50%), radial-gradient(circle at 50% 50%, rgba(139,92,246,0.08) 0%, transparent 50%);">
    </div>
    {{-- Floating Orbs --}}
    <div class="absolute top-20 left-10 w-72 h-72 bg-indigo-300/20 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-blue-300/20 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-purple-200/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
    {{-- Grid Pattern --}}
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%236366f1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E&quot;);"></div>

    <div class="w-full max-w-md relative z-10 animate-fade-in">

        {{-- Session Alerts --}}
        @if(session('success'))
        <div class="alert-success mb-5 animate-slide-up">
            <div class="flex items-center gap-3">
                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        </div>
        @endif
        @if(session('fail'))
        <div class="alert-error mb-5 animate-slide-up">
            <div class="flex items-center gap-3">
                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <span>{{ session('fail') }}</span>
            </div>
        </div>
        @endif

        {{-- Login Card --}}
        <div class="bg-white/70 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-indigo-500/10 border border-white/60 overflow-hidden">

            {{-- Gradient Header --}}
            <div class="relative px-8 pt-10 pb-8 bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-600 text-center overflow-hidden">
                {{-- Header Decorations --}}
                <div class="absolute inset-0 opacity-10" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='1' cy='1' r='1' fill='white'/%3E%3C/svg%3E&quot;);"></div>
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-purple-400/20 rounded-full blur-2xl"></div>

                {{-- Glowing Logo Circle --}}
                <div class="relative inline-flex items-center justify-center mb-5">
                    <div class="absolute inset-0 w-24 h-24 rounded-full bg-white/20 blur-xl animate-pulse"></div>
                    <div class="relative w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm border-2 border-white/40 shadow-2xl shadow-black/20 flex items-center justify-center transition-transform duration-500 hover:scale-110">
                        <img loading="lazy" src="{{ asset('Uploads/Banner/1704208549.png') }}" alt="EX-SGHS" class="h-14 w-14 object-contain drop-shadow-lg">
                    </div>
                </div>

                <h1 class="text-2xl font-extrabold text-white tracking-tight">Welcome Back</h1>
                <p class="text-blue-200 text-sm mt-1.5 font-medium">Sign in to EX-SGHS Member Portal</p>
            </div>

            {{-- Form Body --}}
            <div class="px-8 py-8">
                <form id="my_form" enctype="multipart/form-data" action="{{ route('user_check') }}" method="post"
                      @submit="loading = true">
                    @csrf

                    {{-- Phone Number Field --}}
                    <div class="mb-5">
                        <label for="PhoneNumber" class="form-label flex items-center gap-2 mb-2">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            Phone Number
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <input type="text" id="PhoneNumber" name="PhoneNumber"
                                   class="form-input pl-12 !rounded-xl !py-3.5 !border-gray-200 focus:!border-indigo-400 focus:!ring-indigo-400/20 transition-all duration-300"
                                   placeholder="e.g. 01811480222"
                                   value="{{ old('PhoneNumber') }}"
                                   autocomplete="tel">
                        </div>
                        @error('PhoneNumber') <p class="form-error mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Password Field --}}
                    <div class="mb-6">
                        <label for="password" class="form-label flex items-center gap-2 mb-2">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Password
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input :type="showPass ? 'text' : 'password'" id="password" name="password"
                                   class="form-input pl-12 pr-12 !rounded-xl !py-3.5 !border-gray-200 focus:!border-indigo-400 focus:!ring-indigo-400/20 transition-all duration-300"
                                   placeholder="Enter your password"
                                   autocomplete="current-password">
                            {{-- Show/Hide Toggle --}}
                            <button type="button" @click="showPass = !showPass"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-indigo-500 transition-colors duration-200">
                                <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-cloak x-show="showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        @error('password') <p class="form-error mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                            :disabled="loading"
                            class="w-full relative overflow-hidden py-3.5 px-6 text-base font-bold text-white rounded-xl
                                   bg-gradient-to-r from-indigo-600 via-blue-600 to-indigo-600 bg-[length:200%_100%]
                                   shadow-lg shadow-indigo-500/30
                                   hover:shadow-xl hover:shadow-indigo-500/40 hover:-translate-y-0.5
                                   active:translate-y-0 active:shadow-md
                                   disabled:opacity-70 disabled:cursor-not-allowed disabled:hover:translate-y-0
                                   transition-all duration-300 ease-out
                                   hover:bg-right">
                        <span x-show="!loading" class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            Sign In
                        </span>
                        <span x-cloak x-show="loading" class="flex items-center justify-center gap-2">
                            <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Signing in...
                        </span>
                    </button>
                </form>
            </div>

            {{-- Footer Links --}}
            <div class="px-8 pb-8">
                <div class="pt-6 border-t border-gray-200/60 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <a href="{{ url('ForgotPasswordView') }}"
                       class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold transition-colors duration-200 flex items-center gap-1.5 group">
                        <svg class="w-4 h-4 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        Forgot Password?
                    </a>
                    <a href="{{ route('data_entry') }}"
                       class="text-sm font-semibold text-white bg-gradient-to-r from-indigo-500 to-blue-500 px-5 py-2 rounded-xl
                              hover:from-indigo-600 hover:to-blue-600 shadow-md shadow-indigo-500/20
                              hover:shadow-lg hover:shadow-indigo-500/30 transition-all duration-300 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        Register as Member
                    </a>
                </div>
            </div>
        </div>

        {{-- Social Proof --}}
        <div class="mt-8 text-center animate-fade-in" style="animation-delay: 0.3s;">
            <p class="text-sm text-gray-500 font-medium">Trusted by ex-students across the nation</p>
            <div class="flex items-center justify-center gap-6 mt-3">
                <div class="flex items-center gap-1.5 text-gray-400">
                    <svg class="w-4 h-4 text-indigo-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span class="text-xs font-medium">Verified</span>
                </div>
                <div class="flex items-center gap-1.5 text-gray-400">
                    <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    <span class="text-xs font-medium">Secure</span>
                </div>
                <div class="flex items-center gap-1.5 text-gray-400">
                    <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/></svg>
                    <span class="text-xs font-medium">Community</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
