<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'RIVE POS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Plus Jakarta Sans', 'sans-serif'],
                        },
                        colors: {
                            'dark': {
                                50: '#F6F6F6', 100: '#E7E7E7', 200: '#D1D1D1', 300: '#B0B0B0',
                                400: '#888888', 500: '#6D6D6D', 600: '#5D5D5D', 700: '#4F4F4F',
                                800: '#454545', 900: '#3D3D3D', 950: '#000000',
                            }
                        }
                    }
                }
            }
        </script>
        <script src="https://unpkg.com/lucide@latest"></script>
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#020205] text-white selection:bg-indigo-500 selection:text-white overflow-x-hidden">
        <!-- Luxury Texture Overlay -->
        <div class="fixed inset-0 pointer-events-none z-[100] opacity-[0.03] mix-blend-overlay" style="background-image: url('https://grainy-gradients.vercel.app/noise.svg');"></div>
        
        <!-- Aurora Background Glows -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
            <div class="absolute -top-[20%] -left-[10%] w-[70%] h-[70%] bg-indigo-600/10 rounded-full blur-[180px] animate-pulse"></div>
            <div class="absolute top-[20%] -right-[20%] w-[60%] h-[60%] bg-violet-600/10 rounded-full blur-[180px] animate-pulse" style="animation-delay: 2s"></div>
            <div class="absolute -bottom-[20%] left-[20%] w-[50%] h-[50%] bg-cyan-600/5 rounded-full blur-[180px] animate-pulse" style="animation-delay: 4s"></div>
        </div>

        <div class="min-h-screen relative z-10 flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="pt-40 pb-12">
                    <div class="max-w-7xl mx-auto px-6">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="flex-1 pb-32">
                <div class="max-w-7xl mx-auto px-6">
                    {{ $slot }}
                </div>
            </main>

            <!-- Bottom Nav for Mobile -->
            <div class="md:hidden fixed bottom-6 left-6 right-6 z-[100]">
                <div class="bg-black/60 backdrop-blur-3xl border border-white/10 rounded-3xl p-4 flex justify-around items-center shadow-2xl">
                    <a href="{{ route('dashboard') }}" class="p-3 {{ request()->routeIs('dashboard') ? 'bg-white text-black' : 'text-white/40' }} rounded-2xl transition-all">
                        <i data-lucide="layout-grid" class="w-6 h-6"></i>
                    </a>
                    <a href="{{ route('pos.index') }}" class="p-3 {{ request()->routeIs('pos.*') ? 'bg-white text-black' : 'text-white/40' }} rounded-2xl transition-all">
                        <i data-lucide="zap" class="w-6 h-6"></i>
                    </a>
                    <a href="{{ route('inventory.index') }}" class="p-3 {{ request()->routeIs('inventory.*') ? 'bg-white text-black' : 'text-white/40' }} rounded-2xl transition-all">
                        <i data-lucide="package" class="w-6 h-6"></i>
                    </a>
                    <a href="{{ route('transactions.index') }}" class="p-3 {{ request()->routeIs('transactions.*') ? 'bg-white text-black' : 'text-white/40' }} rounded-2xl transition-all">
                        <i data-lucide="history" class="w-6 h-6"></i>
                    </a>
                </div>
            </div>
        </div>
        <script>
            lucide.createIcons();
        </script>
    </body>
</html>
