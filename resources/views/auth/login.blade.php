<x-guest-layout>

    <div class="w-full">

        <!-- HEADER -->
        <div class="text-center mb-8">

            <h1 class="text-3xl font-bold text-[#003d3a]">
                Selamat Datang
            </h1>

            <p class="text-gray-500 mt-2">
                Masuk ke akun GreenReport
            </p>

        </div>

        <!-- SESSION STATUS -->
        <x-auth-session-status
            class="mb-4"
            :status="session('status')" />

        <form method="POST"
            action="{{ route('login') }}"
            class="space-y-5">

            @csrf

            <!-- EMAIL -->
            <div>

                <x-input-label
                    for="email"
                    :value="__('Email')"
                    class="mb-2 text-gray-700 font-medium" />

                <x-text-input
                    id="email"
                    class="block w-full rounded-2xl border-gray-300
                    focus:border-[#00ac77]
                    focus:ring-[#00ac77]
                    px-4 py-3"

                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username" />

                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2" />

            </div>

            <!-- PASSWORD -->
            <div>

                <x-input-label
                    for="password"
                    :value="__('Password')"
                    class="mb-2 text-gray-700 font-medium" />

                <x-text-input
                    id="password"
                    class="block w-full rounded-2xl border-gray-300
                    focus:border-[#00ac77]
                    focus:ring-[#00ac77]
                    px-4 py-3"

                    type="password"
                    name="password"
                    required
                    autocomplete="current-password" />

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2" />

            </div>

            <!-- REMEMBER -->
            <div class="flex items-center">

                <label
                    for="remember_me"
                    class="inline-flex items-center">

                    <input
                        id="remember_me"
                        type="checkbox"

                        class="rounded border-gray-300
                        text-[#00ac77]
                        focus:ring-[#00ac77]"

                        name="remember">

                    <span class="ms-2 text-sm text-gray-600">
                        Remember me
                    </span>

                </label>

            </div>

            <!-- BUTTON -->
            <div class="space-y-5 pt-2">

                <button
                    type="submit"

                    class="w-full bg-[#00ac77]
                    hover:bg-[#009268]
                    text-white font-semibold
                    py-3.5 rounded-2xl
                    transition">

                    Log In
                </button>

                <div class="text-center space-y-2">

                    @if (Route::has('password.request'))

                        <a
                            class="block text-sm text-gray-500
                            hover:text-[#003d3a] transition"

                            href="{{ route('password.request') }}">

                            Lupa password?
                        </a>

                    @endif

                    @if (Route::has('register'))

                        <p class="text-sm text-gray-500">

                            Belum punya akun?

                            <a href="{{ route('register') }}"
                                class="font-medium text-[#00ac77] hover:underline">

                                Daftar
                            </a>

                        </p>

                    @endif

                    <a href="{{ url('/') }}"
                        class="block text-sm text-gray-500
                        hover:text-[#003d3a] transition">

                        ← Kembali ke Beranda
                    </a>

                </div>

            </div>

        </form>

    </div>

</x-guest-layout>
