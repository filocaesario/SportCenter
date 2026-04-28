<x-app-layout>
    <x-slot name="header">
        Pantau Ulasan Pelanggan
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gradient-to-r from-blue-700 to-indigo-900 rounded-3xl p-8 sm:p-10 mb-8 shadow-xl relative overflow-hidden flex items-center">
                <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
                <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl mr-6 backdrop-blur-sm border border-white/10 shadow-inner shrink-0">⭐</div>
                <div class="relative z-10">
                    <h2 class="text-3xl font-black text-white mb-1">Suara Pelanggan</h2>
                    <p class="text-blue-200 max-w-xl text-sm leading-relaxed">
                        Klik pada kartu ulasan mana saja yang Anda curigai sebagai spam atau kata-kata tidak pantas untuk menghapusnya dari sistem.
                    </p>
                </div>
            </div>

            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-[#10B981] text-green-800 p-4 rounded-2xl mb-8 shadow-sm font-medium flex items-center">
                    <svg class="w-5 h-5 mr-3 text-[#10B981]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($reviews as $review)
                    <div onclick="openReviewModal(this)"
                         data-url="{{ route('admin.reviews.destroy', $review->id) }}"
                         data-name="{{ $review->user->name }}"
                         data-comment="{{ $review->comment ?? 'Tidak ada komentar tertulis, hanya memberikan rating.' }}"
                         class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 flex flex-col relative group cursor-pointer hover:-translate-y-1 hover:shadow-xl hover:ring-2 hover:ring-red-100 transition duration-300">

                        <div class="flex justify-between items-start mb-4 pb-4 border-b border-gray-50 pointer-events-none">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-100 to-indigo-50 text-blue-600 flex items-center justify-center font-black mr-3 shadow-sm border border-white">
                                    {{ substr($review->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-sm leading-tight">{{ $review->user->name }}</h4>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">{{ date('d M Y', strtotime($review->created_at)) }}</p>
                                </div>
                            </div>

                            <div class="flex items-center bg-yellow-50 px-2.5 py-1 rounded-lg border border-yellow-100">
                                <span class="font-black text-yellow-600 mr-1.5 text-sm">{{ $review->rating }}</span>
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.368-2.448a1 1 0 00-1.175 0l-3.368 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.05 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" /></svg>
                            </div>
                        </div>

                        <div class="flex-grow pointer-events-none">
                            <p class="text-gray-600 text-sm leading-relaxed italic">
                                "{{ $review->comment ?? 'Tidak ada komentar tertulis, hanya memberikan rating.' }}"
                            </p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-50 flex justify-between items-center pointer-events-none">
                            <span class="inline-flex items-center px-2.5 py-1 bg-gray-50 text-gray-500 rounded-md text-[10px] font-bold uppercase tracking-widest border border-gray-100">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                {{ $review->court->name ?? 'Lapangan Terhapus' }}
                            </span>

                            <span class="text-[10px] text-gray-300 font-bold uppercase group-hover:text-red-400 transition">Klik untuk opsi</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 bg-white rounded-3xl shadow-sm border-2 border-dashed border-gray-200 flex flex-col items-center">
                        <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mb-4 text-4xl shadow-inner">💭</div>
                        <p class="font-black text-gray-500 text-xl mb-2">Belum ada ulasan masuk.</p>
                        <p class="text-sm text-gray-400">Pemain biasanya akan memberikan ulasan setelah jadwal bermain mereka selesai.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>

    <div id="reviewModal" class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity duration-300 opacity-0" id="modalOverlay" onclick="closeReviewModal()"></div>

        <div class="bg-white rounded-3xl w-full max-w-md p-8 relative z-10 shadow-2xl transform scale-95 opacity-0 transition-all duration-300" id="modalContent">

            <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mb-6 mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>

            <h3 class="text-xl font-black text-center text-gray-800 mb-2">Tindakan Ulasan</h3>
            <p class="text-center text-sm text-gray-500 mb-6">
                Anda memilih ulasan dari <span id="modalReviewerName" class="font-bold text-gray-800"></span>.<br>Apakah ulasan ini merupakan spam atau melanggar aturan?
            </p>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 mb-8">
                <p id="modalReviewComment" class="text-sm italic text-gray-600 text-center line-clamp-3"></p>
            </div>

            <div class="flex flex-col gap-3">
              <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full flex items-center justify-center px-6 py-3.5 bg-red-500 hover:bg-red-600 text-white font-bold rounded-xl transition shadow-lg shadow-red-500/30">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Hapus Permanen
                    </button>
                </form>

                <button type="button" onclick="closeReviewModal()" class="w-full px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition">
                    Biarkan Saja (Batal)
                </button>
            </div>
        </div>
    </div>

    <script>
      function openReviewModal(element) {
            const url = element.getAttribute('data-url');
            const name = element.getAttribute('data-name');
            const comment = element.getAttribute('data-comment');

            document.getElementById('deleteForm').action = url;
            document.getElementById('modalReviewerName').innerText = name;
            document.getElementById('modalReviewComment').innerText = '"' + comment + '"';

            const modal = document.getElementById('reviewModal');
            const overlay = document.getElementById('modalOverlay');
            const content = document.getElementById('modalContent');

            // HAPUS hidden, TAMBAHKAN flex di sini
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            setTimeout(() => {
                overlay.classList.remove('opacity-0');
                content.classList.remove('scale-95', 'opacity-0');
            }, 10);
        }

       function closeReviewModal() {
            const overlay = document.getElementById('modalOverlay');
            const content = document.getElementById('modalContent');
            const modal = document.getElementById('reviewModal'); // Tambahkan baris ini

            overlay.classList.add('opacity-0');
            content.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                // TAMBAHKAN hidden, HAPUS flex di sini
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }
    </script>
</x-app-layout>
