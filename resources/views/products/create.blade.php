<form method="POST" action="/products">
    @csrf

    <input name="sku" placeholder="SKU" required><br>
    <input name="name" placeholder="Nama Produk" required><br>
    <input name="price_buy" type="number" placeholder="Harga Beli" required><br>
    <input name="price_sell" type="number" placeholder="Harga Jual" required><br>

    <button type="submit">Simpan</button>
</form>
