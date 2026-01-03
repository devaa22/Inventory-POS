<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Stock;
use App\Models\StockLog;
use App\Models\Product;
use App\Models\Branch;


class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with('product','branch')->get();
        $products = Product::all();

        return view('stocks.index', compact('stocks','products'));
    }

    public function stockIn(Request $request)
    {
        DB::transaction(function () use ($request) {

            $stock = Stock::firstOrCreate(
                [
                    'product_id' => $request->product_id,
                    'branch_id'  => auth()->user()->branch_id
                ],
                ['quantity' => 0]
            );

            $stock->increment('quantity', $request->qty);

            StockLog::create([
                'product_id' => $request->product_id,
                'branch_id'  => auth()->user()->branch_id,
                'type'       => 'IN',
                'quantity'   => $request->qty
            ]);
        });

        return back();
    }
}

