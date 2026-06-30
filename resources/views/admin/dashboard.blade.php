<x-app-layout>
    <x-slot name="header">
        Dashboard Admin
    </x-slot>

    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
            <h2 class="text-2xl font-bold mb-2 text-[#00ac77]">
                Dashboard Admin GreenReport
            </h2>

            <p class="text-gray-600 max-w-3xl mx-auto">
                Kelola laporan sampah dan bantu menjaga kebersihan lingkungan kampus bersama GreenReport.
            </p>
        </div>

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

        <div>
            <a href="{{ route('admin.reports.index') }}"
               class="inline-block text-white font-semibold px-5 py-3 rounded-xl shadow-sm"
               style="background-color: #00ac77;">
                Lihat Semua Laporan
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-[#003d3a]">Laporan Terbaru</h3>
            </div>

            @if ($recentReports->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left px-5 py-3 font-semibold text-gray-700">Judul</th>
                                <th class="text-left px-5 py-3 font-semibold text-gray-700">Pelapor</th>
                                <th class="text-left px-5 py-3 font-semibold text-gray-700">Petugas</th>
                                <th class="text-left px-5 py-3 font-semibold text-gray-700">Status</th>
                                <th class="text-left px-5 py-3 font-semibold text-gray-700">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($recentReports as $report)
                                <tr class="border-b last:border-b-0">
                                    <td class="px-5 py-3 font-medium">
                                        {{ $report->title }}
                                    </td>

                                    <td class="px-5 py-3 text-gray-600">
                                        {{ $report->reporter->name ?? '-' }}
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
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold text-white bg-[#00ac77]">
                                                Selesai
                                            </span>
                                        @endif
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

    </div>
</x-app-layout>