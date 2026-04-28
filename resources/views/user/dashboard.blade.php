<x-app-layout>
    <div class="py-12 bg-[#F8FAFC] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 md:p-10 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-50 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>

                <div class="relative z-10 text-center md:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-amber-50 text-[#4A3728] text-xs font-bold rounded-full mb-4 border border-amber-100 tracking-wide uppercase">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span> Pemain Aktif
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-gray-800 tracking-tight mb-2">
                        Halo, <span class="text-[#10B981]">{{ Auth::user()->name }}</span>! 👋
                    </h2>
                    <p class="text-gray-500 font-medium">Siap untuk mencetak gol atau smash terbaikmu hari ini?</p>
                </div>

                <div class="relative z-10 shrink-0">
                    <a href="{{ route('user.booking') }}" class="inline-flex items-center justify-center px-8 py-4 bg-[#10B981] text-white font-bold rounded-2xl hover:bg-emerald-600 hover:shadow-lg transition-all duration-300 gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Pesan Lapangan Baru
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-1 space-y-8">

                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex items-center gap-5">
                        <div class="w-16 h-16 bg-[#F8FAFC] rounded-2xl flex items-center justify-center shrink-0">
                            <span class="text-2xl">🎟️</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total Pesanan</p>
                            @php
                                // Hanya hitung yang tidak disembunyikan (is_visible_user != 0)
                                $totalBooking = \App\Models\Booking::where('user_id', Auth::id())
                                    ->where('is_visible_user', '!=', 0)
                                    ->count();
                            @endphp
                            <h3 class="text-3xl font-black text-[#4A3728]">{{ $totalBooking }} <span class="text-sm font-medium text-gray-400">Kali</span></h3>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex items-center gap-5">
                        <div class="w-16 h-16 bg-[#F8FAFC] rounded-2xl flex items-center justify-center shrink-0">
                            <span class="text-2xl">🏆</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Selesai Main</p>
                            @php
                                // Hanya hitung yang disetujui DAN tidak disembunyikan
                                $totalApproved = \App\Models\Booking::where('user_id', Auth::id())
                                    ->where('status', 'approved')
                                    ->where('is_visible_user', '!=', 0)
                                    ->count();
                            @endphp
                            <h3 class="text-3xl font-black text-[#4A3728]">{{ $totalApproved }} <span class="text-sm font-medium text-gray-400">Kali</span></h3>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 h-full flex flex-col">
                        <div class="p-6 md:p-8 border-b border-gray-50 flex justify-between items-center shrink-0">
                            <div>
                                <h3 class="text-xl font-black text-gray-800">Jadwal Terdekatmu</h3>
                                <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-wider">Menunggu Waktu Main</p>
                            </div>
                            <a href="{{ route('user.history') }}" class="text-sm font-bold text-[#10B981] hover:text-emerald-700 bg-emerald-50 px-4 py-2 rounded-xl transition">Lihat Semua</a>
                        </div>

                        <div class="p-6 md:p-8 flex-grow flex flex-col justify-center">
                            @php
                                // Ambil jadwal yang disetujui, belum lewat tanggalnya, DAN tidak disembunyikan
                                $jadwalTerdekat = \App\Models\Booking::with('court')
                                    ->where('user_id', Auth::id())
                                    ->where('status', 'approved')
                                    ->where('is_visible_user', '!=', 0)
                                    ->whereDate('tanggal_main', '>=', \Carbon\Carbon::today())
                                    ->orderBy('tanggal_main', 'asc')
                                    ->first();
                            @endphp

                            @if($jadwalTerdekat)
                                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                                    <div class="w-24 shrink-0 bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm flex flex-col text-center">
                                        <div class="bg-red-500 text-white text-[10px] font-black py-1.5 uppercase tracking-widest border-b border-red-600">
                                            {{ \Carbon\Carbon::parse($jadwalTerdekat->tanggal_main)->translatedFormat('F') }}
                                        </div>
                                        <div class="py-3 bg-white">
                                            <span class="text-3xl font-black text-gray-800 leading-none block mb-1">{{ \Carbon\Carbon::parse($jadwalTerdekat->tanggal_main)->format('d') }}</span>
                                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($jadwalTerdekat->tanggal_main)->translatedFormat('l') }}</span>
                                        </div>
                                    </div>
                                    <div class="text-center sm:text-left flex-grow">
                                        <div class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest border border-gray-200 text-gray-500 mb-2 gap-1.5">
                                            <span>🏅</span> {{ $jadwalTerdekat->court->category ?? 'Lapangan' }}
                                        </div>
                                        <h4 class="text-xl font-black text-gray-800 mb-1">{{ $jadwalTerdekat->court->name }}</h4>
                                        <div class="flex items-center justify-center sm:justify-start gap-1.5 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100 mt-3 w-fit mx-auto sm:mx-0">
                                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span class="text-sm font-bold text-gray-500">{{ \Carbon\Carbon::parse($jadwalTerdekat->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwalTerdekat->jam_selesai)->format('H:i') }} WIB</span>
                                        </div>
                                    </div>
                                    <div class="shrink-0 mt-4 sm:mt-0">
                                        <a href="{{ url('/user/booking/' . $jadwalTerdekat->id . '/struk') }}" class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-50 text-[#10B981] hover:bg-[#10B981] hover:text-white transition shadow-sm" title="Lihat Struk">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100">
                                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-700 mb-1">Belum ada jadwal</h4>
                                    <p class="text-sm text-gray-400 mb-4">Ayo pesan lapangan dan mulai berkeringat!</p>
                                    <a href="{{ route('user.booking') }}" class="inline-flex text-sm font-bold text-[#10B981] hover:underline">Pesan Lapangan &rarr;</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
