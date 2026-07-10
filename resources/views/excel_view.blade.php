<table border="1" style="font-family: Arial, sans-serif; border-collapse: collapse;">
    <thead>
        <tr>
            <th colspan="6" style="background-color: #f1c40f; font-size: 18px; font-weight: bold; text-align: center; height: 40px;">
                LAPORAN ANALITIK PENJUALAN - UTS
            </th>
        </tr>
        <tr>
            <th colspan="6" style="text-align: center; font-style: italic; height: 30px;">
                Diekspor pada: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}
            </th>
        </tr>

        <tr style="background-color: #2563eb; color: #ffffff; font-weight: bold;">
            <th style="width: 120px; text-align: center;">Tanggal</th>
            <th style="width: 200px; text-align: center;">Nama Produk</th>
            <th style="width: 150px; text-align: center;">Kategori</th>
            <th style="width: 100px; text-align: center;">Qty</th>
            <th style="width: 150px; text-align: center;">Harga Satuan (Rp)</th>
            <th style="width: 150px; text-align: center;">Total Pendapatan (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td style="text-align: center;">{{ $row->tanggal }}</td>
            <td>{{ $row->produk }}</td>
            <td style="text-align: center;">{{ $row->kategori }}</td>
            <td style="text-align: center;">{{ $row->jumlah }}</td>
            <td style="text-align: right;">{{ number_format($row->harga, 0, ',', '.') }}</td>
            <td style="text-align: right; background-color: #e0f2fe; font-weight: bold;">
                {{ number_format($row->total, 0, ',', '.') }}
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="background-color: #2563eb; color: #ffffff; font-weight: bold;">
            <td colspan="5" style="text-align: right;">GRAND TOTAL KESELURUHAN: </td>
            <td style="text-align: right;">{{ number_format($data->sum('total'), 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>