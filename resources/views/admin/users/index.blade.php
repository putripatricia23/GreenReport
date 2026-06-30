<x-app-layout>
    <x-slot name="header">
        Manajemen Akun
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h3 class="font-bold text-[#003d3a]">
                Daftar Akun Pengguna
            </h3>

           <a href="{{ route('admin.users.create') }}"
            class="text-sm font-semibold text-white px-4 py-2 rounded-xl"
            style="background-color: #00ac77;">
                + Tambah Akun
            </a>
        </div>

        @if (session('success'))
            <div class="mx-5 mt-4 p-3 rounded-xl bg-green-100 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mx-5 mt-4 p-3 rounded-xl bg-red-100 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left px-5 py-3 font-semibold text-gray-700">Nama</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-700">Email</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-700">Role</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-700">Tanggal Dibuat</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-b last:border-b-0">
                            <td class="px-5 py-3 font-medium text-gray-800">
                                {{ $user->name }}

                                @if ($user->id === Auth::id())
                                    <span class="ml-2 text-xs px-2 py-1 rounded-full bg-green-100 text-green-700">
                                        Akun Saya
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-3 text-gray-600">
                                {{ $user->email }}
                            </td>

                            <td class="px-5 py-3">
                                @if ($user->role == 'admin')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        Admin
                                    </span>
                                @elseif ($user->role == 'petugas')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                        Petugas
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Civitas Kampus
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-3 text-gray-600">
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="font-semibold text-[#00ac77]">
                                        Edit
                                    </a>

                                    @if ($user->id !== Auth::id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="font-semibold text-red-600">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>