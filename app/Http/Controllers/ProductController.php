<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori');

        // Filter by category name
        if ($request->has('kategori') && $request->kategori) {
            $query->whereHas('kategori', function ($q) use ($request) {
                $q->where('nama_kategori', $request->kategori);
            });
        }

        // Search filter
        if ($request->has('search') && $request->search) {
            $query->where('nama_produk', 'LIKE', '%' . $request->search . '%');
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'low-high':
                $query->orderBy('harga', 'ASC');
                break;
            case 'high-low':
                $query->orderBy('harga', 'DESC');
                break;
            case 'name-az':
                $query->orderBy('nama_produk', 'ASC');
                break;
            default:
                $query->orderBy('created_at', 'DESC');
        }

        $products = $query->paginate(20);
        $categories = Kategori::orderBy('nama_kategori', 'ASC')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Produk::with('kategori')->findOrFail($id);
        $relatedProducts = Produk::where('kategori_nama', $product->kategori_nama)
            ->where('nama_produk', '!=', $id)
            ->limit(4)
            ->get();

        return view('products.detail', compact('product', 'relatedProducts'));
    }

    public function cart()
    {
        return view('cart');
    }

    public function checkout()
    {
        return view('checkout');
    }
}
