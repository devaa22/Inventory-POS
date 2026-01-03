<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\PosTransaction;

class PosController extends Controller
{
    public function create()
    {
        return view('pos.create', [
            'branches' => Branch::all(),
            'products' => Product::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => 'required',
            'items' => 'required|array',
            'items.*.product_id' => 'required',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $total = 0;

        foreach ($data['items'] as $item) {
            $stock = Stock::firstOrCreate(
                ['product_id' => $item['product_id'], 'branch_id' => $data['branch_id']],
                ['quantity' => 0]
            );

            if ($stock->quantity < $item['quantity']) {
                return back()->with('error', 'Stok tidak cukup untuk ' . $stock->product->name);
            }

            // Kurangi stok
            $stock->quantity -= $item['quantity'];
            $stock->save();

            // Catat movement
            StockMovement::create([
                'product_id' => $item['product_id'],
                'branch_id' => $data['branch_id'],
                'type' => 'out',
                'quantity' => $item['quantity'],
                'note' => 'POS Sale',
            ]);

            // Hitung total
            $total += $item['quantity'] * $stock->product->price_sell;
        }

        // Simpan transaksi
        PosTransaction::create([
            'branch_id' => $data['branch_id'],
            'total' => $total,
        ]);

        return back()->with('success', 'Transaksi berhasil');
    }
}
