<form method="POST" action="/products/{{ $product->id }}">
    @csrf
    @method('PUT')

    <input name="sku" value="{{ $product->sku }}" required><br>
    <input name="name" value="{{ $product->name }}" required><br>
    <input name="price_buy" type="number" value="{{ $product->price_buy }}" required><br>
    <input name="price_sell" type="number" value="{{ $product->price_sell }}" required><br>

    <button type="submit">Update</button>
</form>
