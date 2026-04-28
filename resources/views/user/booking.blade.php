<x-app-layout>
    <x-slot name="header">
        Booking Lapangan
    </x-slot>

    <div class="py-12 bg-[#F8FAFC] min-h-screen scroll-smooth">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-gradient-to-r from-[#10B981] to-[#059669] rounded-3xl p-8 sm:p-10 mb-8 shadow-xl relative overflow-hidden">
                <div class="absolute right-0 bottom-0 w-40 h-40 bg-white/10 rounded-full blur-2xl -mr-10 -mb-10"></div>
                <div class="relative z-10 flex items-center">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl mr-6 backdrop-blur-sm shadow-inner">🏟️</div>
                    <div>
                        <h2 class="text-3xl font-black text-white mb-1">Pilih Lapangan</h2>
                        <p class="text-green-50 max-w-xl text-sm leading-relaxed">
                            Pilih lapangan favorit Anda di bawah ini, lalu tentukan waktu bermain pada formulir reservasi.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach ($courts as $court)
                    <div onclick="selectCourt('{{ $court->id }}', '{{ $court->name }}')"
                        id="card-{{ $court->id }}"
                        class="court-card bg-white rounded-xl shadow-sm border-2 border-transparent hover:border-green-500 cursor-pointer overflow-hidden transition-all duration-300 {{ $court->status !== 'tersedia' ? 'opacity-50 cursor-not-allowed' : '' }}">

                        <div class="relative">
                            @if ($court->image)
                                <img src="{{ asset('storage/' . $court->image) }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400 italic">Tanpa Foto</div>
                            @endif

                            <div class="absolute top-3 right-3">
                                @if ($court->status == 'tersedia')
                                    <span class="px-2 py-1 bg-green-500 text-white text-[10px] font-bold uppercase rounded-lg shadow-sm">Tersedia</span>
                                @else
                                    <span class="px-2 py-1 bg-red-500 text-white text-[10px] font-bold uppercase rounded-lg shadow-sm">{{ str_replace('_', ' ', $court->status) }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="flex justify-between items-start mb-1">
                                <h4 class="text-lg font-bold text-gray-800">{{ $court->name }}</h4>
                                <span class="text-[10px] font-bold text-gray-400 uppercase border border-gray-200 px-2 py-0.5 rounded">🏅 {{ $court->category }}</span>
                            </div>
                            <p class="text-green-600 font-bold text-lg">Rp {{ number_format($court->harga_per_jam, 0, ',', '.') }}<span class="text-xs text-gray-400 font-normal"> / jam</span></p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-gray-200 flex justify-between items-center px-5 pb-5">
                            <div class="flex items-center space-x-1" title="Rating lapangan saat ini">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.368-2.448a1 1 0 00-1.175 0l-3.368 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.05 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" /></svg>
                                <span class="text-sm font-bold text-gray-700">4.8</span>
                            </div>
                            <a href="{{ route('user.court.review', $court->id) }}" class="flex items-center space-x-1 text-xs font-bold text-green-600 border border-green-600 hover:bg-green-50 px-3 py-1.5 rounded-md transition duration-200 ease-in-out">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                <span>Beri Ulasan</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="booking-form-section" class="hidden max-w-3xl mx-auto bg-white overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl border border-gray-100 p-8 sm:p-10 mb-12 animate-pulse">

                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-xl">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-bold text-red-800">Ada {{ $errors->count() }} kesalahan pengisian form:</h3>
                                <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="flex items-center mb-6 border-b pb-4">
                    <div class="bg-green-100 p-3 rounded-full mr-4 text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Lengkapi Detail Jadwal</h3>
                        <p class="text-sm text-gray-500 italic">Anda memesan lapangan: <span id="selected-court-name" class="font-bold text-green-600"></span></p>
                    </div>
                </div>

                <form id="form-booking" action="{{ route('user.booking.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="court_id" id="input_court_id" required>

                    <div>
                        <label for="tanggal_main" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Tanggal Main</label>
                        <input type="date" name="tanggal_main" id="tanggal_main" min="{{ date('Y-m-d') }}"
                            class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-[#10B981] focus:ring focus:ring-[#10B981] focus:ring-opacity-20 transition bg-gray-50 py-3"
                            required>
                    </div>

                    <div class="bg-[#fbf9f6] p-6 rounded-2xl border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-sm font-bold text-[#4A3728]">Atur Waktu Bermain</h4>
                            <span class="text-[10px] font-bold bg-amber-100 text-amber-700 px-2 py-1 rounded border border-amber-200 uppercase tracking-wider">
                                Buka: 07.30 - 24.00 WIB
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="jam_mulai" class="block text-xs font-bold text-[#4A3728] uppercase tracking-widest mb-2">Jam Mulai</label>
                                <input type="time" name="jam_mulai" id="jam_mulai" min="07:30" max="23:59"
                                    class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-[#10B981] focus:ring focus:ring-[#10B981] focus:ring-opacity-20 transition py-3"
                                    required>
                            </div>
                            <div>
                                <label for="jam_selesai" class="block text-xs font-bold text-[#4A3728] uppercase tracking-widest mb-2">Jam Selesai</label>
                                <input type="time" name="jam_selesai" id="jam_selesai" min="07:30" max="23:59"
                                    class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-[#10B981] focus:ring focus:ring-[#10B981] focus:ring-opacity-20 transition py-3"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="w-full flex justify-center items-center py-4 bg-gradient-to-r from-[#10B981] to-[#059669] hover:from-[#059669] hover:to-[#047857] text-white font-black text-lg rounded-2xl shadow-lg transition transform hover:-translate-y-0.5 active:scale-95 uppercase tracking-widest">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Ajukan Booking Sekarang
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        function selectCourt(id, name) {
            const card = document.getElementById('card-' + id);

            if (card.classList.contains('opacity-50')) {
                alert('Maaf, lapangan ini sedang tidak dapat dipesan.');
                return;
            }

            document.querySelectorAll('.court-card').forEach(c => {
                c.classList.remove('border-green-500', 'ring-4', 'ring-green-100');
                c.classList.add('border-transparent');
            });

            card.classList.remove('border-transparent');
            card.classList.add('border-green-500', 'ring-4', 'ring-green-100');

            document.getElementById('input_court_id').value = id;
            document.getElementById('selected-court-name').innerText = name;

            const formSection = document.getElementById('booking-form-section');
            formSection.classList.remove('hidden');
            formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // ==========================================
        // VALIDASI JAM BUKA (JAVASCRIPT)
        // ==========================================
        document.getElementById('form-booking').addEventListener('submit', function(e) {
            const jamMulai = document.getElementById('jam_mulai').value;
            const jamSelesai = document.getElementById('jam_selesai').value;

            // 1. Cek apakah jam di luar waktu operasional (sebelum 07:30)
            if (jamMulai < "07:30" || jamSelesai < "07:30") {
                e.preventDefault(); // Hentikan pengiriman form
                alert("Maaf, SportCGB hanya beroperasi pada jam 07:30 hingga 24:00 WIB. Silakan sesuaikan jam bermain Anda.");
                return;
            }

            // 2. Cek apakah Jam Selesai lebih awal atau sama dengan Jam Mulai
            if (jamMulai >= jamSelesai) {
                e.preventDefault(); // Hentikan pengiriman form
                alert("Waktu tidak valid! Jam selesai bermain harus lebih lambat dari jam mulai.");
                return;
            }
        });
    </script>
    <style>html { scroll-behavior: smooth; }</style>
</x-app-layout>
