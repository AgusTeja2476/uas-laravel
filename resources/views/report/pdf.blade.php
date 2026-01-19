<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; }
    </style>
</head>
<body>

<h3 align="center">LAPORAN TRANSAKSI</h3>

<table>
<tr>
<th>Produk</th>
<th>Pelanggan</th>
<th>Qty</th>
<th>Total</th>
</tr>

@foreach($sales as $s)
<tr>
<td>{{ $s->product->name }}</td>
<td>{{ $s->customer->name }}</td>
<td>{{ $s->qty }}</td>
<td>Rp {{ number_format($s->total_price) }}</td>
</tr>
@endforeach

</table>
</body>
</html>
