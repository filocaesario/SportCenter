<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan SportCenter</title>
    <style>
        /* CSS Murni untuk DOMPDF */
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-surat h1 {
            margin: 0;
            font-size: 24px;
            color: #16a34a; /* Warna Hijau mirip Tailwind */
        }
        .kop-surat p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #555;
        }
        .judul-laporan {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f3f4f6;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .bg-gray {
            background-color: #f3f4f6;
        }
        .ttd-area {
            width: 100%;
            margin-top: 50px;
        }
        .ttd-box {
            float: right;
            width: 250px;
            text-align: center;
        }
        .ttd-nama {
            margin-top: 70px;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h1>SPORTCENTER ARENA</h1>
        <p>Jl. Olahraga No. 123, Kota Sehat, Jawa Barat 12345</p>
        <p>Telp: (021) 1234-5678 | Email: info@sportcenter.com</p>
    </div>

    <div class="judul-laporan">
        Laporan Pendapatan Reservasi Lapangan
    </div>

    <p><strong>Tanggal Dicetak:</strong> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal Main</th>
                <th width="20%">Nama Pemesan</th>
                <th width="25%">Lapangan</th>
                <th width="15%">Kategori</th>
                <th width="20%">Harga (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $index => $booking)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($booking->tanggal_main)->format('d/m/Y') }}</td>
                <td>{{ $booking->user->name }}</td>
                <td>{{ $booking->court->name }}</td>
                <td class="text-center" style="text-transform: capitalize;">{{ $booking->court->category ?? '-' }}</td>
                <td class="text-right">{{ number_format($booking->court->harga_per_jam, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data reservasi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right text-bold bg-gray" style="font-weight: bold;">TOTAL PENDAPATAN</td>
                <td class="text-right bg-gray" style="font-weight: bold; color: #16a34a;">
                    Rp {{ number_format($total_pendapatan, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="ttd-area">
        <div class="ttd-box">
            <p>Mengetahui,</p>
            <p style="margin-bottom: 0;"><strong>Administrator</strong></p>
            <div class="ttd-nama">
                {{ auth()->user()->name }}
            </div>
        </div>
        <div style="clear: both;"></div>
    </div>

</body>
</html>
