<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profil
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- INFORMASI PROFIL -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- UBAH PASSWORD -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- HAPUS AKUN -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

            <!-- LOGOUT -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">

                    <h3 class="text-lg font-bold text-[#003d3a] mb-2">
                        Keluar
                    </h3>

                    <p class="text-sm text-gray-500 mb-5">
                        Keluar dari akun GreenMind pada perangkat ini.
                    </p>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="px-5 py-3 rounded-xl
                            bg-[#003d3a] hover:bg-[#002b29]
                            text-white font-medium transition">

                            Logout

                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>