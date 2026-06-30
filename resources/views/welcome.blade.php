
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        GreenMind - Modul Pelaporan Sampah
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-[#f6fbf8] text-gray-800">

    <div class="min-h-screen flex flex-col">

        {{-- NAVBAR --}}
        <nav class="bg-white border-b border-gray-100">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="h-20 flex items-center justify-between">

                    <!-- LOGO -->
                    <div class="flex items-center gap-3">

                        <img
                            src="{{ asset('images/greenmind-logo.png') }}"
                            alt="GreenMind Logo"
                            class="h-10 sm:h-11 w-auto">

                        <div>

                            <h1 class="text-2xl sm:text-3xl
                                    font-bold text-[#003d3a]">

                                GreenMind

                            </h1>

                            <p class="text-[11px] sm:text-xs text-gray-500">

                                STT Terpadu Nurul Fikri

                            </p>

                        </div>

                    </div>

                    <!-- DASHBOARD -->
                    @auth

                        <a href="{{ url('/dashboard') }}"
                            class="text-white text-sm font-semibold
                            px-5 py-2.5 rounded-2xl transition"
                            style="background-color: #00ac77;">

                            Dashboard

                        </a>

                    @endauth

                </div>

            </div>

        </nav>

        {{-- HERO --}}
        <main class="flex-1 flex items-center justify-center">

            <div class="max-w-4xl mx-auto
                        px-4 sm:px-6 lg:px-8
                        py-16 text-center">

                <!-- BADGE -->
                <span
                    class="inline-flex items-center
                    text-xs sm:text-sm font-semibold
                    px-4 py-2 rounded-full mb-7"

                    style="background-color: #dffaf0;
                    color: #003d3a;">

                    Modul Pelaporan Sampah

                </span>

                <!-- TITLE -->
                <h1
                    class="text-5xl sm:text-6xl
                    lg:text-7xl font-black
                    leading-none mb-6"

                    style="color: #003d3a;">

                    GreenReport

                </h1>
                <p
                    class="text-xl sm:text-2xl lg:text-3xl
                    font-semibold mb-6">

                    <span class="text-gray-500">by</span>
                    <span style="color:#00A676;">GreenMind</span>

                </p>

                <!-- SUBTITLE -->
                <h2
                    class="text-3xl sm:text-4xl
                    lg:text-5xl font-bold
                    leading-tight text-gray-800 mb-6">

                    Sistem Informasi Pelaporan Sampah
                    STT Terpadu Nurul Fikri

                </h2>

                <!-- DESCRIPTION -->
                <p
                    class="text-base sm:text-lg
                    text-gray-600 leading-relaxed
                    max-w-2xl mx-auto mb-10">

                    Wadah untuk membantu civitas kampus melaporkan permasalahan sampah dan kebersihan lingkungan secara cepat, mudah, dan terpantau.

                </p>

                <!-- BUTTON -->
                <div class="flex flex-col sm:flex-row
                            justify-center gap-4">

                    @auth

                        <a href="{{ url('/dashboard') }}"
                            class="text-center text-white
                            font-semibold px-7 py-4
                            rounded-2xl shadow-sm
                            transition"

                            style="background-color: #00ac77;">

                            Masuk ke Dashboard

                        </a>

                    @else

                        <a href="{{ route('login') }}"
                            class="text-center text-white
                            font-semibold px-7 py-4
                            rounded-2xl shadow-sm
                            transition"

                            style="background-color: #00ac77;">

                            Masuk

                        </a>

                        <a href="{{ route('register') }}"
                            class="text-center font-semibold
                            px-7 py-4 rounded-2xl
                            border transition"

                            style="border-color: #003d3a;
                            color: #003d3a;">

                            Daftar 

                        </a>

                    @endauth

                </div>

            </div>

        </main>

        {{-- FOOTER --}}
        <footer class="py-4 bg-white border-t border-gray-100">

            <div
                class="max-w-7xl mx-auto
                px-4 sm:px-6 lg:px-8
                text-center text-xs sm:text-sm
                text-gray-500">

                © {{ date('Y') }} GreenReport by GreenMind -
                Sitem Informasi Pengelolaan Sampah
                STT Terpadu Nurul Fikri

            </div>

        </footer>

    </div>

</body>

</html>
