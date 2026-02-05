<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Produk::count();
        $totalCategories = Kategori::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('transaction_status', 'settlement')
                             ->orWhere('transaction_status', 'capture')
                             ->sum('gross_amount');
        
        // Recent orders
        $recentOrders = Order::orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();
        
        // Orders by status
        $ordersByStatus = Order::select('transaction_status', DB::raw('count(*) as total'))
                               ->groupBy('transaction_status')
                               ->get()
                               ->pluck('total', 'transaction_status');
        
        // Top selling products
        $topProducts = Order::where('transaction_status', 'settlement')
                           ->orWhere('transaction_status', 'capture')
                           ->get()
                           ->flatMap(function($order) {
                               return $order->items;
                           })
                           ->groupBy('id')
                           ->map(function($items) {
                               return [
                                   'name' => $items->first()['name'],
                                   'total_sold' => $items->sum('quantity')
                               ];
                           })
                           ->sortByDesc('total_sold')
                           ->take(5);
        
        return view('admin.dashboard', compact(
            'totalProducts', 
            'totalCategories', 
            'totalOrders', 
            'totalRevenue',
            'recentOrders',
            'ordersByStatus',
            'topProducts'
        ));
    }
}
