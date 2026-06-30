<x-app-layout> 

    <x-slot name="header">

        <h2 class="font-bold text-2xl text-[#003d3a]">
            Riwayat Laporan
        </h2>

    </x-slot>

    <div class="py-4">

        <div class="max-w-3xl mx-auto px-4">

            @if (session('success'))

                <div class="mb-4 bg-green-100 text-green-700
                            px-4 py-3 rounded-2xl text-sm">

                    {{ session('success') }}

                </div>

            @endif

            @forelse ($reports as $report)

                <div class="bg-white rounded-2xl
                            border border-gray-100
                            p-5 mb-3">

                    <!-- STATUS -->
                    <div class="mb-3">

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
                    <h3 class="text-lg font-bold
                            text-[#003d3a] leading-tight">

                        {{ $report->title }}

                    </h3>

                    <!-- META -->
                    
                    <!-- <div class="text-sm text-gray-500 mt-1">

                        <p>
                            {{ $report->location }}
                        </p>

                        @if($report->detail_location)
                            <p>
                                {{ $report->detail_location }}
                            </p>
                        @endif

                        <p class="mt-1">
                            {{ $report->created_at->format('d M Y H:i') }}
                        </p>

                    </div> -->
                    <p class="text-sm text-gray-500 mt-1">

                        {{ $report->location }}

                         @if($report->detail_location)
                            - {{ $report->detail_location }}
                          @endif
                        •

                        {{ $report->created_at->format('d M Y H:i') }}

                    </p>

                    <!-- DESCRIPTION -->
                    <p class="text-sm text-gray-600
                            leading-relaxed mt-4">

                        {{ Str::limit($report->description, 80) }}

                    </p>

                    <!-- DETAIL -->

                    <div class="mt-5">

                        <a href="{{ route('reports.show', $report) }}"
                            class="inline-flex items-center justify-center
                            px-4 py-2 rounded-xl
                            border border-[#00ac77]
                            text-[#00ac77]
                            text-sm font-semibold
                            hover:bg-[#00ac77]
                            hover:text-white
                            transition">

                            Lihat Detail

                        </a>

                    </div>

                </div>

            @empty

                <div class="bg-white rounded-2xl
                            border border-gray-100
                            p-8 text-center">

                    <p class="text-gray-500 mb-5">
                        Belum ada laporan.
                    </p>

                    <a href="{{ route('reports.create') }}"
                        class="inline-flex items-center
                        px-5 py-3 rounded-2xl
                        text-white font-medium"
                        style="background-color: #00ac77;">

                        Buat Laporan

                    </a>

                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>