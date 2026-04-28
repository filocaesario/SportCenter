<x-app-layout>
    <div class="py-10 bg-[#fbf9f6] min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4" id="btn-back">
                <a href="{{ route('user.history') }}"
                    class="inline-flex items-center text-sm font-bold text-gray-500 hover:text-[#4A3728] transition">
                    &larr; Kembali ke Riwayat
                </a>
            </div>

            <div id="area-struk" class="bg-white rounded-t-2xl shadow-lg border border-gray-100 overflow-hidden relative">

                <div class="text-center pt-10 pb-6 px-8 relative">
                    @if ($booking->status == 'rejected')
                        <div class="mx-auto w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-red-700 mb-1" style="font-family: serif;">Pemesanan Ditolak
                        </h2>
                        <p class="text-gray-500 text-sm">Mohon maaf, permintaan jadwal Anda tidak dapat dipenuhi.</p>
                    @else
                        <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-[#4A3728] mb-1" style="font-family: serif;">Booking Diterima!
                        </h2>
                        <p class="text-gray-500 text-sm">Terima kasih telah memesan jadwal di SportCenter</p>
                    @endif
                </div>

                <div class="border-t-2 border-dashed border-gray-200 mx-8 my-2"></div>

                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-500">Lapangan</span>
                            <span class="font-bold text-[#4A3728]">{{ $booking->court->name ?? 'Lapangan' }}</span>
                        </div>

                        <div class="flex justify-between border-b border-gray-100 pb-2 items-center">
                            <span class="text-gray-500">Status Pembayaran</span>
                            @if ($booking->status == 'approved')
                                <span
                                    class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    LUNAS
                                </span>
                            @elseif ($booking->status == 'rejected')
                                <span
                                    class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    DITOLAK
                                </span>
                            @else
                                <span
                                    class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    BELUM DIBAYAR
                                </span>
                            @endif
                        </div>

                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-500">Tanggal Main</span>
                            <span
                                class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($booking->tanggal_main)->format('d M Y') }}</span>
                        </div>
                    </div>

                    <div
                        class="border-2 border-gray-100 rounded-xl p-4 flex flex-col items-center justify-center text-center bg-gray-50">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Kode Pesanan</span>
                        @php
                            $warnaStatus = 'text-[#D35400]'; // Default: Belum Bayar
                            if ($booking->status == 'approved') {
                                $warnaStatus = 'text-green-600';
                            }
                            if ($booking->status == 'rejected') {
                                $warnaStatus = 'text-red-600';
                            }
                        @endphp

                        <span class="text-4xl font-black tracking-wider {{ $warnaStatus }}">
                            SC-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}
                        </span>

                        <span class="text-[10px] text-gray-400 mt-2 uppercase">
                            @if ($booking->status == 'approved')
                                Simpan struk ini sebagai referensi
                            @elseif($booking->status == 'rejected')
                                Pesanan ini telah dibatalkan
                            @else
                                Tunjukkan ke kasir untuk bayar
                            @endif
                        </span>
                    </div>
                </div>

                <div class="px-8 pb-8">
                    @if ($booking->status == 'approved')
                        <div
                            class="mb-6 py-3 border-2 border-dashed border-green-200 rounded-xl bg-green-50 text-center">
                            <p class="text-green-700 font-bold text-sm">Terima kasih! Pembayaran Anda telah dikonfirmasi
                                oleh Admin.</p>
                        </div>
                    @elseif ($booking->status == 'rejected')
                        <div class="mb-6 py-4 border-2 border-dashed border-red-200 rounded-xl bg-red-50 text-center">
                            <p class="text-red-700 font-bold text-sm mb-1">Pemesanan Ditolak.</p>
                            <p class="text-red-600 text-xs">Kemungkinan jadwal sudah terisi atau lapangan sedang dalam
                                perbaikan. Silakan pilih jadwal lain.</p>
                        </div>
                    @else
                        <h3 class="text-lg font-bold text-[#4A3728] mb-3" style="font-family: serif;">Instruksi
                            Pembayaran</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
                                <p class="font-bold text-gray-800 mb-1">💵 Bayar di Kasir</p>
                                <p class="text-[11px] text-gray-500">Sebutkan kode pesanan kepada petugas kasir.</p>
                            </div>
                            <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
                                <p class="font-bold text-gray-800 mb-1">🏦 Transfer</p>
                                <p class="text-[11px] text-gray-500">BCA 1234567890 (a.n SportCenter)</p>
                            </div>
                        </div>
                    @endif
                </div>

                @php
                    $waktuMulai = \Carbon\Carbon::parse($booking->jam_mulai);
                    $waktuSelesai = \Carbon\Carbon::parse($booking->jam_selesai);
                    $durasiMenit = $waktuMulai->diffInMinutes($waktuSelesai);
                    $durasiJam = $durasiMenit / 60;
                    $hargaPerJam = $booking->court->harga_per_jam ?? 0;
                    $totalHarga = $durasiJam * $hargaPerJam;
                @endphp

                <div class="mx-8 mb-8 border border-gray-200 rounded-xl overflow-hidden">
                    <div class="bg-[#4A3728] px-5 py-3">
                        <h3 class="font-bold text-white text-sm">Rincian Jadwal</h3>
                    </div>
                    <div class="p-5 bg-white">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="font-bold text-gray-800">{{ $booking->court->category ?? 'Lapangan' }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($booking->tanggal_main)->format('d M Y') }}
                                </p>
                                <p
                                    class="text-xs text-gray-800 font-bold mt-1 bg-gray-100 px-2 py-1 rounded inline-block">
                                    ⏱️ {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}
                                    <span class="text-green-600">({{ $durasiJam }} Jam)</span>
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-gray-800">Rp {{ number_format($hargaPerJam, 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-gray-400">x {{ $durasiJam }} jam</p>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4 mt-4 flex justify-between items-center">
                            <span class="font-bold text-xl text-[#4A3728]" style="font-family: serif;">Total
                                Bayar</span>
                            <span class="font-bold text-2xl text-[#D35400]">Rp
                                {{ number_format($totalHarga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-[#4A3728] text-center py-4 text-white text-xs tracking-wider">
                    &copy; {{ date('Y') }} SportCenter. Selamat Berolahraga!
                </div>

            </div>

            <div id="area-tombol" class="mt-6 flex justify-center gap-4">
                <button onclick="window.print()"
                    class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold rounded-full text-sm transition">
                    🖨️ Cetak
                </button>
                <button onclick="downloadPDF()"
                    class="px-6 py-2 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 font-bold rounded-full text-sm transition">
                    📥 Simpan PDF
                </button>
            </div>

        </div>
    </div>
</x-app-layout>

<style>
    @media print {
        body * {
            visibility: hidden;
        }

        .bg-\[\#fbf9f6\] {
            background-color: white !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .bg-white.rounded-t-2xl {
            visibility: visible;
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none;
        }

        .bg-white.rounded-t-2xl * {
            visibility: visible;
        }

        #btn-back,
        #area-tombol {
            display: none !important;
        }
    }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    function downloadPDF() {
        window.scrollTo(0, 0);
        var element = document.getElementById('area-struk');
        var btnBack = document.getElementById('btn-back');
        var tombolArea = document.getElementById('area-tombol');

        if (btnBack) btnBack.style.display = 'none';
        if (tombolArea) tombolArea.style.display = 'none';

        var parent = element.parentNode;
        var wrapper = document.createElement('div');
        wrapper.style.width = '800px';
        wrapper.style.padding = '20px';
        wrapper.style.backgroundColor = '#ffffff';

        parent.insertBefore(wrapper, element);
        wrapper.appendChild(element);

        var opt = {
            margin: 0.2,
            filename: 'Struk_SportCenter_SC-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}.pdf',
            image: {
                type: 'jpeg',
                quality: 1
            },
            html2canvas: {
                scale: 2,
                useCORS: true,
                scrollY: 0,
                scrollX: 0
            },
            jsPDF: {
                unit: 'in',
                format: 'a4',
                orientation: 'portrait'
            }
        };

        html2pdf().set(opt).from(wrapper).save().then(function() {
            parent.insertBefore(element, wrapper);
            parent.removeChild(wrapper);
            if (btnBack) btnBack.style.display = 'inline-flex';
            if (tombolArea) tombolArea.style.display = 'flex';
        });
    }
</script>
