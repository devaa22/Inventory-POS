<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Product;
use App\Models\Branch;

class StockMovementController extends Controller
{
    public function create()
    {
        return view('stock_movements.form', [
            'products' => Product::all(),
            'branches' => Branch::all(),
        ]);
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required',
            'branch_id' => 'required',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable',
        ]);

        $stock = Stock::firstOrCreate(
            [
                'product_id' => $data['product_id'],
                'branch_id' => $data['branch_id'],
            ],
            ['quantity' => 0]
        );

        if ($data['type'] === 'out' && $stock->quantity < $data['quantity']) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        // simpan histori
        StockMovement::create($data);

        // update stok
        $stock->quantity += $data['type'] === 'in'
            ? $data['quantity']
            : -$data['quantity'];

        $stock->save();

        return back()->with('success', 'Pergerakan stok berhasil');
    }
}