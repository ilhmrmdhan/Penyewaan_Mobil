<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi - {{ $sewa->no_kwitansi }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff;
            padding: 20px;
            font-size: 12px;
        }
        .kwitansi {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #333;
            padding: 30px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #ff9f43;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            font-size: 12px;
        }
        .info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .info-left, .info-right {
            width: 48%;
        }
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        .info-label {
            width: 120px;
            font-weight: 600;
        }
        .info-value {
            flex: 1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #ff9f43;
            color: #333;
            font-weight: 600;
        }
        .total-row {
            font-weight: 700;
            background: #f8f9fa;
        }
        .terbilang {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .terbilang label {
            font-weight: 600;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }
        .signature {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 5px;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        .btn-print {
            background: #ff9f43;
            color: #333;
            border: none;
            padding: 10px 30px;
            font-size: 14px;
            cursor: pointer;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .btn-print:hover {
            background: #ff8c1a;
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center;">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Kwitansi</button>
        <a href="{{ route('sewa.detail', $sewa->no_kwitansi) }}" style="margin-left: 10px;">Kembali</a>
    </div>

    <div class="kwitansi">
        <div class="header">
            <h1>SURYA RENTAL MOBIL</h1>
            <p>Jl. Contoh Alamat No. 123, Kota</p>
            <p>Telp: 0812-3456-7890 | Email: suryarentalmobil@gmail.com</p>
        </div>

        <h2 style="text-align: center; margin-bottom: 20px;">KWITANSI PENYEWAAN MOBIL</h2>

        <div class="info">
            <div class="info-left">
                <div class="info-row">
                    <span class="info-label">No Kwitansi:</span>
                    <span class="info-value">{{ $sewa->no_kwitansi }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal:</span>
                    <span class="info-value">{{ $sewa->tanggal_transaksi->format('d/m/Y') }}</span>
                </div>
            </div>
            <div class="info-right">
                <div class="info-row">
                    <span class="info-label">Nama Customer:</span>
                    <span class="info-value">{{ $sewa->user->name ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Keterangan:</span>
                    <span class="info-value">{{ $sewa->keterangan ?? '-' }}</span>
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Polisi</th>
                    <th>Jenis Mobil</th>
                    <th>Harga/Hari</th>
                    <th>Waktu Sewa</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sewa->detailPenyewaan as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $detail->no_polisi }}</td>
                    <td>{{ $detail->mobil->merk_mobil }}</td>
                    <td>Rp {{ number_format($detail->mobil->harga_sewa, 0, ',', '.') }}</td>
                    <td>{{ $detail->waktu_sewa }} hari</td>
                    <td>{{ $detail->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $detail->tanggal_kembali->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="7">TOTAL</td>
                    <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="terbilang">
            <label>Terbilang:</label>
            <span style="font-style: italic;">{{ $terbilang }}</span>
        </div>

        <div class="footer">
            <div class="signature">
                <p>Customer</p>
                <div class="signature-line">
                    {{ $sewa->user->name ?? 'N/A' }}
                </div>
            </div>
            <div class="signature">
                <p>Kasir</p>
                <div class="signature-line">
                    ____________________
                </div>
            </div>
        </div>
    </div>
</body>
</html>
