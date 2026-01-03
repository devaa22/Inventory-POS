<h2>Stock Movement</h2>

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="/stock-movements">
    @csrf

    <label>Produk</label>
    <select name="product_id" required>
        @foreach($products as $product)
            <option value="{{ $product->id }}">
                {{ $product->sku }} - {{ $product->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Cabang</label>
    <select name="branch_id" required>
        @foreach($branches as $branch)
            <option value="{{ $branch->id }}">
                {{ $branch->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Jenis</label>
    <select name="type">
        <option value="in">Barang Masuk</option>
        <option value="out">Barang Keluar</option>
    </select>

    <br><br>

    <label>Jumlah</label>
    <input type="number" name="quantity" min="1" required>

    <br><br>

    <label>Catatan</label>
    <input type="text" name="note">

    <br><br>

    <button type="submit">Simpan</button>
</form>
