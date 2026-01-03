@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white shadow rounded mt-6">

    <h1 class="text-2xl font-bold mb-4">POS Kasir</h1>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-2 mb-4 rounded">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/pos">
        @csrf

        <!-- Cabang -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Cabang</label>
            <select name="branch_id" class="border p-2 rounded w-full">
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>

        <h3 class="font-semibold mb-2">Produk</h3>

        <div id="items" class="space-y-2">
            <div class="flex space-x-2 item">
                <select name="items[0][product_id]" class="border p-2 rounded flex-1 product-select" data-price="{{ $products[0]->price_sell }}" onchange="updateSubtotal(this)">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price_sell }}">{{ $product->name }} ({{ number_format($product->price_sell,0) }})</option>
                    @endforeach
                </select>
                <input type="number" name="items[0][quantity]" value="1" min="1" class="border p-2 rounded w-20 quantity-input" oninput="updateSubtotal(this)">
                <span class="subtotal w-32 text-right font-semibold">Rp {{ number_format($products[0]->price_sell,0) }}</span>
                <button type="button" onclick="removeItem(this)" class="bg-red-500 text-white px-3 rounded hover:bg-red-600">Hapus</button>
            </div>
        </div>

        <button type="button" onclick="addItem()" class="mt-2 mb-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Tambah Produk</button>

        <div class="mt-4 text-lg font-semibold">
            Total: Rp <span id="total">0</span>
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600">Bayar</button>
        </div>
    </form>
</div>

<script>
let count = 1;

function addItem() {
    let container = document.getElementById('items');
    let div = document.createElement('div');
    div.classList.add('flex', 'space-x-2', 'item', 'mt-2');

    let options = `@foreach($products as $product)<option value="{{ $product->id }}" data-price="{{ $product->price_sell }}">{{ $product->name }} ({{ number_format($product->price_sell,0) }})</option>@endforeach`;

    div.innerHTML = `
        <select name="items[${count}][product_id]" class="border p-2 rounded flex-1 product-select" onchange="updateSubtotal(this)">
            ${options}
        </select>
        <input type="number" name="items[${count}][quantity]" value="1" min="1" class="border p-2 rounded w-20 quantity-input" oninput="updateSubtotal(this)">
        <span class="subtotal w-32 text-right font-semibold">Rp 0</span>
        <button type="button" onclick="removeItem(this)" class="bg-red-500 text-white px-3 rounded hover:bg-red-600">Hapus</button>
    `;
    container.appendChild(div);
    count++;
    updateTotal();
}

function removeItem(btn) {
    btn.parentElement.remove();
    updateTotal();
}

function updateSubtotal(el) {
    let row = el.closest('.item');
    let select = row.querySelector('.product-select');
    let qty = row.querySelector('.quantity-input');
    let subtotalEl = row.querySelector('.subtotal');

    let price = parseInt(select.selectedOptions[0].dataset.price);
    let quantity = parseInt(qty.value) || 0;
    subtotalEl.innerText = 'Rp ' + (price * quantity).toLocaleString();

    updateTotal();
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('#items .item').forEach(function(row){
        let select = row.querySelector('.product-select');
        let qty = row.querySelector('.quantity-input');
        let price = parseInt(select.selectedOptions[0].dataset.price);
        let quantity = parseInt(qty.value) || 0;
        total += price * quantity;
    });
    document.getElementById('total').innerText = total.toLocaleString();
}

// update total awal
updateTotal();
</script>
@endsection
