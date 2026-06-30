<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl leading-tight text-[#003d3a]">
            Buat Laporan Sampah
        </h2>
    </x-slot>

    <div class="py-4 sm:py-6">
        <div class="max-w-3xl mx-auto px-3 sm:px-6 lg:px-8">

            <!-- CARD -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100
                        p-5 sm:p-8">

                <!-- TITLE -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-[#003d3a]">
                        Buat Laporan
                    </h1>

                    <p class="text-sm text-gray-500 mt-2">
                        Laporkan kondisi sampah yang ditemukan di lingkungan kampus.
                    </p>
                </div>

                <form action="{{ route('admin.reports.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6">

                    @csrf

                    <!-- JUDUL -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Laporan
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Contoh: Sampah menumpuk di dekat kantin"
                            required

                            class="w-full rounded-2xl border-gray-300
                            focus:border-[#00ac77]
                            focus:ring-[#00ac77]
                            px-4 py-4 text-base">
                        
                        @error('title')
                            <p class="text-sm text-red-500 mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- DESKRIPSI -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            placeholder="Jelaskan kondisi sampah yang ditemukan..."
                            required

                            class="w-full rounded-2xl border-gray-300
                            focus:border-[#00ac77]
                            focus:ring-[#00ac77]
                            px-4 py-4 text-base resize-none">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-sm text-red-500 mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- LOKASI -->
                    <!-- AREA KAMPUS -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Area Kampus
                        </label>

                        <select
                            name="location"
                            required

                            class="w-full rounded-2xl border-gray-300
                            focus:border-[#00ac77]
                            focus:ring-[#00ac77]
                            px-4 py-4 text-base">

                            <option value="">Pilih Area Kampus</option>

                            <option value="Gedung B1">Gedung B1</option>
                            <option value="Gedung B2">Gedung B2</option>
                            <option value="Gedung B3">Gedung B3</option>
                            <option value="Gedung B4">Gedung B4</option>
                            <option value="Kantin">Kantin</option>
                            <option value="Masjid">Masjid</option>
                            <option value="Mushola Wanita">Mushola Wanita</option>
                            <option value="Parkiran">Parkiran</option>
                            <option value="Area Pos Satpam">Area Pos Satpam</option>
                            <option value="Lainnya">Lainnya</option>

                        </select>

                        @error('location')
                            <p class="text-sm text-red-500 mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- DETAIL LOKASI -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Detail Lokasi
                        </label>

                        <input
                            type="text"
                            name="detail_location"
                            value="{{ old('detail_location') }}"
                            placeholder="Contoh: Lantai 1 dekat lift"

                            required

                            class="w-full rounded-2xl border-gray-300
                            focus:border-[#00ac77]
                            focus:ring-[#00ac77]
                            px-4 py-4 text-base">

                        @error('detail_location')
                            <p class="text-sm text-red-500 mt-2">
                                {{ $message }}
                            </p>
                        @enderror
</div>
                    <!-- FOTO -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Foto Sampah
                        </label>

                        <label
                            class="flex flex-col items-center justify-center
                            w-full rounded-2xl border-2 border-dashed
                            border-gray-300 bg-gray-50
                            p-6 cursor-pointer hover:bg-gray-100 transition">

                            <!-- Placeholder Upload -->
                            <div id="upload-placeholder" class="flex flex-col items-center">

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
                                    Upload foto sampah
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    JPG, JPEG, PNG
                                </p>

                            </div>

                            <input
                                id="photo"
                                type="file"
                                name="photo"
                                accept="image/*"
                                capture="environment"
                                class="hidden">

                            <img id="preview-image"
                                class="hidden rounded-xl w-full max-h-72 object-cover"
                                alt="Preview Foto">

                        </label>

                        @error('photo')
                            <p class="text-sm text-red-500 mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- BUTTON -->
                    <div class="pt-2">
                        <button
                            type="submit"

                            class="w-full bg-[#00ac77]
                            hover:bg-[#009268]
                            active:scale-[0.98]
                            text-white font-semibold
                            py-4 rounded-2xl
                            transition duration-200">

                            Simpan Laporan
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

<script>
document.getElementById('photo').addEventListener('change', function(event) {

    const file = event.target.files[0];

    if (file) {

        const preview = document.getElementById('preview-image');

        preview.src = URL.createObjectURL(file);

        preview.classList.remove('hidden');

        document.getElementById('upload-placeholder')
            .classList.add('hidden');
    }
});
</script>

</x-app-layout>
