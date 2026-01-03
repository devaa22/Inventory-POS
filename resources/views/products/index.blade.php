<h1>Produk</h1>
<a href="/products/create">Tambah Produk</a>

<table border="1" cellpadding="6">
    <tr>
        <th>SKU</th>
        <th>Nama</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Aksi</th>
    </tr>
    @foreach($products as $product)
    <tr>
        <td>{{ $product->sku }}</td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->price_buy }}</td>
        <td>{{ $product->price_sell }}</td>
        <td>
            <a href="/products/{{ $product->id }}/edit">Edit</a>

            <form action="/products/{{ $product->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
