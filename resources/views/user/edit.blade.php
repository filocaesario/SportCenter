<x-app-layout>
    <x-slot name="header">
        Ubah Jadwal Booking
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gradient-to-r from-[#4A3728] to-[#2E2218] rounded-3xl p-8 sm:p-10 mb-8 shadow-xl relative overflow-hidden">
                <div class="absolute right-0 bottom-0 w-40 h-40 bg-white/5 rounded-full blur-2xl -mr-10 -mb-10"></div>
                <div class="relative z-10 flex items-center">
                    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl mr-6 backdrop-blur-sm border border-white/10 shadow-inner">✏️</div>
                    <div>
                        <h2 class="text-3xl font-black text-white mb-1">Ubah Jadwal</h2>
                        <p class="text-gray-300 max-w-xl text-sm leading-relaxed">
                            Ada perubahan rencana? Silakan sesuaikan kembali lapangan atau jam bermain Anda di bawah ini sebelum statusnya disetujui.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl border border-gray-100 p-8 sm:p-10">

                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-5 rounded-2xl mb-8 shadow-sm">
                        <div class="flex items-center mb-2">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-bold">Terdapat Kesalahan:</span>
                        </div>
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('user.booking.update', $booking->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="court_id" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Pilih Lapangan Baru</label>
                        <select name="court_id" id="court_id"
                            class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-[#10B981] focus:ring focus:ring-[#10B981] focus:ring-opacity-20 transition bg-gray-50 py-3"
                            required>
                            <option value="">-- Silakan Pilih Lapangan --</option>

                            @foreach ($courts as $court)
                                @if ($court->status == 'tersedia' || $court->id == $booking->court_id)
                                    <option value="{{ $court->id }}" {{ $booking->court_id == $court->id ? 'selected' : '' }}>
                                        ✅ {{ $court->name }} ({{ $court->category }}) - Rp {{ number_format($court->harga_per_jam, 0, ',', '.') }}/jam
                                    </option>
                                @elseif($court->status == 'perbaikan')
                                    <option value="{{ $court->id }}" disabled class="bg-gray-200 text-gray-400">
                                        🛠️ {{ $court->name }} - (SEDANG PERBAIKAN)
                                    </option>
                                @elseif($court->status == 'coming_soon')
                                    <option value="{{ $court->id }}" disabled class="bg-gray-200 text-gray-400">
                                        ⏳ {{ $court->name }} - (COMING SOON)
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tanggal_main" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Tanggal Main</label>
                        <input type="date" name="tanggal_main" id="tanggal_main" value="{{ $booking->tanggal_main }}"
                            class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-[#10B981] focus:ring focus:ring-[#10B981] focus:ring-opacity-20 transition bg-gray-50 py-3"
                            required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-[#fbf9f6] p-6 rounded-2xl border border-gray-100">
                        <div>
                            <label for="jam_mulai" class="block text-xs font-bold text-[#4A3728] uppercase tracking-widest mb-2">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="jam_mulai" value="{{ date('H:i', strtotime($booking->jam_mulai)) }}"
                                class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-[#10B981] focus:ring focus:ring-[#10B981] focus:ring-opacity-20 transition py-3"
                                required>
                        </div>
                        <div>
                            <label for="jam_selesai" class="block text-xs font-bold text-[#4A3728] uppercase tracking-widest mb-2">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="jam_selesai" value="{{ date('H:i', strtotime($booking->jam_selesai)) }}"
                                class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-[#10B981] focus:ring focus:ring-[#10B981] focus:ring-opacity-20 transition py-3"
                                required>
                        </div>
                    </div>

                    <div class="pt-6 flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('user.history') }}"
                           class="w-full sm:w-1/3 flex justify-center items-center py-4 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-sm rounded-2xl transition duration-200 uppercase tracking-widest">
                            Batal
                        </a>

                        <button type="submit"
                            class="w-full sm:w-2/3 flex justify-center items-center py-4 bg-gradient-to-r from-[#10B981] to-[#059669] hover:from-[#059669] hover:to-[#047857] text-white font-black text-sm rounded-2xl shadow-lg transition transform hover:-translate-y-0.5 active:scale-95 uppercase tracking-widest">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
