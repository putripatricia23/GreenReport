<x-app-layout>
    <x-slot name="header">
        Daftar Laporan Masuk
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h3 class="font-bold text-[#003d3a]">
                Semua Laporan Sampah
            </h3>

            <a href="{{ route('admin.reports.create') }}"
                class="text-sm font-semibold text-white px-4 py-2 rounded-xl"
                style="background-color: #00ac77;">
                    + Buat Laporan
            </a>
        </div>
        
        @if (session('success'))
            <div class="mx-5 mt-4 p-3 rounded-xl bg-green-100 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($reports->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left px-5 py-3 font-semibold text-gray-700">Judul</th>
                            <th class="text-left px-5 py-3 font-semibold text-gray-700">Pelapor</th>
                            <th class="text-left px-5 py-3 font-semibold text-gray-700">Lokasi</th>
                            <th class="text-left px-5 py-3 font-semibold text-gray-700">Detail Lokasi</th>
                            <th class="text-left px-5 py-3 font-semibold text-gray-700">Petugas</th>
                            <th class="text-left px-5 py-3 font-semibold text-gray-700">Status</th>
                            <th class="text-left px-5 py-3 font-semibold text-gray-700">Tanggal</th>
                            <th class="text-left px-5 py-3 font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($reports as $report)
                            <tr class="border-b last:border-b-0">
                                <td class="px-5 py-3 font-medium text-gray-800">
                                    {{ $report->title }}
                                </td>

                                <td class="px-5 py-3 text-gray-600">
                                    {{ $report->reporter->name ?? '-' }}
                                </td>

                                <td class="px-5 py-3 text-gray-600">
                                     {{ $report->location }}
                                </td>
                                
                                <td class="px-5 py-3 text-gray-600">
                                    {{ $report->detail_location ?? '-' }}
                                </td>

                                <td class="px-5 py-3 text-gray-600">
                                    {{ $report->assignedStaff->name ?? 'Belum ditugaskan' }}
                                </td>

                                <td class="px-5 py-3">
                                    @if ($report->status == 'menunggu')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                            Menunggu
                                        </span>
                                    @elseif ($report->status == 'diproses')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                            Diproses
                                        </span>
                                     @elseif ($report->status == 'ditolak')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold text-white bg-[#00ac77]">
                                            Selesai
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-3 text-gray-600">
                                    {{ $report->created_at->format('d M Y') }}
                                </td>

                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.reports.show', $report) }}"
                                       class="font-semibold text-[#00ac77]">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-600">
                Belum ada laporan masuk.
            </div>
        @endif
    </div>
</x-app-layout>