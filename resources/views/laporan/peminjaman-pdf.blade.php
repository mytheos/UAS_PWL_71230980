<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman Peralatan Laboratorium</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            margin: 20px;
        }
        h2 {
            margin: 0 0 4px 0;
        }
        .sub {
            margin: 0 0 12px 0;
            color: #555;
        }
        .info {
            margin-bottom: 12px;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #e9ecef;
        }
    </style>
</head>
<body>
    <h2>Laporan Peminjaman Peralatan Laboratorium</h2>
    <p class="sub">Universitas Kristen Duta Wacana - Fakultas Teknologi Informasi</p>

    <div class="info">
        Dicetak oleh: <strong>{{ $user->name }}</strong> ({{ $user->peran }}) |
        Tanggal Cetak: {{ $tanggalCetak }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Kode Alat</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->peralatan->kode_alat ?? '-' }}</td>
                    <td>{{ $item->peralatan->nama_alat ?? '-' }}</td>
                    <td>{{ $item->peralatan->kategori ?? '-' }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ optional($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td>{{ $item->tanggal_kembali ? $item->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center;">Tidak ada data transaksi peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
