<x-app-layout>

    <x-slot name="header">

        <h2 class="font-bold text-2xl text-[#003d3a] leading-tight">
            Detail Laporan
        </h2>

    </x-slot>

    <div class="py-5">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white border border-gray-100
                        shadow-sm rounded-3xl
                        p-5 sm:p-7">

                <!-- STATUS -->
                <div class="mb-4">

                    <span class="inline-flex items-center
                        text-xs font-semibold
                        px-3 py-1 rounded-full

                        @if($report->status == 'menunggu')
                            bg-yellow-100 text-yellow-700

                        @elseif($report->status == 'diproses')
                            bg-blue-100 text-blue-700

                        @elseif($report->status == 'ditolak')
                            bg-red-100 text-red-700

                        @else
                            bg-green-100 text-green-700
                        @endif">

                        {{ ucfirst($report->status) }}

                    </span>

                </div>

                <!-- TITLE -->
                <h3 class="text-2xl font-bold
                        text-[#003d3a]
                        leading-tight">

                    {{ $report->title }}

                </h3>

                <!-- META -->
                <p class="text-sm text-gray-500 mt-2 leading-relaxed">

                    {{ $report->location }}

                    @if($report->detail_location)
                        - {{ $report->detail_location }}
                    @endif

                    •

                    {{ $report->created_at->format('d M Y H:i') }}

                </p>

                <!-- DESCRIPTION -->
                <div class="mt-5">

                    <p class="text-gray-700 leading-relaxed">

                        {{ $report->description }}

                    </p>

                </div>

                <!-- FOTO BEFORE & AFTER -->
                @if ($report->photo || $report->after_photo)

                    <div class="mt-8">

                        <h4 class="text-lg font-bold text-[#003d3a] mb-4">
                            Dokumentasi
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            @if ($report->photo)

                                <div>

                                    <h5 class="text-sm font-semibold text-[#00ac77] mb-3">
                                        Sebelum Dibersihkan
                                    </h5>

                                    <img
                                        src="{{ asset('storage/' . $report->photo) }}"
                                        alt="Foto sebelum dibersihkan"

                                        class="w-full h-64 object-cover rounded-2xl border border-gray-100">

                                </div>

                            @endif

                            @if ($report->after_photo)

                                <div>

                                    <h5 class="text-sm font-semibold text-[#00ac77] mb-3">
                                        Setelah Dibersihkan
                                    </h5>

                                    <img
                                        src="{{ asset('storage/' . $report->after_photo) }}"
                                        alt="Foto setelah dibersihkan"

                                        class="w-full h-64 object-cover rounded-2xl border border-gray-100">

                                </div>

                            @endif

                        </div>

                    </div>

                @endif

                <!-- BUTTON -->
                <div class="mt-7">

                    <a href="{{ route('reports.index') }}"
                        class="inline-flex items-center justify-center
                        px-5 py-3 rounded-2xl
                        bg-[#003d3a]
                        hover:bg-[#002b29]
                        text-white text-sm font-semibold
                        transition">

                        Kembali

                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>