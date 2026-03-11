<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Produk Toko</title>
</head>

<body>
    <h1>Daftar Produk Toko</h1>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produk as $p)
            <tr>
                <td>{{ $p->kode_barang }}</td>
                <td>{{ $p->nama_barang }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td>{{ $p->stok }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Belum ada data produk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>