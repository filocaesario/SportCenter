<x-app-layout>
    <x-slot name="header">
        Beranda Utama
    </x-slot>

    <div
        class="mb-8 relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#10B981] to-[#059669] shadow-[0_8px_30px_rgba(16,185,129,0.3)]">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
        <div class="absolute bottom-0 right-20 w-32 h-32 bg-yellow-300 opacity-20 rounded-full blur-xl"></div>

        <div class="relative p-8 sm:p-10 flex flex-col sm:flex-row items-center justify-between z-10">
            <div class="text-white text-center sm:text-left mb-6 sm:mb-0">
                <p class="text-green-100 font-medium tracking-wide mb-1 uppercase text-sm">Selamat Datang Kembali,</p>
                <h3 class="text-3xl sm:text-4xl font-black mb-2">{{ Auth::user()->name }}! 🎾</h3>
                <p class="text-green-50 max-w-lg leading-relaxed">
                    Siap untuk berkeringat hari ini? Cek jadwal kosong sekarang dan segera amankan lapangan favoritmu
                    sebelum keduluan yang lain.
                </p>
            </div>

            <a href="#"
                class="shrink-0 bg-white text-[#059669] hover:bg-gray-50 px-8 py-4 rounded-full font-black text-sm uppercase tracking-widest shadow-xl transition transform hover:-translate-y-1 active:scale-95 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Booking Sekarang
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div
            class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 flex items-center transition hover:shadow-lg">
            <div
                class="w-14 h-14 bg-green-50 text-[#10B981] rounded-2xl flex items-center justify-center text-2xl mr-4">
                📅
            </div>
            <div>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-1">Booking Aktif</p>
                <h4 class="text-2xl font-black text-gray-800">2 <span
                        class="text-sm font-medium text-gray-500">Jadwal</span></h4>
            </div>
        </div>

        <div
            class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 flex items-center transition hover:shadow-lg">
            <div
                class="w-14 h-14 bg-orange-50 text-[#4A3728] rounded-2xl flex items-center justify-center text-2xl mr-4">
                🔥
            </div>
            <div>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-1">Total Bermain</p>
                <h4 class="text-2xl font-black text-gray-800">12 <span
                        class="text-sm font-medium text-gray-500">Kali</span></h4>
            </div>
        </div>

        <div
            class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 flex items-center transition hover:shadow-lg">
            <div class="w-14 h-14 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center text-2xl mr-4">
                💳
            </div>
            <div>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-1">Status Member</p>
                <h4 class="text-xl font-black text-gray-800 mt-1">Regular</h4>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
        <div class="p-6 sm:px-8 sm:py-6 border-b border-gray-50 flex justify-between items-center bg-[#fbf9f6]/50">
            <h4 class="font-black text-lg text-[#4A3728]">Jadwal Terdekat Anda</h4>
            <a href="#" class="text-sm font-bold text-[#10B981] hover:underline">Lihat Semua</a>
        </div>

        <div class="p-6 sm:p-8">
            <div
                class="flex items-center justify-between p-4 rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50 hover:border-[#10B981] transition cursor-pointer group">
                <div class="flex items-center">
                    <div
                        class="w-12 h-12 bg-white rounded-xl shadow-sm flex flex-col items-center justify-center mr-4 group-hover:bg-[#10B981] group-hover:text-white transition">
                        <span class="text-xs font-bold text-gray-400 group-hover:text-green-100">APR</span>
                        <span class="text-lg font-black leading-none">17</span>
                    </div>
                    <div>
                        <h5 class="font-bold text-gray-800">Lapangan Futsal Premium (A)</h5>
                        <p class="text-sm text-gray-500">19:00 - 21:00 WIB</p>
                    </div>
                </div>
                <span
                    class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-lg uppercase tracking-wide">
                    Terkonfirmasi
                </span>
            </div>
        </div>
    </div>
</x-app-layout>
