<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $customers = Customer::all();
        $sales = Sale::with('product', 'customer')->get();

        $chart = DB::table('sales')
        ->select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_price) as total')
        )
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    return view('dashboard', compact(
        'products',
        'customers',
        'sales',
        'chart'
        ));
    }

    public function store(Request $request)
    {
    $request->validate([
        'product_id' => 'required',
        'customer_id' => 'required',
        'qty' => 'required|integer|min:1',
    ]);

    $product = Product::findOrFail($request->product_id);

    $sale = Sale::create([
        'product_id' => $request->product_id,
        'customer_id' => $request->customer_id,
        'qty' => $request->qty,
        'total_price' => $product->price * $request->qty,
    ]);

    // DEBUG DARURAT
    if (!$sale) {
        dd('DATA GAGAL DISIMPAN');
    }

    return redirect()->route('dashboard')
        ->with('success', 'Transaksi berhasil disimpan');
    }
}
