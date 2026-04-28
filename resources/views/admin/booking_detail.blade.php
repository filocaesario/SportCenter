<x-app-layout>
    <div class="py-10 bg-[#fbf9f6] min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4 flex items-center justify-between no-print" id="btn-back">
                <a href="{{ route('admin.reservations') }}"
                    class="inline-flex items-center text-sm font-bold text-gray-500 hover:text-[#4A3728] transition">
                    &larr; Kembali ke Daftar Reservasi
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
                        <h2 class="text-3xl font-bold text-red-700 mb-1" style="font-family: serif;">Pesanan Ditolak
                        </h2>
                        <p class="text-red-500 text-sm">Anda telah menolak pesanan ini.</p>
                    @elseif ($booking->status == 'approved')
                        <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-[#4A3728] mb-1" style="font-family: serif;">Pesanan Lunas
                        </h2>
                        <p class="text-green-600 text-sm">Pembayaran untuk pesanan ini telah Anda konfirmasi.</p>
                    @else
                        <div class="mx-auto w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-[#4A3728] mb-1" style="font-family: serif;">Menunggu Tindakan
                        </h2>
                        <p class="text-gray-500 text-sm">Pemain sedang menunggu konfirmasi pembayaran dari Anda.</p>
                    @endif
                </div>

                <div class="border-t-2 border-dashed border-gray-200 mx-8 my-2"></div>

                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-500">Pemesan</span>
                            <span class="font-bold text-[#4A3728]">{{ $booking->user->name ?? 'User' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-500">Lapangan</span>
                            <span class="font-bold text-[#4A3728]">{{ $booking->court->name ?? 'Lapangan' }}</span>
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
                            $kodeWarna = 'text-[#D35400]'; // Default: Belum Bayar
                            if ($booking->status == 'approved') {
                                $kodeWarna = 'text-green-600';
                            }
                            if ($booking->status == 'rejected') {
                                $kodeWarna = 'text-red-600';
                            }
                        @endphp

                        <span class="text-4xl font-black tracking-wider {{ $kodeWarna }}">
                            SC-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}
                        </span>

                        <div class="mt-3">
                            @if ($booking->status == 'approved')
                                <span
                                    class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-1 rounded uppercase">LUNAS</span>
                            @elseif ($booking->status == 'rejected')
                                <span
                                    class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-1 rounded uppercase">DITOLAK</span>
                            @else
                                <span
                                    class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-1 rounded uppercase">BELUM
                                    DIBAYAR</span>
                            @endif
                        </div>
                    </div>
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
                        <h3 class="font-bold text-white text-sm">Rincian Tagihan</h3>
                    </div>
                    <div class="p-5 bg-white">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="font-bold text-gray-800">{{ $booking->court->category ?? 'Lapangan' }}</p>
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
                                Tagihan</span>
                            <span class="font-bold text-2xl text-[#D35400]">Rp
                                {{ number_format($totalHarga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-[#4A3728] text-center py-4 text-white text-xs tracking-wider">
                    Panel Admin SportCenter
                </div>

            </div>

            <div id="area-tombol" class="mt-8 mb-10 no-print">
                @if ($booking->status == 'pending')
                    <div
                        class="flex flex-col sm:flex-row justify-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <form action="{{ route('admin.booking.update', $booking->id) }}" method="POST"
                            class="w-full sm:w-auto">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" onclick="return confirm('Yakin ingin MENOLAK pesanan ini?')"
                                class="w-full sm:w-auto px-6 py-3 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 font-bold rounded-xl text-sm transition flex items-center justify-center">
                                ❌ Tolak Pesanan
                            </button>
                        </form>

                        <form action="{{ route('admin.booking.pay', $booking->id) }}" method="POST"
                            class="w-full sm:w-auto">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                onclick="return confirm('Konfirmasi bahwa pemain telah MEMBAYAR LUNAS?')"
                                class="w-full sm:w-auto px-8 py-3 bg-[#10B981] hover:bg-emerald-600 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-emerald-500/30 flex items-center justify-center gap-2">
                                ✅ Konfirmasi Lunas
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex justify-center gap-4">
                        <button onclick="window.print()"
                            class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold rounded-full text-sm transition">
                            🖨️ Cetak Printer
                        </button>
                        <button onclick="downloadPDF()"
                            class="px-6 py-2.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-bold rounded-full text-sm transition">
                            📥 Unduh PDF Admin
                        </button>
                    </div>
                @endif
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

        .no-print {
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
            filename: 'Admin_Struk_SC-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}.pdf',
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
            if (btnBack) btnBack.style.display = 'flex';
            if (tombolArea) tombolArea.style.display = 'block';
        });
    }
</script>
