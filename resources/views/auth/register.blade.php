<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- TITLE -->
        <div class="text-center mb-6">

            <h1 class="text-2xl font-bold text-[#003d3a]">
                Register
            </h1>

        </div>

        <!-- NAME -->
        <div>

            <x-input-label
                for="name"
                :value="__('Name')"
                class="text-gray-700" />

            <x-text-input
                id="name"

                class="block mt-2 w-full rounded-xl
                border-gray-300
                focus:border-[#00ac77]
                focus:ring-[#00ac77]"

                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name" />

            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2" />

        </div>

        <!-- EMAIL -->
        <div class="mt-4">

            <x-input-label
                for="email"
                :value="__('Email')"
                class="text-gray-700" />

            <x-text-input
                id="email"

                class="block mt-2 w-full rounded-xl
                border-gray-300
                focus:border-[#00ac77]
                focus:ring-[#00ac77]"

                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username" />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />

        </div>

        <!-- PASSWORD -->
        <div class="mt-4">

            <x-input-label
                for="password"
                :value="__('Password')"
                class="text-gray-700" />

            <x-text-input
                id="password"

                class="block mt-2 w-full rounded-xl
                border-gray-300
                focus:border-[#00ac77]
                focus:ring-[#00ac77]"

                type="password"
                name="password"
                required
                autocomplete="new-password" />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2" />

        </div>

        <!-- CONFIRM PASSWORD -->
        <div class="mt-4">

            <x-input-label
                for="password_confirmation"
                :value="__('Confirm Password')"
                class="text-gray-700" />

            <x-text-input
                id="password_confirmation"

                class="block mt-2 w-full rounded-xl
                border-gray-300
                focus:border-[#00ac77]
                focus:ring-[#00ac77]"

                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password" />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2" />

        </div>

        <!-- BUTTON -->
        <div class="flex flex-col items-center gap-3 mt-6">

            <button
                type="submit"

                class="w-full bg-[#00ac77]
                hover:bg-[#009268]
                text-white font-semibold
                py-3 rounded-xl transition">

                Register
            </button>
            <p class="text-sm text-gray-500">

                Sudah punya akun?

                <a href="{{ route('login') }}"
                    class="font-medium text-[#00ac77] hover:underline">
                    Login
                </a>

            </p>

            <a href="{{ url('/') }}"
                class="text-sm text-gray-500 hover:text-[#003d3a] transition">

                ← Kembali ke Beranda
            </a>

        </div>

    </form>

</x-guest-layout>