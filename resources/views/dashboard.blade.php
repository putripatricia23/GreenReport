<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="space-y-6">

        {{-- Welcome Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
            <h2 class="text-2xl font-bold mb-2 text-[#00ac77]">
                GreenReport
            </h2>

            <p class="text-gray-600 max-w-3xl mx-auto leading-relaxed">
               Laporkan permasalahan sampah di lingkungan kampus dengan mudah dan bantu ciptakan lingkungan yang lebih bersih, nyaman, dan terpantau bersama GreenReport.
            </p>

            <p class="mt-4 text-gray-700">
                Selamat datang, <span class="font-semibold">{{ Auth::user()->name }}</span>
            </p>
        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-sm text-gray-500 mb-2">Total Laporan</p>
                <h3 class="text-3xl font-bold text-[#003d3a]">
                    {{ $totalReports }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-sm text-gray-500 mb-2">Menunggu</p>
                <h3 class="text-3xl font-bold text-yellow-500">
                    {{ $waitingReports }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-sm text-gray-500 mb-2">Diproses</p>
                <h3 class="text-3xl font-bold text-blue-500">
                    {{ $processedReports }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-sm text-gray-500 mb-2">Selesai</p>
                <h3 class="text-3xl font-bold text-[#00ac77]">
                    {{ $completedReports }}
                </h3>
            </div>
        </div>

        {{-- Tombol --}}
        <div>
            <a href="{{ route('reports.create') }}"
               class="inline-block text-white font-semibold px-5 py-3 rounded-xl shadow-sm"
               style="background-color: #00ac77;">
                + Buat Laporan Sampah
            </a>
        </div>

        {{-- Tabel Riwayat --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-[#003d3a]">Histori Laporan Terakhir</h3>
            </div>

            @if ($recentReports->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-white">
                            <tr class="border-b">
                                <th class="text-left px-5 py-3 font-semibold text-gray-700">Judul Laporan</th>
                                <th class="text-left px-5 py-3 font-semibold text-gray-700">Status</th>
                                <th class="text-left px-5 py-3 font-semibold text-gray-700">Tanggal</th>
                                <th class="text-left px-5 py-3 font-semibold text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentReports as $report)
                                <tr class="border-b last:border-b-0">
                                    <td class="px-5 py-3 font-medium text-gray-800">
                                        {{ $report->title }}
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
                                        <a href="{{ route('reports.show', $report) }}"
                                           class="font-semibold text-[#00ac77]">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 border-t bg-gray-50">
                    <a href="{{ route('reports.index') }}"
                       class="font-semibold text-[#003d3a]">
                        Lihat semua history laporan →
                    </a>
                </div>
            @else
                <div class="p-8 text-center">
                    <p class="text-gray-600 mb-4">
                        Belum ada laporan yang dikirim.
                    </p>

                    <a href="{{ route('reports.create') }}"
                       class="inline-block text-white font-semibold px-5 py-3 rounded-xl"
                       style="background-color: #00ac77;">
                        Buat Laporan Pertama
                    </a>
                </div>
            @endif
        </div>

    </div>
</x-app-layout>