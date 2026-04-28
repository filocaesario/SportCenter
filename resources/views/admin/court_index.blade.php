<x-app-layout>
    <x-slot name="header">
        Data Lapangan
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gradient-to-r from-blue-700 to-indigo-900 rounded-3xl p-8 sm:p-10 mb-8 shadow-xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between">
                <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>

                <div class="relative z-10 flex items-center mb-6 md:mb-0">
                    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl mr-6 backdrop-blur-sm border border-white/10 shadow-inner shrink-0">🏟️</div>
                    <div>
                        <h2 class="text-3xl font-black text-white mb-1">Koleksi Lapangan</h2>
                        <p class="text-blue-100 max-w-sm text-sm leading-relaxed">
                            Kelola gambar, atur harga sewa, dan perbarui status ketersediaan unit lapangan Anda.
                        </p>
                    </div>
                </div>

                <a href="{{ route('admin.court.create') }}" class="relative z-10 shrink-0 bg-[#10B981] hover:bg-[#059669] text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl transition transform hover:-translate-y-1 active:scale-95 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Tambah Lapangan Baru
                </a>
            </div>

            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-[#10B981] text-green-800 p-4 rounded-2xl mb-8 shadow-sm font-medium flex items-center">
                    <svg class="w-5 h-5 mr-3 text-[#10B981]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                @forelse($courts as $court)
                    <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden border border-gray-100 flex flex-col h-full group hover:shadow-2xl transition duration-300">

                        <div class="relative overflow-hidden">
                            @if ($court->image)
                                <img src="{{ asset('storage/' . $court->image) }}" alt="{{ $court->name }}"
                                    class="w-full h-56 object-cover transform group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-56 bg-gradient-to-br from-gray-100 to-gray-200 flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-16 h-16 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="font-bold tracking-widest uppercase text-xs">Tanpa Foto</span>
                                </div>
                            @endif

                            <div class="absolute top-4 right-4">
                                @if ($court->status == 'tersedia')
                                    <span class="px-3 py-1.5 bg-white/90 backdrop-blur-sm text-green-700 text-[10px] font-black uppercase tracking-widest rounded-full shadow-sm flex items-center">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5 animate-pulse"></span>
                                        Tersedia
                                    </span>
                                @elseif($court->status == 'perbaikan')
                                    <span class="px-3 py-1.5 bg-white/90 backdrop-blur-sm text-orange-700 text-[10px] font-black uppercase tracking-widest rounded-full shadow-sm flex items-center">
                                        <span class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-1.5"></span>
                                        Perbaikan
                                    </span>
                                @else
                                    <span class="px-3 py-1.5 bg-white/90 backdrop-blur-sm text-blue-700 text-[10px] font-black uppercase tracking-widest rounded-full shadow-sm flex items-center">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-1.5"></span>
                                        Coming Soon
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="p-6 flex flex-col flex-grow">

                            <div class="mb-4">
                                <p class="text-xs font-bold text-blue-600 uppercase tracking-widest mb-1 flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                    {{ $court->category }}
                                </p>
                                <h3 class="text-2xl font-black text-gray-800 leading-tight">{{ $court->name }}</h3>
                            </div>

                            <div class="mt-auto pt-5 border-t border-gray-100 flex justify-between items-end">

                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-0.5">Harga Sewa</p>
                                    <p class="text-xl font-black text-[#4A3728]">
                                        Rp {{ number_format($court->harga_per_jam, 0, ',', '.') }}<span class="text-sm font-medium text-gray-400">/jam</span>
                                    </p>
                                </div>

                                <a href="{{ route('admin.reviews.index') }}" title="Lihat Ulasan Pengguna" class="flex items-center space-x-1 text-yellow-500 hover:text-yellow-600 transition duration-200 bg-yellow-50 px-2 py-1 rounded-lg">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.368-2.448a1 1 0 00-1.175 0l-3.368 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.05 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" />
                                    </svg>
                                    <span class="font-black text-sm">4.8</span>
                                </a>
                            </div>

                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <a href="{{ route('admin.court.edit', $court->id) }}"
                                    class="flex items-center justify-center bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white py-2.5 rounded-xl transition duration-200 font-bold text-sm shadow-sm">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit
                                </a>

                                <form action="{{ route('admin.court.destroy', $court->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus lapangan ini secara permanen?')" class="w-full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full flex items-center justify-center bg-red-50 hover:bg-red-500 text-red-500 hover:text-white py-2.5 rounded-xl transition duration-200 font-bold text-sm shadow-sm">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 bg-white rounded-3xl shadow-sm border-2 border-dashed border-gray-200 flex flex-col items-center">
                        <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mb-4 text-4xl shadow-inner">📭</div>
                        <p class="font-black text-gray-500 text-xl mb-4">Belum ada lapangan yang ditambahkan.</p>
                        <a href="{{ route('admin.court.create') }}"
                            class="bg-[#10B981] hover:bg-[#059669] text-white px-8 py-3 rounded-2xl font-black uppercase tracking-widest shadow-lg transition">
                            Tambah Lapangan Sekarang
                        </a>
                    </div>
                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>
