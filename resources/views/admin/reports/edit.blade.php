<x-app-layout>
    <x-slot name="header">
        Edit Laporan
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.reports.update', $report) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Judul Laporan
                </label>

                <input 
                    type="text" 
                    name="title" 
                    value="{{ old('title', $report->title) }}"
                    class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 px-4 py-3"
                    required
                >

                @error('title')
                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Deskripsi
                </label>

                <textarea 
                    name="description" 
                    rows="5"
                    class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 px-4 py-3"
                    required
                >{{ old('description', $report->description) }}</textarea>

                @error('description')
                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Area Kampus
                </label>

                <select
                    name="location"
                    class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 px-4 py-3"
                    required>

                    <option value="Gedung B1" {{ old('location', $report->location) == 'Gedung B1' ? 'selected' : '' }}>Gedung B1</option>
                    <option value="Gedung B2" {{ old('location', $report->location) == 'Gedung B2' ? 'selected' : '' }}>Gedung B2</option>
                    <option value="Gedung B3" {{ old('location', $report->location) == 'Gedung B3' ? 'selected' : '' }}>Gedung B3</option>
                    <option value="Gedung B4" {{ old('location', $report->location) == 'Gedung B4' ? 'selected' : '' }}>Gedung B4</option>
                    <option value="Kantin" {{ old('location', $report->location) == 'Kantin' ? 'selected' : '' }}>Kantin</option>
                    <option value="Masjid" {{ old('location', $report->location) == 'Masjid' ? 'selected' : '' }}>Masjid</option>
                    <option value="Mushola Wanita" {{ old('location', $report->location) == 'Mushola Wanita' ? 'selected' : '' }}>Mushola Wanita</option>
                    <option value="Parkiran" {{ old('location', $report->location) == 'Parkiran' ? 'selected' : '' }}>Parkiran</option>
                    <option value="Area Pos Satpam" {{ old('location', $report->location) == 'Area Pos Satpam' ? 'selected' : '' }}>Area Pos Satpam</option>
                    <option value="Lainnya" {{ old('location', $report->location) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>

                </select>

                @error('location')
                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Detail Lokasi
                </label>

                <input
                    type="text"
                    name="detail_location"
                    value="{{ old('detail_location', $report->detail_location) }}"
                    placeholder="Contoh: Lantai 1 dekat lift"

                    class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 px-4 py-3"
                    required>

                @error('detail_location')
                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Status
                </label>

                <select 
                    name="status"
                    class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 px-4 py-3"
                    required
                >
                    <option value="menunggu" {{ old('status', $report->status) == 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>
                    <option value="diproses" {{ old('status', $report->status) == 'diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>
                    <option value="selesai" {{ old('status', $report->status) == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                    <option value="ditolak" {{ old('status', $report->status) == 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>

                @error('status')
                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Foto Sampah
                </label>

                @if ($report->photo)
                    <img 
                        src="{{ asset('storage/' . $report->photo) }}"
                        class="w-48 rounded-xl mb-3"
                        alt="Foto laporan"
                    >
                @endif

                <input 
                    type="file" 
                    name="photo" 
                    accept="image/*"
                    class="w-full rounded-xl border border-gray-300 p-3 text-sm bg-gray-50"
                >

                <p class="text-xs text-gray-500 mt-2">
                    Kosongkan jika tidak ingin mengganti foto.
                </p>

                @error('photo')
                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <button 
                    type="submit"
                    class="text-white font-semibold px-5 py-3 rounded-xl"
                    style="background-color: #00ac77;"
                >
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.reports.show', $report) }}"
                   class="text-center font-semibold px-5 py-3 rounded-xl border"
                   style="border-color: #003d3a; color: #003d3a;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>