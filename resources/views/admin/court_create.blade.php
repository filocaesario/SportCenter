<x-app-layout>
    <x-slot name="header">
        Tambah Lapangan Baru
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div
                class="bg-gradient-to-r from-blue-700 to-indigo-900 rounded-3xl p-8 sm:p-10 mb-8 shadow-xl relative overflow-hidden flex items-center">
                <div
                    class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none">
                </div>
                <div
                    class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl mr-6 backdrop-blur-sm border border-white/10 shadow-inner shrink-0">
                    ✨</div>
                <div class="relative z-10">
                    <h2 class="text-3xl font-black text-white mb-1">Tambah Lapangan</h2>
                    <p class="text-blue-200 max-w-xl text-sm leading-relaxed">
                        Masukkan detail unit lapangan baru yang akan disewakan. Pastikan mengisi harga dan foto yang
                        menarik agar pemain tertarik melakukan booking.
                    </p>
                </div>
            </div>

            <div
                class="bg-white overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl border border-gray-100 p-8 sm:p-10">

                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-5 rounded-2xl mb-8 shadow-sm">
                        <div class="flex items-center mb-2">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="font-bold">Terdapat Kesalahan Pengisian:</span>
                        </div>
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.court.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-8">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                       <div class="space-y-6">

                            <div>
                                <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Nama Lapangan <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}"
                                    class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-20 transition bg-gray-50 py-3 font-bold text-gray-800"
                                    required placeholder="Contoh: Lapangan Futsal A">
                            </div>

                            <div>
                                <label for="category" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Kategori <span class="text-red-500">*</span></label>
                                <select name="category" id="category"
                                    class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-20 transition bg-gray-50 py-3 font-bold text-gray-800"
                                    required>
                                    <option value="" disabled selected>-- Pilih Kategori --</option>
                                    <option value="futsal" {{ old('category') == 'futsal' ? 'selected' : '' }}>⚽ Futsal</option>
                                    <option value="badminton" {{ old('category') == 'badminton' ? 'selected' : '' }}>🏸 Badminton</option>
                                    <option value="basket" {{ old('category') == 'basket' ? 'selected' : '' }}>🏀 Basket</option>
                                    <option value="voli" {{ old('category') == 'voli' ? 'selected' : '' }}>🏐 Voli</option>
                                    <option value="tenis" {{ old('category') == 'tenis' ? 'selected' : '' }}>🎾 Tenis</option>
                                </select>
                            </div>

                            <div>
                                <label for="harga_per_jam" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Harga Sewa / Jam (Rp) <span class="text-red-500">*</span></label>
                                <input type="number" name="harga_per_jam" id="harga_per_jam" value="{{ old('harga_per_jam') }}"
                                    class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-20 transition bg-gray-50 py-3 font-black text-blue-700"
                                    required placeholder="Contoh: 100000">
                            </div>

                            <div>
                                <label for="status" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Status Ketersediaan <span class="text-red-500">*</span></label>
                                <select name="status" id="status"
                                    class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-20 transition bg-gray-50 py-3 font-bold text-gray-800"
                                    required>
                                    <option value="" disabled selected>-- Pilih Status Awal --</option>
                                    <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>✅ Tersedia (Siap Sewa)</option>
                                    <option value="perbaikan" {{ old('status') == 'perbaikan' ? 'selected' : '' }}>🛠️ Perbaikan (Maintenance)</option>
                                    <option value="coming_soon" {{ old('status') == 'coming_soon' ? 'selected' : '' }}>⏳ Coming Soon (Belum Buka)</option>
                                </select>
                            </div>

                        </div>

                        <div class="space-y-6">

                            <div
                                class="w-full h-48 bg-blue-50/50 rounded-2xl border-2 border-dashed border-blue-200 flex flex-col items-center justify-center text-blue-400">
                                <svg class="w-12 h-12 mb-3 opacity-50 text-blue-500" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                                <span class="font-black text-sm uppercase tracking-widest text-blue-500">Upload Foto
                                    Lapangan</span>
                                <span class="text-[10px] font-medium text-blue-400 mt-1">Format: JPG, PNG, JPEG (Max
                                    2MB)</span>
                            </div>

                            <div>
                                <label for="image"
                                    class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Pilih
                                    File Gambar</label>
                                <input type="file" name="image" id="image" accept="image/*"
                                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition border border-gray-200 rounded-xl bg-gray-50 p-1 cursor-pointer">
                            </div>

                        </div>
                    </div>

                    <div class="pt-8 mt-8 border-t border-gray-100 flex flex-col sm:flex-row gap-4 justify-end">
                        <a href="{{ route('admin.court.index') }}"
                            class="w-full sm:w-auto px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-sm rounded-2xl transition duration-200 uppercase tracking-widest text-center">
                            Batal Kembali
                        </a>

                        <button type="submit"
                            class="w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white font-black text-sm rounded-2xl shadow-lg transition transform hover:-translate-y-0.5 active:scale-95 uppercase tracking-widest flex justify-center items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Simpan Data Lapangan Baru
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
