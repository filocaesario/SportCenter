<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Court;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Review;

class BookingController extends Controller
{
    public function index()
    {
        $courts = Court::all();
        return view('user.dashboard', compact('courts'));
    }

    public function create()
    {
        // Mengambil semua data lapangan dari database
        $courts = Court::all();
        return view('user.booking', compact('courts'));
    }

    public function store(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'court_id' => 'required',
            'tanggal_main' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            // tambahkan validasi lain sesuai form-mu
        ]);

        // 2. Simpan ke database (SANGAT PENTING: Tambahkan user_id & status)
        Booking::create([
            'user_id' => Auth::id(), // Mengambil ID pemain yang sedang login otomatis
            'court_id' => $request->court_id,
            'tanggal_main' => $request->tanggal_main,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'status' => 'pending', // Status awal agar masuk ke tabel "Menunggu Konfirmasi" Admin
        ]);

        // 3. Arahkan ke halaman riwayat dengan pesan sukses
        return redirect()->route('user.dashboard')->with('success', 'Booking berhasil! Menunggu konfirmasi admin.');
    }
    // ... kode function create dan store sebelumnya ...

    // Fungsi untuk Halaman Riwayat
    public function history()
    {
        $bookings = Booking::with('court')
            ->where('user_id', auth()->id())
            ->where('is_visible_user', true) // <--- Saringan ini wajib ada!
            ->latest()
            ->get();

        return view('user.history', compact('bookings'));
    }
    public function calendar()
    {
        return view('admin.calendar');
    }
    // Fungsi untuk menyediakan data ke Kalender (FullCalendar)
    public function getEvents()
    {
        // Tambahkan filter: Hanya ambil yang sakelar visibilitasnya masih true
        $bookings = Booking::with('court')
            ->whereIn('status', ['pending', 'approved'])
            ->where('is_visible_admin', true) // Pastikan Admin masih melihat
            ->where('is_visible_user', true)  // Pastikan User belum menghapus
            ->get();

        $events = [];
        foreach ($bookings as $booking) {
            $color = ($booking->status == 'approved') ? '#10b981' : '#f59e0b';
            $label = ($booking->status == 'approved') ? ' (Disetujui)' : ' (Pending)';

            $events[] = [
                'id' => $booking->id,
                'title' => $booking->court->name . $label,
                'start' => $booking->tanggal_main . 'T' . $booking->jam_mulai,
                'end' => $booking->tanggal_main . 'T' . $booking->jam_selesai,
                'backgroundColor' => $color,
                'borderColor' => $color,
                'textColor' => '#ffffff',
            ];
        }
        return response()->json($events);
    }

    public function edit($id)
    {
        // Cari booking milik user ini yang statusnya masih pending
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();

        $courts = Court::all();
        return view('user.edit', compact('booking', 'courts'));
    }

    public function update(Request $request, $id)
    {
        // Pastikan yang diedit adalah miliknya dan masih pending
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();

        $request->validate([
            'court_id' => 'required',
            'tanggal_main' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        // Cek bentrok jadwal, tapi ABAIKAN id booking yang sedang diedit ini
        $bentrok = Booking::where('court_id', $request->court_id)
            ->where('tanggal_main', $request->tanggal_main)
            ->where('status', '!=', 'rejected')
            ->where('id', '!=', $id) // <--- Ini bagian pentingnya
            ->where(function ($query) use ($request) {
                $query->where('jam_mulai', '<', $request->jam_selesai)
                    ->where('jam_selesai', '>', $request->jam_mulai);
            })->exists();

        if ($bentrok) {
            return back()->with('error', 'Maaf, perubahan jadwal ini bentrok dengan pesanan lain.');
        }

        // Update data
        $booking->update([
            'court_id' => $request->court_id,
            'tanggal_main' => $request->tanggal_main,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return redirect()->route('user.history')->with('success', 'Booking berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($booking) {
            // JIKA MASIH PENDING = PEMBATALAN
            if ($booking->status == 'pending') {
                // Hapus permanen agar hilang dari Kalender & Admin
                $booking->delete();
                return back()->with('success', 'Pemesanan berhasil dibatalkan.');
            }

            // JIKA SUDAH APPROVED/REJECTED = HAPUS RIWAYAT
            // Hanya sembunyikan dari pandangan User
            $booking->update(['is_visible_user' => false]);
            return back()->with('success', 'Riwayat berhasil dibersihkan.');
        }

        return back()->with('error', 'Data tidak ditemukan.');
    }
    public function downloadStruk($id)
    {
        $booking = Booking::with(['court', 'user'])->findOrFail($id);

        // Pastikan hanya pemilik atau admin yang bisa cetak
        if ($booking->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $pdf = Pdf::loadView('user.struk_pdf', compact('booking'));
        return $pdf->stream('Struk_Booking_' . $booking->id . '.pdf'); // stream agar terbuka di tab baru
    }
    public function receipt($id)
    {
        // Cari data booking berdasarkan ID beserta relasi lapangannya
        $booking = Booking::with('court')->findOrFail($id);

        // Keamanan: Pastikan user hanya bisa melihat struk miliknya sendiri
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Akses Ditolak. Ini bukan struk Anda.');
        }

        return view('user.receipt', compact('booking'));
    }
    public function hide($id)
    {
        $booking = Booking::findOrFail($id);

        // Keamanan: Pastikan hanya pemilik asli yang bisa menyembunyikan riwayatnya
        if ($booking->user_id === auth()->id()) {
            // Ubah visibilitas user menjadi false
            $booking->update(['is_visible_user' => false]);
            return back()->with('success', 'Berhasil dihapus dari riwayat Anda.');
        }

        return back()->with('error', 'Gagal menghapus riwayat.');
    }
    // Menampilkan form ulasan
    public function createReview($id)
    {
        $court = Court::findOrFail($id);
        return view('user.review', compact('court'));
    }

    // Memproses data yang dikirim user
    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'required|string|max:500',
        ]);

        // Simpan data secara eksplisit
        $review = new Review();
        $review->user_id = auth()->id();
        $review->court_id = $id;
        $review->rating = $request->rating;
        $review->comment = $request->ulasan;
        $review->save();

        return redirect()->route('user.dashboard')->with('success', 'Ulasan berhasil dikirim!');
    }
    public function booking()
    {
        // Mengambil semua data lapangan untuk ditampilkan di halaman booking
        $courts = Court::all();

        // Membuka halaman booking.blade.php
        return view('user.booking', compact('courts'));
    }
}
