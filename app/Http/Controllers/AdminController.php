<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Booking;
use Carbon\Carbon;
use App\Models\Court;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Review;

class AdminController extends Controller
{
    public function index()
    {
        // Set zona waktu agar akurat dengan waktu lokal Indonesia
        $timezone = 'Asia/Jakarta';

        // ---------------------------------------------------------
        // 1. DATA PENDAPATAN BULAN INI
        // ---------------------------------------------------------
        $bookingsBulanIni = Booking::with('court')
            ->whereMonth('created_at', Carbon::now($timezone)->month)
            ->whereYear('created_at', Carbon::now($timezone)->year)
            ->where('status', 'approved') // PASTIKAN KAMU SUDAH MENG-APPROVE PESANAN!
            ->get();

        $totalPendapatan = 0;
        foreach ($bookingsBulanIni as $booking) {
            // Gunakan strtotime yang lebih aman untuk menghitung selisih jam
            $waktuMulai = strtotime($booking->jam_mulai);
            $waktuSelesai = strtotime($booking->jam_selesai);

            if ($waktuMulai && $waktuSelesai && $waktuSelesai > $waktuMulai) {
                $durasiJam = ($waktuSelesai - $waktuMulai) / 3600;

                // Fallback: Jika nama kolommu bukan harga_per_jam, sistem akan mencoba mencari kolom 'harga'
                $hargaLap = $booking->court->harga_per_jam ?? $booking->court->harga ?? 0;

                $totalPendapatan += ($durasiJam * $hargaLap);
            }
        }

        $totalReservasi = Booking::count();
        $totalPelanggan = User::where('role', 'user')->count();
        $lapanganAktif = Court::where('status', 'tersedia')->count();

        // ---------------------------------------------------------
        // 2. DATA GRAFIK 7 HARI TERAKHIR
        // ---------------------------------------------------------
        $revenueLabels = [];
        $revenueData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now($timezone)->subDays($i);
            $revenueLabels[] = $date->translatedFormat('D'); // Sen, Sel, Rab...

            $bookingsHariIni = Booking::with('court')
                ->whereDate('created_at', $date->toDateString())
                ->where('status', 'approved')
                ->get();

            $pendapatanHariIni = 0;
            foreach ($bookingsHariIni as $booking) {
                $waktuMulai = strtotime($booking->jam_mulai);
                $waktuSelesai = strtotime($booking->jam_selesai);

                if ($waktuMulai && $waktuSelesai && $waktuSelesai > $waktuMulai) {
                    $durasiJam = ($waktuSelesai - $waktuMulai) / 3600;
                    $hargaLap = $booking->court->harga_per_jam ?? $booking->court->harga ?? 0;
                    $pendapatanHariIni += ($durasiJam * $hargaLap);
                }
            }
            $revenueData[] = $pendapatanHariIni;
        }

        // ---------------------------------------------------------
        // 3. GRAFIK KATEGORI POPULER
        // ---------------------------------------------------------
        // Ambil semua data (tidak peduli bulan apa) agar grafiknya selalu terisi
        $allApprovedBookings = Booking::with('court')
            ->where('status', 'approved')
            ->get();

        $categoryCounts = [];
        foreach ($allApprovedBookings as $booking) {
            if ($booking->court) {
                $cat = $booking->court->category ?? 'Lainnya'; // Pastikan ada kolom 'category' di tabel courts
                if (!isset($categoryCounts[$cat])) {
                    $categoryCounts[$cat] = 0;
                }
                $categoryCounts[$cat]++;
            }
        }

        // Jika data benar-benar kosong, buat data dummy sementara agar grafik tidak error/hilang
        if (empty($categoryCounts)) {
            $categoryLabels = ['Belum ada pesanan'];
            $categoryData = [1];
        } else {
            $categoryLabels = array_keys($categoryCounts);
            $categoryData = array_values($categoryCounts);
        }

        // ---------------------------------------------------------
        // 4. TABEL RESERVASI TERBARU
        // ---------------------------------------------------------
        $bookings = Booking::with(['user', 'court'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPendapatan',
            'totalReservasi',
            'totalPelanggan',
            'lapanganAktif',
            'revenueLabels',
            'revenueData',
            'categoryLabels',
            'categoryData',
            'bookings'
        ));
    }

    public function reservations()
    {
        // Pastikan ada ->where('is_visible_admin', true) sebelum get()
        $bookings = Booking::with(['user', 'court'])
            ->where('is_visible_admin', true)
            ->latest()
            ->get();

        return view('admin.reservations', compact('bookings'));
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Status booking berhasil diperbarui!');
    }
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update(['is_visible_admin' => false]);

        return back()->with('success', 'Riwayat berhasil disembunyikan dari layar Admin.');
    }

    public function calendar()
    {
        // Cukup tampilkan view-nya saja, datanya akan ditarik otomatis oleh FullCalendar lewat API
        return view('admin.calendar');
    }

    public function indexCourt()
    {
        // Ambil semua data lapangan dari database
        $courts = Court::all();

        return view('admin.court_index', compact('courts'));
    }

    // Menampilkan halaman form tambah lapangan
    public function createCourt()
    {
        return view('admin.court_create');
    }

    // Memproses data dan foto yang dikirim
    public function storeCourt(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:futsal,badminton,basket,voli,tenis', // Validasi baru
            'harga_per_jam' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,perbaikan,coming_soon',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courts', 'public');
        }

        Court::create($data);

        return redirect()->route('admin.court.index')->with('success', 'Lapangan berhasil ditambahkan!');
    }

    public function editCourt($id)
    {
        $court = Court::findOrFail($id);
        return view('admin.court_edit', compact('court'));
    }

    // Memproses update data
    public function updateCourt(Request $request, $id)
    {
        $court = Court::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'harga_per_jam' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,perbaikan,coming_soon',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'harga_per_jam' => $request->harga_per_jam,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            // Hapus foto lama jika ada
            if ($court->image) {
                Storage::disk('public')->delete($court->image);
            }
            // Simpan foto baru
            $data['image'] = $request->file('image')->store('courts', 'public');
        }

        $court->update($data);

        return redirect()->route('admin.court.index')->with('success', 'Data lapangan berhasil diperbarui!');
    }

    // Menghapus lapangan
    public function destroyCourt($id)
    {
        $court = Court::findOrFail($id);

        // Hapus foto dari storage
        if ($court->image) {
            Storage::disk('public')->delete($court->image);
        }

        $court->delete();

        return redirect()->route('admin.court.index')->with('success', 'Lapangan berhasil dihapus!');
    }
    public function downloadReport(Request $request)
    {
        // Contoh: Ambil data minggu ini yang statusnya 'approved'
        $bookings = Booking::with(['user', 'court'])
            ->where('status', 'approved')
            ->whereBetween('tanggal_main', [now()->startOfWeek(), now()->endOfWeek()])
            ->get();

        $total_pendapatan = $bookings->sum(function ($b) {
            return $b->court->harga_per_jam;
        });

        $pdf = Pdf::loadView('admin.report_pdf', compact('bookings', 'total_pendapatan'));
        return $pdf->download('Laporan_Mingguan_SportCenter.pdf');
    }
    // Fungsi untuk menampilkan halaman detail pesanan
    public function show($id)
    {
        $booking = Booking::with(['court', 'user'])->findOrFail($id);
        return view('admin.booking_detail', compact('booking'));
    }

    // Fungsi saat tombol "Terima Pembayaran" ditekan
    public function confirmPayment($id)
    {
        $booking = Booking::findOrFail($id);

        // Ubah status menjadi approved (disetujui/lunas)
        $booking->update(['status' => 'approved']);

        return back()->with('success', 'Pembayaran berhasil diterima! Jadwal telah disetujui.');
    }
    public function indexReviews()
    {
        $reviews = Review::with(['user', 'court'])->latest()->get();

        // Hapus tanda komentar line di bawah ini untuk tes:
        // dd($reviews);

        return view('admin.reviews', compact('reviews'));
    }
    // Fungsi untuk menghapus ulasan spam
    public function destroyReview($id)
    {
        // Cari data berdasarkan ID
        $review = Review::findOrFail($id);

        // Hapus data
        $review->delete();

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Ulasan spam berhasil dihapus!');
    }
}
