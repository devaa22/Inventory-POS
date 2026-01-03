<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Branch;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'kasir') {
            return redirect('/pos');
        }

        if ($user->role === 'admin') {
            $salesToday = Sale::where('branch_id', $user->branch_id)
                ->whereDate('created_at', today())
                ->sum('total');

            return view('dashboard.admin', compact('salesToday'));
        }

        // super admin
        $salesToday = Sale::whereDate('created_at', today())->sum('total');
        $branches = Branch::count();

        return view('dashboard.super', compact('salesToday','branches'));

        dd(
        session()->all(),
        auth()->check(),
        auth()->user()
    );
    
    }
}
