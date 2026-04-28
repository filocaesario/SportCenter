<x-app-layout>
    <x-slot name="header">
        Riwayat Booking
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gradient-to-r from-[#4A3728] to-[#2E2218] rounded-3xl p-8 sm:p-10 mb-8 shadow-xl relative overflow-hidden">
                <div class="absolute left-0 top-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -ml-10 -mt-10"></div>
                <div class="relative z-10 flex items-center">
                    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl mr-6 backdrop-blur-sm border border-white/10 shadow-inner">📜</div>
                    <div>
                        <h2 class="text-3xl font-black text-white mb-1">Catatan Permainanmu</h2>
                        <p class="text-gray-300 max-w-xl text-sm leading-relaxed">
                            Pantau semua aktivitas dan status pemesanan lapangan Anda. Klik detail atau struk untuk melihat informasi lebih lanjut.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl border border-gray-100">
                <div class="p-6 sm:p-10 text-gray-900">

                    @if (session('success'))
                        <div class="bg-green-50 border-l-4 border-[#10B981] text-green-800 p-4 rounded-2xl mb-8 shadow-sm font-medium flex items-center">
                            <svg class="w-5 h-5 mr-3 text-[#10B981]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto custom-scrollbar rounded-2xl border border-gray-50">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-[#fbf9f6] text-[#4A3728] text-xs uppercase tracking-widest border-b border-gray-100">
                                    <th class="p-5 font-black rounded-tl-2xl">Lapangan</th>
                                    <th class="p-5 font-black">Tanggal Main</th>
                                    <th class="p-5 font-black">Waktu</th>
                                    <th class="p-5 font-black text-center">Status</th>
                                    <th class="p-5 font-black text-center rounded-tr-2xl">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($bookings as $booking)
                                    <tr class="hover:bg-gray-50/50 transition duration-200 group">
                                        <td class="p-5 font-bold text-gray-800">{{ $booking->court->name }}</td>
                                        <td class="p-5 text-gray-600 font-medium">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                {{ date('d M Y', strtotime($booking->tanggal_main)) }}
                                            </div>
                                        </td>
                                        <td class="p-5 text-gray-600 font-medium">
                                            <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm border border-gray-200">
                                                {{ date('H:i', strtotime($booking->jam_mulai)) }} - {{ date('H:i', strtotime($booking->jam_selesai)) }}
                                            </span>
                                        </td>

                                        <td class="p-5 text-center">
                                            @php
                                                $statusBersih = trim(strtolower($booking->status));
                                            @endphp

                                            @if ($statusBersih == 'pending')
                                                <span class="px-3 py-1.5 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-xl text-xs font-black uppercase tracking-wide shadow-sm">
                                                    ⏳ Menunggu
                                                </span>
                                            @elseif($statusBersih == 'approved')
                                                <span class="px-3 py-1.5 bg-green-50 text-[#10B981] border border-[#10B981]/30 rounded-xl text-xs font-black uppercase tracking-wide shadow-sm">
                                                    ✅ Disetujui
                                                </span>
                                            @else
                                                <span class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-xl text-xs font-black uppercase tracking-wide shadow-sm">
                                                    ❌ Ditolak
                                                </span>
                                            @endif
                                        </td>

                                        <td class="p-5">
                                            <div class="flex justify-center items-center space-x-2 opacity-90 group-hover:opacity-100 transition">

                                                <a href="{{ route('user.booking.receipt', $booking->id) }}"
                                                    class="text-[#059669] hover:text-white font-bold bg-[#10B981]/10 hover:bg-[#10B981] px-4 py-2 rounded-xl transition shadow-sm text-sm flex items-center">
                                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                    Struk
                                                </a>

                                                @if ($booking->status == 'pending')
                                                    <a href="{{ route('user.booking.edit', $booking->id) }}"
                                                        title="Edit Jadwal"
                                                        class="text-blue-600 hover:text-white bg-blue-50 hover:bg-blue-500 p-2.5 rounded-xl transition duration-200 shadow-sm">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                    </a>

                                                    <form action="{{ route('user.booking.destroy', $booking->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin membatalkan jadwal ini?');"
                                                        class="inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" title="Batalkan Pesanan"
                                                            class="text-red-500 hover:text-white bg-red-50 hover:bg-red-500 p-2.5 rounded-xl transition duration-200 shadow-sm">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('user.booking.hide', $booking->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Hapus pesanan ini dari layar riwayat Anda?');"
                                                        class="inline-block">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" title="Hapus dari Riwayat"
                                                            class="text-gray-400 hover:text-white bg-gray-50 hover:bg-gray-800 p-2.5 rounded-xl transition duration-200 shadow-sm">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-10 text-center">
                                            <div class="flex flex-col items-center justify-center text-gray-400">
                                                <svg class="w-16 h-16 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                                <p class="font-bold text-lg text-gray-500">Belum ada riwayat booking.</p>
                                                <p class="text-sm mt-1">Ayo pesan lapangan pertamamu sekarang!</p>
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
