<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#003d3a] leading-tight">
            Detail Tugas Laporan
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT -->
        <div class="lg:col-span-2 bg-white rounded-3xl
                    shadow-sm border border-gray-100 p-6">

            <!-- STATUS -->
            <div class="mb-4">

                @if ($report->status == 'diproses')

                    <span class="px-3 py-1 rounded-full
                        text-xs font-semibold
                        bg-blue-100 text-blue-700">

                        Diproses

                    </span>

                @elseif ($report->status == 'selesai')

                    <span class="px-3 py-1 rounded-full
                        text-xs font-semibold
                        text-white bg-[#00ac77]">

                        Selesai

                    </span>

                @elseif ($report->status == 'menunggu')

                    <span class="px-3 py-1 rounded-full
                        text-xs font-semibold
                        bg-yellow-100 text-yellow-700">

                        Menunggu

                    </span>

                @elseif ($report->status == 'ditolak')

                    <span class="px-3 py-1 rounded-full
                        text-xs font-semibold
                        bg-red-100 text-red-700">

                        Ditolak

                    </span>

                @endif

            </div>

            <!-- TITLE -->
            <h2 class="text-2xl font-bold
                    text-[#003d3a] leading-tight mb-2">

                {{ $report->title }}

            </h2>

            <!-- META -->
            <p class="text-sm text-gray-500 mb-6">

                Dilaporkan oleh
                {{ $report->reporter->name ?? '-' }}

                pada

                {{ $report->created_at->format('d M Y H:i') }}

            </p>

            <!-- LOCATION -->
            <div class="mb-6">

                <p class="text-sm font-semibold
                        text-gray-500 mb-2">

                    Lokasi

                </p>

                <div class="bg-[#f3fbf7]
                            border border-[#d9f5ea]
                            rounded-2xl p-4">

                    <p class="text-lg font-bold text-[#003d3a]">

                        {{ $report->location }}
                        @if($report->detail_location)
                            - {{ $report->detail_location }}
                        @endif

                    </p>

                </div>

            </div>

            <!-- DESCRIPTION -->
            <div class="mb-6">

                <p class="text-sm font-semibold
                        text-gray-500 mb-2">

                    Deskripsi

                </p>

                <p class="text-gray-700 leading-relaxed">

                    {{ $report->description }}

                </p>

            </div>

            <!-- FOTO SEBELUM -->
            @if ($report->photo)

                <div class="mb-6">

                    <p class="text-sm font-semibold text-gray-500 mb-2">
                        Foto Sebelum Dibersihkan
                    </p>

                    <img
                        src="{{ asset('storage/' . $report->photo) }}"
                        alt="Foto laporan"

                        class="w-full h-72 sm:h-96
                        object-cover rounded-2xl">

                </div>

            @endif

            <!-- FOTO SESUDAH -->
            @if ($report->after_photo)

                <div class="mb-6">

                    <p class="text-sm font-semibold text-gray-500 mb-2">
                        Foto Setelah Dibersihkan
                    </p>

                    <img
                        src="{{ asset('storage/' . $report->after_photo) }}"
                        alt="Foto setelah dibersihkan"

                        class="w-full h-72 sm:h-96
                        object-cover rounded-2xl">

                </div>

            @endif

        </div>

        <!-- RIGHT -->
        <div class="bg-white rounded-3xl
                    shadow-sm border border-gray-100
                    p-6 h-fit">

            <h3 class="font-bold text-xl
                    text-[#003d3a] mb-5">

                Aksi

            </h3>

            @if (session('success'))

                <div class="mb-4 p-4 rounded-2xl
                            bg-green-100 text-green-700
                            text-sm">

                    {{ session('success') }}

                </div>

            @endif

            @if ($report->status !== 'selesai')

                <form
                    action="{{ route('petugas.reports.completed', $report) }}"
                    method="POST"
                    enctype="multipart/form-data"

                    onsubmit="return confirm('Tandai laporan ini sebagai selesai?')">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">

                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Foto Setelah Dibersihkan
                        </label>

                        <label
                            class="flex flex-col items-center justify-center
                            w-full rounded-2xl border-2 border-dashed
                            border-gray-300 bg-gray-50
                            p-6 cursor-pointer hover:bg-gray-100 transition">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-10 h-10 text-[#00ac77] mb-3"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M3 16l4-4a3 3 0 014.243 0L15 16m-2-2l1-1a3 3 0 014.243 0L21 16m-6-13h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>

                            <p class="text-sm font-medium text-gray-700">
                                Upload Foto Hasil Pembersihan
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                JPG, JPEG, PNG
                            </p>

                            <input
                                id="after_photo"
                                type="file"
                                name="after_photo"
                                accept="image/*"
                                required
                                class="hidden">

                            <img
                                id="after_photo_preview"
                                class="hidden mt-4 rounded-xl w-full max-h-60 object-cover"
                                alt="Preview Foto">

                    </label>
                        @error('after_photo')
                            <p class="text-red-500 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <button
                        type="submit"

                        class="w-full text-white
                        font-semibold py-3.5
                        rounded-2xl transition
                        hover:opacity-90"

                        style="background-color: #00ac77;">

                        Tandai Selesai

                    </button>

                </form>

            @else

                <div class="p-4 rounded-2xl
                            bg-green-100 text-green-700
                            text-sm leading-relaxed">

                    Laporan ini sudah ditandai selesai.

                </div>

            @endif

            <!-- BACK BUTTON -->
            <div class="mt-4">

                <a href="{{ route('petugas.reports.history') }}"
                    class="inline-flex items-center justify-center
                    w-full px-4 py-3 rounded-2xl
                    border font-semibold transition

                    hover:bg-[#003d3a]
                    hover:text-white"

                    style="border-color: #003d3a; color: #003d3a;">

                    Kembali

                </a>

            </div>

        </div>

    </div>


    <script>
    document.getElementById('after_photo').addEventListener('change', function(e) {

        const file = e.target.files[0];

        if (file) {

            document.getElementById('after_photo_preview').src =
                URL.createObjectURL(file);

            document.getElementById('after_photo_preview')
                .classList.remove('hidden');

        }

    });
    </script>

</x-app-layout>