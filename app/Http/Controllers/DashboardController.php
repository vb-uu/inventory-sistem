<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $totalStockIn = StockTransaction::where('type', 'in')->sum('quantity');
        $totalStockOut = StockTransaction::where('type', 'out')->sum('quantity');
        
        // Calculate total stock value
        $totalStockValue = Product::all()->sum(function($product) {
            return $product->price * $product->stock;
        });
        
        // Get low stock products (≤ 10 units)
        $lowStockProducts = Product::where('stock', '<=', 10)->get();
        
        // Get recent transactions
        $recentTransactions = StockTransaction::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('dashboard', compact(
            'totalProducts',
            'totalUsers',
            'totalStockIn',
            'totalStockOut',
            'totalStockValue',
            'lowStockProducts',
            'recentTransactions'
        ));
    }
}
