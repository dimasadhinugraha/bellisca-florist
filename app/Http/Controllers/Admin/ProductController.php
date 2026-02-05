<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori');

        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori_nama', $request->kategori);
        }

        if ($request->has('search') && $request->search) {
            $query->where('nama_produk', 'LIKE', '%' . $request->search . '%');
        }

        $products = $query->orderBy('created_at', 'DESC')->paginate(20);
        $categories = Kategori::orderBy('nama_kategori', 'ASC')->get();
        $totalProducts = Produk::count();
        $totalCategories = Kategori::count();

        return view('admin.products', compact('products', 'categories', 'totalProducts', 'totalCategories'));
    }

    public function edit($id)
    {
        $product = Produk::findOrFail($id);
        return response()->json($product);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255|unique:produk,nama_produk',
            'kategori_nama' => 'required|exists:kategori,nama_kategori',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->convertToWebp($request->file('foto'));
        }

        Produk::create($validated);

        $params = [];
        if ($request->ref_search)
            $params['search'] = $request->ref_search;
        if ($request->ref_kategori)
            $params['kategori'] = $request->ref_kategori;

        return redirect()->route('admin.products', $params)->with('success', 'Produk berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $product = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255|unique:produk,nama_produk,' . $id . ',nama_produk',
            'kategori_nama' => 'required|exists:kategori,nama_kategori',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($product->foto && file_exists(public_path($product->foto))) {
                unlink(public_path($product->foto));
            }

            $validated['foto'] = $this->convertToWebp($request->file('foto'));
        }

        $product->update($validated);

        $params = [];
        if ($request->ref_search)
            $params['search'] = $request->ref_search;
        if ($request->ref_kategori)
            $params['kategori'] = $request->ref_kategori;

        return redirect()->route('admin.products', $params)->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Request $request, $id)
    {
        $product = Produk::findOrFail($id);

        // Delete photo
        if ($product->foto && file_exists(public_path($product->foto))) {
            unlink(public_path($product->foto));
        }

        $product->delete();

        $params = [];
        if ($request->ref_search)
            $params['search'] = $request->ref_search;
        if ($request->ref_kategori)
            $params['kategori'] = $request->ref_kategori;

        return redirect()->route('admin.products', $params)->with('success', 'Produk berhasil dihapus');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('selected_ids', []);

        if (!empty($ids)) {
            $products = Produk::whereIn('nama_produk', $ids)->get();

            foreach ($products as $product) {
                if ($product->foto && file_exists(public_path($product->foto))) {
                    unlink(public_path($product->foto));
                }
                $product->delete();
            }

            $params = [];
            if ($request->ref_search)
                $params['search'] = $request->ref_search;
            if ($request->ref_kategori)
                $params['kategori'] = $request->ref_kategori;

            return redirect()->route('admin.products', $params)->with('success', 'Produk terpilih berhasil dihapus');
        }

        $params = [];
        if ($request->ref_search)
            $params['search'] = $request->ref_search;
        if ($request->ref_kategori)
            $params['kategori'] = $request->ref_kategori;

        return redirect()->route('admin.products', $params)->with('error', 'Tidak ada produk yang dipilih');
    }

    private function convertToWebp($file)
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = time() . '_' . pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '.webp';
        $path = public_path('uploads/' . $filename);

        // Ensure directory exists
        if (!file_exists(public_path('uploads'))) {
            mkdir(public_path('uploads'), 0777, true);
        }

        // Load image based on extension
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                $image = imagecreatefromjpeg($file->getRealPath());
                break;
            case 'png':
                $image = imagecreatefrompng($file->getRealPath());
                imagepalettetotruecolor($image);
                imagealphablending($image, true);
                imagesavealpha($image, true);
                break;
            case 'gif':
                $image = imagecreatefromgif($file->getRealPath());
                break;
            case 'webp':
                $image = imagecreatefromwebp($file->getRealPath());
                break;
            default:
                // Fallback for other formats
                $file->move(public_path('uploads'), $filename);
                return 'uploads/' . $filename;
        }

        // Save as webp with 80% quality
        imagewebp($image, $path, 80);
        imagedestroy($image);

        return 'uploads/' . $filename;
    }
}
