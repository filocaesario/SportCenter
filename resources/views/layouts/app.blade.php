<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sport CGB') }} - Dashboard</title>
        <link rel="icon" type="image/png" href="{{ asset('images/SportCGB.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-800 bg-[#fbf9f6]">

        <div class="flex min-h-screen relative overflow-hidden md:overflow-visible">

            <div id="sidebar-overlay"
                 onclick="closeSidebar()"
                 class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm md:hidden transition-opacity duration-300 opacity-0 pointer-events-none">
            </div>

            <aside id="mobile-sidebar"
                   class="fixed inset-y-0 left-0 z-50 w-72 md:w-64 transition-transform duration-300 ease-in-out -translate-x-full md:translate-x-0">
                @include('layouts.navigation')
            </aside>

            <div class="flex-1 flex flex-col min-h-screen md:ml-64 w-full">

                <div class="md:hidden sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-gray-100 px-4 py-3 flex items-center justify-between shadow-sm">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/SportCGB.png') }}" alt="Logo" class="h-8 w-auto">
                        <span class="font-black text-[#4A3728] uppercase tracking-widest text-lg">SportCGB</span>
                    </div>
                    <button onclick="openSidebar()" class="p-2 -mr-2 text-gray-500 hover:text-[#10B981] focus:outline-none rounded-xl hover:bg-gray-50 transition">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

                @if (isset($header))
                    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-20 border-b border-gray-100 hidden md:block">
                        <div class="max-w-7xl mx-auto py-5 px-6 sm:px-8 lg:px-10">
                            <h2 class="font-black text-xl text-[#4A3728] tracking-tight text-center md:text-left">
                                {{ $header }}
                            </h2>
                        </div>
                    </header>
                @endif

                <main class="p-4 sm:p-6 lg:p-10 flex-1 pb-20 md:pb-10 w-full overflow-x-hidden">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <script>
            function openSidebar() {
                const sidebar = document.getElementById('mobile-sidebar');
                const overlay = document.getElementById('sidebar-overlay');

                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('opacity-0', 'pointer-events-none');
                overlay.classList.add('opacity-100');
            }

            function closeSidebar() {
                const sidebar = document.getElementById('mobile-sidebar');
                const overlay = document.getElementById('sidebar-overlay');

                sidebar.classList.add('-translate-x-full');
                overlay.classList.remove('opacity-100');
                overlay.classList.add('opacity-0', 'pointer-events-none');
            }
        </script>
    </body>
</html>
