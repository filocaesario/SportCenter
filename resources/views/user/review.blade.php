<x-app-layout>
    <div class="py-12 bg-[#fbf9f6] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('user.dashboard') }}" class="text-sm font-bold text-gray-500 hover:text-green-600 transition flex items-center">
                    &larr; Kembali
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Beri Ulasan</h2>
                    <p class="text-gray-500 text-sm mb-6">Bagaimana pengalamanmu bermain di <span class="font-bold text-green-600">{{ $court->name }}</span>?</p>

                    <form action="{{ route('user.court.review.store', $court->id) }}" method="POST">
                        @csrf

                        <input type="hidden" name="rating" id="rating-input" value="0" required>

                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Rating</label>
                            <div class="flex space-x-2" id="star-container">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg data-index="{{ $i }}" class="w-10 h-10 text-gray-300 cursor-pointer hover:scale-110 transition-transform star" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.368-2.448a1 1 0 00-1.175 0l-3.368 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.05 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-red-500 text-xs mt-1 hidden" id="rating-error">Silakan pilih rating terlebih dahulu.</p>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Tuliskan pengalamanmu (Opsional)</label>
                            <textarea name="ulasan" rows="4" placeholder="Fasilitasnya bagus, lapangannya bersih..." class="w-full rounded-xl border-gray-300 focus:ring-green-500 focus:border-green-500 shadow-sm text-sm p-4"></textarea>
                        </div>

                        <div class="flex justify-end space-x-3 border-t border-gray-100 pt-6">
                            <a href="{{ route('user.dashboard') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition text-sm">Batal</a>
                            <button type="submit" id="submit-btn" class="px-5 py-2.5 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition shadow-sm hover:shadow-md text-sm">
                                Kirim Ulasan
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.star');
            const ratingInput = document.getElementById('rating-input');
            const form = document.querySelector('form');
            const errorMsg = document.getElementById('rating-error');

            let currentRating = 0;

            stars.forEach(star => {
                // Saat mouse di atas bintang (hover)
                star.addEventListener('mouseover', function() {
                    let index = this.getAttribute('data-index');
                    highlightStars(index);
                });

                // Saat mouse meninggalkan bintang
                star.addEventListener('mouseout', function() {
                    highlightStars(currentRating);
                });

                // Saat bintang diklik
                star.addEventListener('click', function() {
                    currentRating = this.getAttribute('data-index');
                    ratingInput.value = currentRating;
                    highlightStars(currentRating);
                    errorMsg.classList.add('hidden'); // Sembunyikan error jika sudah klik
                });
            });

            function highlightStars(count) {
                stars.forEach(star => {
                    if (star.getAttribute('data-index') <= count) {
                        star.classList.remove('text-gray-300');
                        star.classList.add('text-yellow-400');
                    } else {
                        star.classList.remove('text-yellow-400');
                        star.classList.add('text-gray-300');
                    }
                });
            }

            // Validasi sebelum dikirim (Wajib isi rating)
            form.addEventListener('submit', function(e) {
                if(ratingInput.value == 0) {
                    e.preventDefault(); // Hentikan form
                    errorMsg.classList.remove('hidden'); // Munculkan peringatan
                }
            });
        });
    </script>
</x-app-layout>
