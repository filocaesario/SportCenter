<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SportCenter - Premium Court Booking</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Figtree', sans-serif; background-color: #FAFAFA; overflow-x: hidden; }

        /* Palet Warna Premium */
        .text-wood { color: #3A2A1D; }
        .bg-wood { background-color: #3A2A1D; }
        .text-leaf { color: #059669; }
        .bg-leaf { background-color: #10B981; }

        /* Efek Teks Gradasi Mewah */
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(135deg, #10B981 0%, #047857 100%);
        }

        /* Bayangan Premium */
        .shadow-luxe { box-shadow: 0 20px 40px -15px rgba(16, 185, 129, 0.15); }
        .shadow-card { box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05); }

        /* Kustomisasi Slider */
        .swiper-pagination-bullet { background-color: #CBD5E1; opacity: 1; transition: all 0.4s ease; }
        .swiper-pagination-bullet-active { background-color: #10B981; width: 32px; border-radius: 8px; }

        /* Slider Card Tweak agar tidak terpotong */
        .swiper-slide { height: auto; }
    </style>
</head>

<body class="antialiased text-gray-800 selection:bg-emerald-500 selection:text-white flex flex-col min-h-screen">

    <div class="fixed top-0 left-0 w-full h-full z-[-1] pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[300px] md:w-[500px] h-[300px] md:h-[500px] rounded-full bg-emerald-200/40 blur-[80px] md:blur-[100px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[400px] md:w-[600px] h-[400px] md:h-[600px] rounded-full bg-amber-100/40 blur-[100px] md:blur-[120px]"></div>
    </div>

    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-xl shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/SportCGB.png') }}" alt="Sport CGB" class="h-10 w-auto object-contain transition transform hover:scale-105">
                    <span class="text-xl font-black text-wood tracking-wide hidden sm:block">SPORT<span class="text-leaf">CGB</span></span>
                </div>

                <div class="flex items-center space-x-4 sm:space-x-8">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-gray-600 hover:text-leaf transition">Dashboard Saya</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-gray-500 hover:text-wood transition hidden sm:inline-block">Masuk Akun</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-wood text-white px-5 sm:px-7 py-2 sm:py-2.5 rounded-full font-bold text-sm transition-all duration-300 hover:bg-[#2A1D13] hover:shadow-lg hover:-translate-y-0.5">
                                    Daftar Sekarang
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow relative z-10 overflow-hidden">
        <div class="py-16 lg:py-28 flex flex-col lg:flex-row items-center gap-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="w-full lg:w-1/2 text-center lg:text-left">
                <div class="inline-flex items-center bg-white border border-emerald-100 shadow-sm text-leaf font-bold px-4 py-1.5 rounded-full text-[11px] sm:text-xs mb-6 sm:mb-8 uppercase tracking-[0.15em]">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                    Platform Reservasi Premium
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black text-wood leading-[1.1] mb-6 tracking-tight">
                    Sewa Lapangan <br>
                    <span class="text-gradient">Tanpa Ribet.</span>
                </h1>
                <p class="text-base sm:text-lg lg:text-xl text-gray-500 mb-8 sm:mb-10 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Nikmati pengalaman booking lapangan kelas satu. Real-time, transparan, dan dapatkan akses prioritas hanya dalam beberapa ketukan.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 sm:gap-5">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto bg-leaf text-white px-8 py-3.5 sm:py-4 rounded-full font-bold text-base sm:text-lg shadow-luxe transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-2">
                        Mulai Booking
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="#fitur" class="w-full sm:w-auto bg-white border border-gray-200 text-gray-700 px-8 py-3.5 sm:py-4 rounded-full font-bold text-base sm:text-lg transition-all hover:border-wood hover:text-wood flex items-center justify-center">
                        Pelajari Fitur
                    </a>
                </div>

                <div class="mt-10 sm:mt-12 pt-6 sm:pt-8 border-t border-gray-200/60 flex items-center justify-center lg:justify-start gap-6 sm:gap-8">
                    <div class="text-center lg:text-left">
                        <h4 class="text-xl sm:text-2xl font-black text-wood">50+</h4>
                        <p class="text-[10px] sm:text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Lapangan</p>
                    </div>
                    <div class="w-px h-8 bg-gray-200"></div>
                    <div class="text-center lg:text-left">
                        <h4 class="text-xl sm:text-2xl font-black text-wood">10k+</h4>
                        <p class="text-[10px] sm:text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Pemain Aktif</p>
                    </div>
                    <div class="w-px h-8 bg-gray-200"></div>
                    <div class="text-center lg:text-left">
                        <h4 class="text-xl sm:text-2xl font-black text-wood">4.9</h4>
                        <p class="text-[10px] sm:text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Rating App</p>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 relative flex justify-center mt-10 lg:mt-0">
                <div class="swiper heroSwiper w-full max-w-[340px] sm:max-w-[360px] pb-16">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide h-auto">
                            <div class="bg-white rounded-xl border-[1.5px] border-[#10B981] overflow-hidden flex flex-col h-full shadow-card hover:shadow-luxe transition-all duration-300 w-full mx-auto">
                                <div class="relative h-[180px] shrink-0 bg-gray-200 group overflow-hidden">
                                   <img src="{{ asset('images/lapangan B.jpg') }}" alt="Lapangan Futsal B" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                    <div class="absolute top-3 right-3 bg-[#10B981] text-white text-[11px] font-bold px-2.5 py-1 rounded tracking-wide shadow-sm">
                                        TERSEDIA
                                    </div>
                                </div>
                                <div class="p-4 flex-grow bg-white flex flex-col justify-center">
                                    <div class="flex justify-between items-start gap-2 mb-3">
                                        <h3 class="font-bold text-base sm:text-[17px] text-gray-800 leading-snug">Lapangan Futsal Sonic B</h3>
                                        <div class="border border-gray-200 text-gray-400 text-[10px] font-bold px-2 py-0.5 rounded flex items-center gap-1 shrink-0">
                                            <span>🏅</span><span class="uppercase">FUTSAL</span>
                                        </div>
                                    </div>
                                    <p class="text-left mt-auto">
                                        <span class="text-[#10B981] font-bold text-base sm:text-[17px]">Rp 75.000</span>
                                        <span class="text-gray-400 text-[13px]"> / jam</span>
                                    </p>
                                </div>
                                <div class="border-t border-gray-100 py-3 px-4 flex justify-between items-center bg-white shrink-0">
                                    <div class="flex items-center font-bold text-gray-700 text-[14px]">
                                        <span class="text-yellow-400 mr-1.5 text-[15px]">⭐</span> 4.8
                                    </div>
                                    <a href="{{ route('register') }}" class="border border-[#10B981] text-[#10B981] text-[12px] sm:text-[13px] font-bold px-3 py-1.5 rounded hover:bg-emerald-50 transition flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Beri Ulasan
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide h-auto">
                            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden flex flex-col h-full shadow-card hover:shadow-lg transition-all duration-300 w-full mx-auto">
                                <div class="relative h-[180px] shrink-0 bg-gray-200 group overflow-hidden">
                                    <img src="{{ asset('images/lapangan A.jpg') }}" alt="Lapangan Futsal A" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                    <div class="absolute top-3 right-3 bg-[#10B981] text-white text-[11px] font-bold px-2.5 py-1 rounded tracking-wide shadow-sm">
                                        TERSEDIA
                                    </div>
                                </div>
                                <div class="p-4 flex-grow bg-white flex flex-col justify-center">
                                    <div class="flex justify-between items-start gap-2 mb-3">
                                        <h3 class="font-bold text-base sm:text-[17px] text-gray-800 leading-snug">Lapangan Futsal Sonic A</h3>
                                        <div class="border border-gray-200 text-gray-400 text-[10px] font-bold px-2 py-0.5 rounded flex items-center gap-1 shrink-0">
                                            <span>🏅</span><span class="uppercase">FUTSAL</span>
                                        </div>
                                    </div>
                                    <p class="text-left mt-auto">
                                        <span class="text-[#10B981] font-bold text-base sm:text-[17px]">Rp 100.000</span>
                                        <span class="text-gray-400 text-[13px]"> / jam</span>
                                    </p>
                                </div>
                                <div class="border-t border-gray-100 py-3 px-4 flex justify-between items-center bg-white shrink-0">
                                    <div class="flex items-center font-bold text-gray-700 text-[14px]">
                                        <span class="text-yellow-400 mr-1.5 text-[15px]">⭐</span> 4.8
                                    </div>
                                    <a href="{{ route('register') }}" class="border border-[#10B981] text-[#10B981] text-[12px] sm:text-[13px] font-bold px-3 py-1.5 rounded hover:bg-emerald-50 transition flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Beri Ulasan
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide h-auto">
                            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden flex flex-col h-full shadow-card hover:shadow-lg transition-all duration-300 w-full mx-auto">
                                <div class="relative h-[180px] shrink-0 bg-gray-200 group overflow-hidden">
                                  <img src="{{ asset('images/vip.jpg') }}" alt="Lapangan Futsal VIP" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                    <div class="absolute top-3 right-3 bg-[#10B981] text-white text-[11px] font-bold px-2.5 py-1 rounded tracking-wide shadow-sm">
                                        TERSEDIA
                                    </div>
                                </div>
                                <div class="p-4 flex-grow bg-white flex flex-col justify-center">
                                    <div class="flex justify-between items-start gap-2 mb-3">
                                        <h3 class="font-bold text-base sm:text-[17px] text-gray-800 leading-snug">Lapangan Futsal Sonic (VIP)</h3>
                                        <div class="border border-gray-200 text-gray-400 text-[10px] font-bold px-2 py-1 rounded flex items-center gap-1 shrink-0">
                                            <span>🏅</span><span class="uppercase">FUTSAL</span>
                                        </div>
                                    </div>
                                    <p class="text-left mt-auto">
                                        <span class="text-[#10B981] font-bold text-base sm:text-[17px]">Rp 150.000</span>
                                        <span class="text-gray-400 text-[13px]"> / jam</span>
                                    </p>
                                </div>
                                <div class="border-t border-gray-100 py-3 px-4 flex justify-between items-center bg-white shrink-0">
                                    <div class="flex items-center font-bold text-gray-700 text-[14px]">
                                        <span class="text-yellow-400 mr-1.5 text-[15px]">⭐</span> 4.8
                                    </div>
                                    <a href="{{ route('register') }}" class="border border-[#10B981] text-[#10B981] text-[12px] sm:text-[13px] font-bold px-3 py-1.5 rounded hover:bg-emerald-50 transition flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Beri Ulasan
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>

        <div id="fitur" class="bg-white py-20 sm:py-24 border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 sm:mb-20">
                    <h2 class="text-xs sm:text-sm font-bold text-leaf uppercase tracking-[0.2em] mb-3">Keunggulan Kami</h2>
                    <h3 class="text-3xl sm:text-4xl lg:text-5xl font-black text-wood tracking-tight">Standar Baru <br> <span class="text-gray-400 font-light">Sewa Lapangan</span></h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                    <div class="bg-white p-8 sm:p-10 rounded-[2rem] border border-gray-100 shadow-card hover:shadow-luxe transition-all duration-300 group hover:-translate-y-2 text-center md:text-left">
                        <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mb-6 sm:mb-8 text-green-500 group-hover:scale-110 group-hover:bg-green-500 group-hover:text-white transition-all duration-300 mx-auto md:mx-0">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="font-black text-xl sm:text-2xl text-gray-800 mb-3">Booking Real-Time</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Cek jadwal kosong dan kunci pesananmu secara instan. Menghapus antrean dan miskomunikasi selamanya.</p>
                    </div>

                    <div class="bg-white p-8 sm:p-10 rounded-[2rem] border border-gray-100 shadow-card hover:shadow-luxe transition-all duration-300 group hover:-translate-y-2 text-center md:text-left">
                        <div class="w-16 h-16 bg-amber-50 rounded-2xl flex items-center justify-center mb-6 sm:mb-8 text-yellow-500 group-hover:scale-110 group-hover:bg-yellow-500 group-hover:text-white transition-all duration-300 mx-auto md:mx-0">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="font-black text-xl sm:text-2xl text-gray-800 mb-3">E-Receipt Resmi</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Dapatkan invoice dan struk digital berstandar profesional. Aman, sah, dan tidak perlu repot menyimpan kertas.</p>
                    </div>

                    <div class="bg-white p-8 sm:p-10 rounded-[2rem] border border-gray-100 shadow-card hover:shadow-luxe transition-all duration-300 group hover:-translate-y-2 text-center md:text-left">
                        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 sm:mb-8 text-blue-500 group-hover:scale-110 group-hover:bg-blue-500 group-hover:text-white transition-all duration-300 mx-auto md:mx-0">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                        </div>
                        <h3 class="font-black text-xl sm:text-2xl text-gray-800 mb-3">Rating Terpercaya</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Sistem ulasan transparan dari sesama pemain. Pastikan kamu selalu menyewa lapangan dengan kualitas terbaik.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#1A1A1A] text-white py-16 sm:py-20 mt-auto border-t-4 border-leaf relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center md:items-start gap-10">

                <div class="flex flex-col items-center md:items-start max-w-sm">
                    <div class="flex items-center space-x-3 mb-6 bg-white/10 px-4 py-2 rounded-2xl border border-white/10 backdrop-blur-sm">
                        <img src="{{ asset('images/SportCGB.png') }}" alt="Logo SportCGB" class="h-10 w-auto object-contain">
                        <span class="text-xl font-black tracking-wide">SPORT<span class="text-leaf">CGB</span></span>
                    </div>
                    <p class="text-gray-400 text-sm text-center md:text-left leading-relaxed">
                        Mendefinisikan ulang kemudahan olahraga. Platform reservasi lapangan premium untuk komunitas juara.
                    </p>
                </div>

                <div class="flex gap-6 sm:gap-8 text-sm font-bold text-gray-400 text-center md:text-left">
                    <a href="#" class="hover:text-white transition">Privasi</a>
                    <a href="#" class="hover:text-white transition">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white transition">Hubungi Kami</a>
                </div>
            </div>

            <div class="pt-8 sm:pt-10 mt-10 sm:mt-12 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-[10px] sm:text-xs text-gray-500 font-bold uppercase tracking-widest text-center md:text-left">
                    &copy; {{ date('Y') }} SportCGB. All rights reserved.
                </div>
                <div class="text-[10px] sm:text-xs text-emerald-500 font-bold tracking-[0.2em] uppercase text-center md:text-right">
                    Premium Quality
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".heroSwiper", {
            spaceBetween: 20,
            grabCursor: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                dynamicBullets: true,
                clickable: true,
            },
        });
    </script>
</body>
</html>
