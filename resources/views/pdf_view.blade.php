<!DOCTYPE html>
<html>

<head>
    <title>Laporan Penjualan Specialist</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }

        .header h2 {
            color: #2563eb;
            margin: 0;
            text-transform: uppercase;
        }

        /* Tabel Statistik Ringkasan */
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary-table td {
            padding: 10px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .label {
            font-weight: bold;
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
        }

        .value {
            font-size: 14px;
            font-weight: bold;
            color: #1e293b;
        }

        /* Tabel Utama */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .main-table th {
            background-color: #2563eb;
            color: white;
            padding: 10px;
            text-align: center;
        }

        .main-table td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .row-even {
            background-color: #fcfcfc;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #94a3b8;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Laporan Analitik Penjualan</h2>
        <p>Universitas Dian Nusantara - Tugas UTS Analitik & Visualisasi Data</p>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="label">Total Pendapatan</div>
                <div class="value">Rp {{ number_format($total_revenue, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Total Produk Terjual</div>
                <div class="value">{{ number_format($total_qty, 0, ',', '.') }} Unit</div>
            </td>
            <td>
                <div class="label">Total Transaksi</div>
                <div class="value">{{ $total_trx }}</div>
            </td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Kategori</th>
                <th width="40">Qty</th>
                <th>Harga (Rp)</th>
                <th>Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $key => $row)
            <tr class="{{ $key % 2 == 0 ? '' : 'row-even' }}">
                <td class="text-center">{{ $row->tanggal }}</td>
                <td>{{ $row->produk }}</td>
                <td class="text-center">{{ $row->kategori }}</td>
                <td class="text-center">{{ $row->jumlah }}</td>
                <td class="text-right">{{ number_format($row->harga, 0, ',', '.') }}</td>
                <td class="text-right" style="font-weight: bold;">{{ number_format($row->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh Sistem Analitik Specialist pada: {{ date('d/m/Y H:i') }}
    </div>

</body>

</html>