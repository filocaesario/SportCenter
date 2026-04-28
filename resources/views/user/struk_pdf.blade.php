<!DOCTYPE html>
<html>
<head>
    <title>Struk Booking #{{ $booking->id }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; line-height: 1.6; }
        .nota { width: 300px; margin: 0 auto; border: 1px dashed #ccc; padding: 20px; }
        .header { text-align: center; border-bottom: 1px dashed #333; margin-bottom: 15px; }
        .info { margin-bottom: 10px; }
        .info div { display: flex; justify-content: space-between; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; border-top: 1px dashed #333; padding-top: 10px; }
        .total { font-weight: bold; font-size: 16px; margin-top: 10px; border-top: 1px solid #000; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="nota">
        <div class="header">
            <h3>SPORTCENTER</h3>
            <p>Bukti Pembayaran Sah</p>
        </div>

        <div class="info">
            <p>ID Booking: #{{ $booking->id }}<br>
            Tanggal: {{ \Carbon\Carbon::parse($booking->tanggal_main)->format('d/m/Y') }}<br>
            Pelanggan: {{ $booking->user->name }}</p>

            <p><strong>Detail Lapangan:</strong><br>
            {{ $booking->court->name }} ({{ $booking->court->category }})<br>
            Waktu: {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</p>

            <div class="total">
                Total: Rp {{ number_format($booking->court->harga_per_jam, 0, ',', '.') }}
            </div>
        </div>

        <div class="footer">
            <p>Terima kasih telah berolahraga!<br>Harap datang 15 menit sebelum jadwal.</p>
        </div>
    </div>
</body>
</html>
