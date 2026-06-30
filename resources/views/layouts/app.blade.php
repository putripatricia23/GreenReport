<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GreenMind</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-800">

    <div class="min-h-screen">

        {{-- Sidebar Desktop --}}
        <aside class="hidden lg:flex fixed inset-y-0 left-0 w-64 bg-[#0a8b61] text-white flex-col">

            <div class="px-6 py-5 border-b border-white/10">

                <div class="flex items-center gap-3">

                    <div class="bg-white rounded-2xl px-3 py-2 shadow-sm">
                        <img
                            src="{{ asset('images/greenmind-logo.png') }}"
                            alt="GreenMind Logo"
                            class="h-10 w-auto">
                    </div>

                    <div>
                        <h1 class="text-xl font-bold text-white">
                            GreenMind
                        </h1>

                        <p class="text-sm text-white/80">
                            STT Nurul Fikri
                        </p>
                    </div>

                </div>

            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">

                @if (Auth::user()->role === 'admin')

                    <a href="{{ route('admin.dashboard') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('admin.dashboard')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Dashboard Admin
                    </a>

                    <a href="{{ route('admin.reports.index') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('admin.reports.*')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Daftar Laporan
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('admin.users.*')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Manajemen Akun
                    </a>

                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('profile.edit')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Profil
                    </a>

                @elseif (Auth::user()->role === 'petugas')

                    <a href="{{ route('petugas.dashboard') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('petugas.dashboard')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Dashboard
                    </a>

                    <a href="{{ route('petugas.reports.index') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('petugas.reports.index')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Tugas Laporan
                    </a>

                    <a href="{{ route('petugas.reports.history') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('petugas.reports.history')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Riwayat
                    </a>

                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('profile.edit')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Profil
                    </a>

                @else

                    <a href="{{ route('dashboard') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('dashboard')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Dashboard
                    </a>

                    <a href="{{ route('reports.create') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('reports.create')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Buat Laporan
                    </a>

                    <a href="{{ route('reports.index') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('reports.index') || request()->routeIs('reports.show')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Riwayat
                    </a>

                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-3 rounded-xl font-medium transition
                        {{ request()->routeIs('profile.edit')
                            ? 'bg-white text-[#0a8b61]'
                            : 'text-white hover:bg-white/10' }}">

                        Profil
                    </a>

                @endif

            </nav>

        </aside>

        {{-- MOBILE NAVBAR --}}
        <div class="lg:hidden sticky top-0 z-50 bg-[#0a8b61] text-white shadow-sm">

            <!-- TOP -->
            <div class="px-4 pt-4 pb-2">

                <div class="flex items-center gap-3">

                    <div class="bg-white rounded-xl px-2 py-1 shadow-sm">

                        <img
                            src="{{ asset('images/greenmind-logo.png') }}"
                            alt="GreenMind Logo"
                            class="h-8 w-auto">

                    </div>

                    <div>

                        <h1 class="text-lg font-bold leading-tight">
                            GreenMind
                        </h1>

                        <p class="text-xs text-white/80">
                            STT Nurul Fikri
                        </p>

                    </div>

                </div>

            </div>

            <!-- MENU -->
            <div class="px-3 pb-4 mt-1">

                @if (Auth::user()->role === 'admin')

                    <div class="grid grid-cols-4 gap-2">

                        <a href="{{ route('admin.dashboard') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('admin.dashboard')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Dashboard
                        </a>

                        <a href="{{ route('admin.reports.index') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('admin.reports.*')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Laporan
                        </a>

                        <a href="{{ route('admin.users.index') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('admin.users.*')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Akun
                        </a>

                        <a href="{{ route('profile.edit') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('profile.edit')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Profil
                        </a>

                    </div>

                @elseif (Auth::user()->role === 'petugas')

                    <div class="grid grid-cols-4 gap-2">

                        <a href="{{ route('petugas.dashboard') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('petugas.dashboard')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Dashboard
                        </a>

                        <a href="{{ route('petugas.reports.index') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('petugas.reports.index')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Tugas
                        </a>
        
                        <a href="{{ route('petugas.reports.history') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('petugas.reports.history')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Riwayat

                        </a>

                        <a href="{{ route('profile.edit') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('profile.edit')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Profil
                        </a>

                    </div>

                @else

                    <div class="grid grid-cols-4 gap-2">

                        <a href="{{ route('dashboard') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('dashboard')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Dashboard
                        </a>

                        <a href="{{ route('reports.create') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('reports.create')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Laporan
                        </a>

                        <a href="{{ route('reports.index') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('reports.index') || request()->routeIs('reports.show')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Riwayat
                        </a>

                        <a href="{{ route('profile.edit') }}"
                            class="text-center px-2 py-2 rounded-xl text-xs font-medium transition
                            {{ request()->routeIs('profile.edit')
                                ? 'bg-white text-[#0a8b61]'
                                : 'bg-white/10 text-white hover:bg-white/20' }}">

                            Profil
                        </a>

                    </div>

                @endif

            </div>

        </div>

        {{-- Main Content --}}
        <div class="lg:pl-64">

            {{-- TOPBAR DESKTOP --}}
            <div class="hidden lg:block bg-white border-b">

                <div class="h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between">

                    <div class="font-semibold text-[#003d3a]">
                        {{ $header ?? 'Dashboard' }}
                    </div>

                    <div class="flex items-center gap-4">

                        <span class="text-sm font-medium text-gray-700">
                            {{ Auth::user()->name }}
                        </span>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="text-sm px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                                Logout
                            </button>

                        </form>

                    </div>

                </div>

            </div>

            {{-- PAGE CONTENT --}}
            <main class="p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>

        </div>

    </div>

</body>
</html>
