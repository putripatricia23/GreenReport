<x-app-layout>
    <x-slot name="header">
        Detail Laporan
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT CONTENT -->
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 p-8">

            <!-- STATUS -->
            <div class="mb-6">
                @if ($report->status == 'menunggu')
                    <span class="px-4 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                        MENUNGGU
                    </span>
                @elseif ($report->status == 'diproses')
                    <span class="px-4 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                        DIPROSES
                    </span>
                
                @elseif ($report->status == 'ditolak')
                    <span class="px-4 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                        DITOLAK
                    </span>
                @else
                    <span class="px-4 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                        SELESAI
                    </span>
                @endif
            </div>

            <!-- TITLE -->
            <h2 class="text-3xl font-bold text-[#003d3a] mb-3">
                {{ $report->title }}
            </h2>

            <!-- META -->
            <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500 mb-8">
                <span>
                    Dilaporkan oleh
                    <span class="font-medium text-gray-700">
                        {{ $report->reporter->name ?? '-' }}
                    </span>
                </span>

                <span>•</span>

                <span>
                    {{ $report->created_at->format('d M Y H:i') }}
                </span>
            </div>

            <!-- LOKASI -->
            <div class="border-t border-gray-100 pt-6">
                <h3 class="text-sm font-semibold text-[#00ac77] mb-2">
                    Lokasi
                </h3>

                <p class="text-gray-700 leading-relaxed">
                    {{ $report->location }}
                        @if($report->detail_location)
                            - {{ $report->detail_location }}
                         @endif
                </p>
            </div>

            <!-- DESKRIPSI -->
            <div class="border-t border-gray-100 pt-6 mt-6">
                <h3 class="text-sm font-semibold text-[#00ac77] mb-2">
                    Deskripsi Laporan
                </h3>

                <p class="text-gray-700 leading-relaxed">
                    {{ $report->description }}
                </p>
            </div>

            <!-- FOTO -->
            <!-- @if ($report->photo)
                <div class="border-t border-gray-100 pt-6 mt-6">
                    <h3 class="text-sm font-semibold text-[#00ac77] mb-4">
                        Foto Laporan
                    </h3>

                    <img src="{{ asset('storage/' . $report->photo) }}"
                        alt="Foto laporan"
                        class="w-full max-h-[550px] object-cover rounded-3xl shadow-sm">
                </div>
            @endif -->
            <!-- DOKUMENTASI -->
            @if ($report->photo || $report->after_photo)

                <div class="border-t border-gray-100 pt-6 mt-6">

                    <h3 class="text-lg font-bold text-[#003d3a] mb-5">
                        Dokumentasi
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        @if ($report->photo)

                            <div>

                                <h4 class="text-sm font-semibold text-[#00ac77] mb-3">
                                    Sebelum Dibersihkan
                                </h4>

                                <img
                                    src="{{ asset('storage/' . $report->photo) }}"
                                    alt="Foto sebelum dibersihkan"

                                    class="w-full h-72 object-cover rounded-3xl shadow-sm border border-gray-100">

                            </div>

                        @endif

                        @if ($report->after_photo)

                            <div>

                                <h4 class="text-sm font-semibold text-[#00ac77] mb-3">
                                    Setelah Dibersihkan
                                </h4>

                                <img
                                    src="{{ asset('storage/' . $report->after_photo) }}"
                                    alt="Foto setelah dibersihkan"

                                    class="w-full h-72 object-cover rounded-3xl shadow-sm border border-gray-100">

                            </div>

                        @endif

                    </div>

                </div>

            @endif

        </div>

        <!-- RIGHT SIDE -->
        <div class="space-y-5">

            <!-- ASSIGN PETUGAS -->
             @if ($report->status == 'menunggu')
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">

                <h3 class="font-bold text-[#003d3a] text-lg mb-5">
                    Teruskan ke Petugas
                </h3>

                <form action="{{ route('admin.reports.assign', $report) }}"
                    method="POST"
                    class="space-y-4">

                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Petugas
                        </label>

                        <select name="assigned_staff_id"
                            class="w-full rounded-2xl border-gray-300 focus:border-green-500 focus:ring-green-500"
                            required>

                            <option value="">-- Pilih Petugas --</option>

                            @foreach ($staffs as $staff)
                                <option value="{{ $staff->id }}"
                                    {{ $report->assigned_staff_id == $staff->id ? 'selected' : '' }}>
                                    {{ $staff->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#00ac77] hover:bg-[#009268] text-white py-3 rounded-2xl font-semibold transition">
                        Teruskan Laporan
                    </button>

                </form>

                <div class="mt-6 bg-gray-50 rounded-2xl p-4">
                    <p class="text-sm text-gray-500 mb-1">
                        Petugas Saat Ini
                    </p>

                    <p class="font-semibold text-gray-700">
                        {{ $report->assignedStaff->name ?? 'Belum ditugaskan' }}
                    </p>
                </div>

            </div>
            @endif

            <!-- AKSI -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">

                <h3 class="font-bold text-[#003d3a] text-lg mb-5">
                    Aksi Laporan
                </h3>

                <div class="space-y-3">

                    <!-- EDIT -->
                    <a href="{{ route('admin.reports.edit', $report) }}"
                        class="block w-full text-center border border-gray-200 hover:border-[#003d3a]
                        py-3 rounded-2xl font-medium text-gray-700 hover:text-[#003d3a] transition">

                        Edit Laporan
                    </a>
                    @if ($report->status == 'menunggu')

                    <form action="{{ route('admin.reports.reject', $report) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menolak laporan ini?')">

                        @csrf
                        @method('PUT')

                        <button type="submit"
                            class="w-full border border-red-200 bg-red-50 hover:bg-red-100
                            text-red-600 py-3 rounded-2xl font-medium transition">

                            Tolak Laporan
                        </button>

                    </form>

                    @endif

                    <!-- DELETE -->
                    <form action="{{ route('admin.reports.destroy', $report) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="w-full border border-red-200 bg-red-50 hover:bg-red-100
                            text-red-600 py-3 rounded-2xl font-medium transition">

                            Hapus Laporan
                        </button>

                    </form>

                    <!-- BACK -->
                    <a href="{{ route('admin.reports.index') }}"
                        class="block w-full text-center border border-gray-200
                        py-3 rounded-2xl font-medium text-gray-600 hover:bg-gray-50 transition">

                        Kembali
                    </a>

                </div>

            </div>

        </div>

    </div>
</x-app-layout>
