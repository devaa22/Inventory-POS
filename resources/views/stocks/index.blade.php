<h3>Stok Barang</h3>

<form method="POST" action="/stocks/in">
@csrf
<select name="product_id">
@foreach($products as $p)
<option value="{{ $p->id }}">{{ $p->name }}</option>
@endforeach
</select>

<input name="qty" placeholder="Jumlah">
<button>Tambah Stok</button>
</form>

<table border="1">
<tr>
<th>Produk</th>
<th>Cabang</th>
<th>Stok</th>
</tr>

@foreach($stocks as $s)
<tr>
<td>{{ $s->product->name }}</td>
<td>{{ $s->branch->name }}</td>
<td>{{ $s->quantity }}</td>
</tr>
@endforeach
</table>
