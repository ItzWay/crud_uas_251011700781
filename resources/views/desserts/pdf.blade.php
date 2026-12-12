<!DOCTYPE html>
<html><head><meta charset="utf-8">
<style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px}
h2{margin:0}p{margin:2px 0 12px;color:#555}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #999;padding:5px;text-align:left;vertical-align:middle}
th{background:#eee}
</style></head><body>
<h2>Laporan Data Menu Dessert</h2>
<p>Dicetak: {{ now()->format('d-m-Y H:i') }}</p>
<table>
<thead><tr><th>No</th><th>ID</th><th>Gambar</th><th>Nama Dessert</th><th>Komposisi</th><th>Harga</th><th>Kategori</th></tr></thead>
<tbody>
@forelse($desserts as $d)
<tr>
<td>{{ $loop->iteration }}</td><td>{{ $d->id_dessert }}</td>
<td>@if($d->gambar && file_exists(public_path('storage/'.$d->gambar)))<img src="{{ public_path('storage/'.$d->gambar) }}" width="45">@else - @endif</td>
<td>{{ $d->nama_dessert }}</td><td>{{ $d->komposisi }}</td>
<td>Rp {{ number_format($d->harga,0,',','.') }}</td><td>{{ $d->kategori }}</td>
</tr>
@empty
<tr><td colspan="7" align="center">Belum ada data.</td></tr>
@endforelse
</tbody></table>
</body></html>
