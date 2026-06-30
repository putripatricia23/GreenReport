<x-app-layout>
    <x-slot name="header">
        Tambah Akun
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 px-4 py-3"
                    required
                >

                @error('name')
                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 px-4 py-3"
                    required
                >

                @error('email')
                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 px-4 py-3"
                    required
                >

                @error('password')
                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 px-4 py-3"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Role
                </label>

                <select
                    name="role"
                    class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 px-4 py-3"
                    required
                >
                    <option value="">-- Pilih Role --</option>
                    <option value="civitas_kampus" {{ old('role') == 'civitas_kampus' ? 'selected' : '' }}>
                        Civitas Kampus
                    </option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>
                    <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>
                        Petugas
                    </option>
                </select>

                @error('role')
                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <button
                    type="submit"
                    class="text-white font-semibold px-5 py-3 rounded-xl"
                    style="background-color: #00ac77;"
                >
                    Simpan Akun
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="text-center font-semibold px-5 py-3 rounded-xl border"
                   style="border-color: #003d3a; color: #003d3a;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>