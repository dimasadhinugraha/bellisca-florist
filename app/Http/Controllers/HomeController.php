<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Produk::with('kategori')
            ->orderBy('created_at', 'DESC')
            ->limit(12)
            ->get();

        $categories = Kategori::orderBy('nama_kategori', 'ASC')->get();

        return view('home', compact('products', 'categories'));
    }
}
