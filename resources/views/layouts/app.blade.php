<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SPPG E-Reporting') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Style overrides -->
        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    </head>
    <body class="bg-[#f8fafc] text-[#1e293b] antialiased min-h-screen">
        <div class="flex flex-col lg:flex-row min-h-screen">
            <!-- Navigation Sidebar -->
            @include('layouts.navigation')

            <!-- Page Main Content Area -->
            <div class="flex-1 lg:pl-72 flex flex-col min-h-screen">
                <!-- Top Header bar for mobile spacing and page title -->
                <header class="h-20 lg:h-24 bg-white/70 backdrop-blur-md border-b border-slate-100 px-6 sm:px-10 flex items-center justify-between sticky top-0 z-30">
                    <div class="flex items-center pl-12 lg:pl-0">
                        <h2 class="text-xl font-bold tracking-tight text-slate-800">
                            {{ $header ?? 'Dashboard' }}
                        </h2>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-xs text-slate-400 font-medium bg-slate-50 px-2.5 py-1.5 rounded-lg border border-slate-100">
                            {{ now()->isoFormat('dddd, D MMMM Y') }}
                        </span>
                    </div>
                </header>

                <!-- Slots Content -->
                <main class="flex-1 p-6 sm:p-10 max-w-7xl w-full mx-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Global Session Toast Notifications -->
        @if(session('success') || session('error') || session('warning'))
            <div x-data="{ show: true }" 
                 x-show="show" 
                 x-init="setTimeout(() => show = false, 5000)"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="translate-y-4 opacity-0"
                 x-transition:enter-end="translate-y-0 opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="translate-y-0 opacity-100"
                 x-transition:leave-end="translate-y-4 opacity-0"
                 class="fixed bottom-6 right-6 z-50 max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-100 p-4 flex items-start gap-4">
                
                @if(session('success'))
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-slate-800">Berhasil!</h4>
                        <p class="text-sm text-slate-500 mt-0.5">{{ session('success') }}</p>
                    </div>
                @elseif(session('error'))
                    <div class="h-10 w-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-slate-800">Kesalahan</h4>
                        <p class="text-sm text-slate-500 mt-0.5">{{ session('error') }}</p>
                    </div>
                @elseif(session('warning'))
                    <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-slate-800">Peringatan!</h4>
                        <p class="text-sm text-slate-500 mt-0.5">{{ session('warning') }}</p>
                    </div>
                @endif
                
                <button @click="show = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif
    </body>
</html>
