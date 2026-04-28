<x-app-layout>
    <x-slot name="header">
       Panel Kendali Administrator
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
<div class="bg-gradient-to-r from-blue-700 to-indigo-900 rounded-3xl p-8 sm:p-10 mb-8 shadow-xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between">
                <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>

                <div class="relative z-10 flex items-center mb-6 md:mb-0">
                    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl mr-6 backdrop-blur-sm border border-white/10 shadow-inner shrink-0">📈</div>
                    <div>
                        <h2 class="text-3xl font-black text-white mb-1">Ikhtisar Bisnis</h2>
                        <p class="text-blue-100 max-w-xl text-sm leading-relaxed">
                            Pantau performa pendapatan, tren pemesanan, dan popularitas lapangan Anda bulan ini.
                        </p>
                    </div>
                </div>

                <div class="relative z-10 flex flex-col items-center md:items-end gap-4">
                    <div class="hidden lg:block text-right">
                        <p class="text-blue-200 text-xs font-bold uppercase tracking-widest mb-1">Waktu Saat Ini</p>
                        <p class="text-white font-black text-xl">{{ date('d M Y') }}</p>
                    </div>

                    <a href="{{ route('admin.report.download') }}" target="_blank" class="inline-flex items-center px-5 py-2.5 bg-white text-blue-700 hover:bg-blue-50 hover:-translate-y-1 rounded-xl font-bold text-sm tracking-wide shadow-[0_4px_20px_rgba(255,255,255,0.2)] transition duration-300 group">
                        <svg class="w-5 h-5 mr-2 text-blue-600 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak Laporan PDF
                    </a>
                </div>
            </div>


            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 flex items-center group hover:-translate-y-1 transition duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-green-50 text-green-500 flex items-center justify-center text-2xl mr-4 group-hover:scale-110 transition">💰</div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Pendapatan Bulan Ini</p>
                        <h3 class="text-xl font-black text-gray-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 flex items-center group hover:-translate-y-1 transition duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center text-2xl mr-4 group-hover:scale-110 transition">🎟️</div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Reservasi</p>
                       <h3 class="text-xl font-black text-gray-800">{{ $totalReservasi }} <span class="text-xs font-bold text-gray-400">Jadwal</span></h3>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 flex items-center group hover:-translate-y-1 transition duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-500 flex items-center justify-center text-2xl mr-4 group-hover:scale-110 transition">👥</div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Pelanggan</p>
                       <h3 class="text-xl font-black text-gray-800">{{ $totalPelanggan }} <span class="text-xs font-bold text-gray-400">Akun</span></h3>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 flex items-center group hover:-translate-y-1 transition duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center text-2xl mr-4 group-hover:scale-110 transition">🏟️</div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Unit Beroperasi</p>
                        <h3 class="text-xl font-black text-gray-800">{{ $lapanganAktif }} <span class="text-xs font-bold text-gray-400">Lapangan</span></h3>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">

                <div class="lg:col-span-2 bg-white rounded-3xl p-6 sm:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100">
                    <h3 class="text-lg font-black text-gray-800 mb-6">Tren Pendapatan (7 Hari Terakhir)</h3>
                    <div class="relative h-72 w-full">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 flex flex-col">
                    <h3 class="text-lg font-black text-gray-800 mb-6">Popularitas Kategori</h3>
                    <div class="relative h-60 w-full flex-grow flex items-center justify-center">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>

            </div>

            </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. GRAFIK TREN PENDAPATAN (LINE/AREA CHART)
            const ctxRevenue = document.getElementById('revenueChart').getContext('2d');

            // Membuat efek gradasi warna biru di bawah garis
            let gradientBlue = ctxRevenue.createLinearGradient(0, 0, 0, 400);
            gradientBlue.addColorStop(0, 'rgba(59, 130, 246, 0.5)'); // Biru pekat di atas
            gradientBlue.addColorStop(1, 'rgba(59, 130, 246, 0.0)'); // Transparan di bawah

            new Chart(ctxRevenue, {
                type: 'line',
                data: {
                    // Ganti labels ini dengan array tanggal dari controller jika ingin dinamis
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        // Ganti data ini dengan total pendapatan per hari dari controller
                        data: [450000, 600000, 300000, 800000, 1200000, 1500000, 1100000],
                        borderColor: '#2563eb', // Warna garis biru
                        backgroundColor: gradientBlue, // Isi gradasi
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#2563eb',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true, // Mengaktifkan background area
                        tension: 0.4 // Membuat garis melengkung halus (bezier)
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false } // Sembunyikan legend bawaan
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6', // Warna garis panduan tipis
                                drawBorder: false,
                            },
                            ticks: {
                                color: '#9ca3af',
                                font: { family: "'Nunito', 'Segoe UI', sans-serif", weight: 'bold' },
                                callback: function(value) {
                                    return 'Rp ' + (value / 1000) + 'k'; // Format ribuan
                                }
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: {
                                color: '#9ca3af',
                                font: { family: "'Nunito', 'Segoe UI', sans-serif", weight: 'bold' }
                            }
                        }
                    }
                }
            });
// 2. GRAFIK POPULARITAS KATEGORI (DOUGHNUT CHART)
            const ctxCategory = document.getElementById('categoryChart').getContext('2d');

            // Tangkap data dari PHP dengan aman
            const catLabels = {!! json_encode($categoryLabels) !!};
            const catData = {!! json_encode($categoryData) !!};

            // Siapkan banyak warna agar tidak error jika kategorimu banyak
            const bgColors = [
                '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6',
                '#06b6d4', '#f97316', '#ec4899', '#84cc16', '#14b8a6'
            ];

            new Chart(ctxCategory, {
                type: 'doughnut',
                data: {
                    labels: catLabels,
                    datasets: [{
                        data: catData,
                        // Ambil warna sebanyak jumlah data kategori yang ada
                        backgroundColor: bgColors.slice(0, catData.length),
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                color: '#4b5563',
                                font: { family: "'Nunito', 'Segoe UI', sans-serif", weight: 'bold' },
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
