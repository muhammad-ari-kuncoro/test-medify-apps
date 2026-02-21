<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2, h4 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: gray; }
    </style>
</head>
<body>

    <h2>Detail Kategori</h2>
    <hr>
    <p><strong>Nama Kategori :</strong> {{ $kategori->nama }}</p>
    <p><strong>Kode Kategori :</strong> {{ $kategori->kode }}</p>

    <h4>Daftar Item</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Harga Beli</th>
                <th>Supplier</th>
                <th>Jenis</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kategori->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ number_format($item->harga_beli) }}</td>
                    <td>{{ $item->supplier }}</td>
                    <td>{{ $item->jenis }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center">Tidak ada item</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer tanggal & waktu cetak --}}
    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now()->format('d-m-Y H:i:s') }}
    </div>

</body>
</html>
