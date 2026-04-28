<x-app-layout>
    <x-slot name="header">
        Kelola Reservasi Masuk
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gradient-to-r from-blue-800 to-indigo-900 rounded-3xl p-8 sm:p-10 mb-8 shadow-xl relative overflow-hidden flex items-center">
                <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
                <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl mr-6 backdrop-blur-sm border border-white/10 shadow-inner shrink-0">📋</div>
                <div class="relative z-10">
                    <h2 class="text-3xl font-black text-white mb-1">Daftar Reservasi</h2>
                    <p class="text-blue-200 max-w-xl text-sm leading-relaxed">
                        Tinjau, setujui, atau tolak pengajuan jadwal dari pelanggan. Pastikan mengecek bukti pembayaran sebelum mengubah status menjadi disetujui.
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl border border-gray-100">
                <div class="p-6 sm:p-10">

                    @if (session('success'))
                        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-2xl mb-8 shadow-sm font-medium flex items-center">
                            <svg class="w-5 h-5 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto custom-scrollbar rounded-2xl border border-gray-50">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-widest border-b border-gray-100">
                                    <th class="p-5 font-black rounded-tl-2xl">Nama Pemain</th>
                                    <th class="p-5 font-black">Lapangan & Jadwal</th>
                                    <th class="p-5 font-black text-center">Status</th>
                                    <th class="p-5 font-black text-center rounded-tr-2xl">Aksi Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">

                               @forelse($bookings as $booking)
                                    <tr class="hover:bg-blue-50/30 transition duration-200 group">

                                        <td class="p-5">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold mr-3 shrink-0">
                                                    {{ substr($booking->user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <p class="font-bold text-gray-800">{{ $booking->user->name }}</p>
                                                    <p class="text-xs text-gray-500">{{ $booking->user->email ?? 'Member' }}</p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="p-5">
                                            <p class="font-bold text-gray-800">{{ $booking->court->name }}</p>
                                            <div class="flex items-center text-sm text-gray-500 mt-1">
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                {{ date('d M Y', strtotime($booking->tanggal_main)) }} |
                                                <span class="ml-1 font-medium text-blue-600 bg-blue-50 px-2 py-0.5 rounded">
                                                    {{ date('H:i', strtotime($booking->jam_mulai)) }} - {{ date('H:i', strtotime($booking->jam_selesai)) }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="p-5 text-center">
                                            @php
                                                $statusBersih = trim(strtolower($booking->status));
                                            @endphp

                                            @if ($statusBersih == 'pending')
                                                <span class="px-3 py-1.5 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-xl text-xs font-black uppercase tracking-wide shadow-sm">
                                                    Menunggu
                                                </span>
                                            @elseif($statusBersih == 'approved')
                                                <span class="px-3 py-1.5 bg-green-50 text-green-600 border border-green-200 rounded-xl text-xs font-black uppercase tracking-wide shadow-sm">
                                                    Disetujui
                                                </span>
                                            @else
                                                <span class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-xl text-xs font-black uppercase tracking-wide shadow-sm">
                                                    Ditolak
                                                </span>
                                            @endif
                                        </td>

                                        <td class="p-5">
                                            <div class="flex justify-center items-center space-x-2">

                                                <a href="{{ route('admin.booking.show', $booking->id) }}" title="Detail & Kasir" class="text-blue-600 hover:text-white bg-blue-50 hover:bg-blue-600 p-2.5 rounded-xl transition shadow-sm">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                </a>

                                                @if ($statusBersih == 'pending')
                                                    <form action="{{ route('admin.booking.update', $booking->id) }}" method="POST" class="inline-block">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="approved">
                                                        <button type="submit" title="Setujui Jadwal" class="text-green-600 hover:text-white bg-green-50 hover:bg-green-500 p-2.5 rounded-xl transition shadow-sm" onclick="return confirm('Setujui reservasi ini?');">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('admin.booking.update', $booking->id) }}" method="POST" class="inline-block">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="rejected">
                                                        <button type="submit" title="Tolak Jadwal" class="text-red-500 hover:text-white bg-red-50 hover:bg-red-500 p-2.5 rounded-xl transition shadow-sm" onclick="return confirm('Yakin ingin menolak reservasi ini?');">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        </button>
                                                    </form>
                                                @endif

                                                <form action="{{ route('admin.booking.destroy', $booking->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus Permanen" class="text-gray-400 hover:text-white bg-gray-50 hover:bg-gray-800 p-2.5 rounded-xl transition shadow-sm" onclick="return confirm('Hapus data reservasi ini secara permanen dari database?');">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-10 text-center">
                                            <div class="flex flex-col items-center justify-center text-gray-400">
                                                <svg class="w-16 h-16 mb-4 opacity-50 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                <p class="font-bold text-lg text-slate-500">Belum ada data reservasi masuk.</p>
                                                <p class="text-sm mt-1">Sistem akan menampilkannya di sini ketika ada pemain yang memesan.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
