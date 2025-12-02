<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use Illuminate\Http\Request;

class StockTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = StockTransaction::with('product', 'user')->get();
        return view('stock_transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = \App\Models\Product::all();
        return view('stock_transactions.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);
        $validated['user_id'] = auth()->id();
        StockTransaction::create($validated);
        // Update stock di tabel produk
        $product = \App\Models\Product::find($validated['product_id']);
        if ($validated['type'] === 'in') {
            $product->increment('stock', $validated['quantity']);
        } else {
            $product->decrement('stock', $validated['quantity']);
        }
        return redirect()->route('stock_transactions.index')->with('success', 'Transaksi stok berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(StockTransaction $stockTransaction)
    {
        return view('stock_transactions.show', compact('stockTransaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockTransaction $stockTransaction)
    {
        $products = \App\Models\Product::all();
        return view('stock_transactions.edit', compact('stockTransaction', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockTransaction $stockTransaction)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);
        $stockTransaction->update($validated);
        return redirect()->route('stock_transactions.index')->with('success', 'Transaksi stok berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockTransaction $stockTransaction)
    {
        $stockTransaction->delete();
        return redirect()->route('stock_transactions.index')->with('success', 'Transaksi stok berhasil dihapus');
    }
}
