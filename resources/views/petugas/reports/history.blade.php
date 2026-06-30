<x-app-layout>

    <x-slot name="header">
            Riwayat Tugas

    </x-slot>

    <div class="space-y-4">

        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <form method="GET" action="{{ route('petugas.reports.history') }}">
                <div class="flex items-center gap-3">

                    <label class="text-sm font-medium text-gray-700">
                        Filter:
                    </label>

                    <select name="filter"
                        onchange="this.form.submit()"
                        class="rounded-xl border-gray-300 text-sm focus:border-[#00ac77] focus:ring-[#00ac77]">

                        <option value=""
                            {{ request('filter') == null ? 'selected' : '' }}>
                            Semua
                        </option>

                        <option value="today"
                            {{ request('filter') == 'today' ? 'selected' : '' }}>
                            Hari Ini
                        </option>

                        <option value="week"
                            {{ request('filter') == 'week' ? 'selected' : '' }}>
                            Minggu Ini
                        </option>

                        <option value="Month"
                            {{ request('filter') == 'Month' ? 'selected' : '' }}>
                            Bulan ini
                        </option>

                    </select>

                </div>
            </form>
        </div>

        @if ($reports->count() > 0)

            @foreach ($reports as $report)

                <div class="bg-white rounded-3xl
                            shadow-sm border border-gray-100
                            p-5">

                    <!-- STATUS -->
                    <div class="mb-4">

                        @if ($report->status == 'diproses')

                            <span class="inline-flex items-center
                                px-3 py-1 rounded-full
                                text-xs font-semibold
                                bg-blue-100 text-blue-700">

                                Diproses

                            </span>

                        @elseif ($report->status == 'selesai')

                            <span class="inline-flex items-center
                                px-3 py-1 rounded-full
                                text-xs font-semibold
                                text-white bg-[#00ac77]">

                                Selesai

                            </span>

                        @else

                            <span class="inline-flex items-center
                                px-3 py-1 rounded-full
                                text-xs font-semibold
                                bg-yellow-100 text-yellow-700">

                                Menunggu

                            </span>

                        @endif

                    </div>

                    <!-- TITLE -->
                    <h3 class="text-xl font-bold
                            text-[#003d3a]
                            leading-tight mb-3">

                        {{ $report->title }}

                    </h3>

                    <!-- LOCATION -->
                    <div class="bg-[#f3fbf7]
                                border border-[#d9f5ea]
                                rounded-2xl p-4 mb-4">

                        <p class="text-sm text-gray-500 mb-1">
                            Lokasi
                        </p>

                        <p class="font-bold text-[#003d3a]">

                            📍 {{ $report->location }}
                            @if($report->detail_location)
                                - {{ $report->detail_location }}
                            @endif

                        </p>

                    </div>

                    <!-- META -->
                    <div class="space-y-1 text-sm text-gray-500">

                        <p>
                            Pelapor:
                            {{ $report->reporter->name ?? '-' }}
                        </p>

                        <p>
                            {{ $report->created_at->format('d M Y H:i') }}
                        </p>

                    </div>

                    <!-- BUTTON -->
                    <div class="mt-5">

                        <a href="{{ route('petugas.reports.show', $report) }}"
                            class="inline-flex items-center justify-center
                            px-5 py-3 rounded-2xl
                            bg-[#003d3a]
                            hover:bg-[#002b29]
                            text-white text-sm font-semibold
                            transition">

                            Lihat Detail

                        </a>

                    </div>

                </div>

            @endforeach

        @else

            <div class="bg-white rounded-3xl
                        border border-gray-100
                        shadow-sm p-8 text-center">

                <p class="text-gray-500">
                    Belum ada laporan yang ditugaskan kepada Anda.
                </p>

            </div>

        @endif

    </div>

</x-app-layout>
