<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Fitur Pencarian Sederhana
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
        }

        // Ambil data terbaru dengan paginasi 10 per halaman
        $products = $query->latest()->paginate(10);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'name'  => 'required|string|max:255',
        'sku'   => 'required|string|max:100|unique:products,sku',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        
        // JURUS PAKSA: Simpan langsung ke disk 'public' di dalam folder 'products'
        // Ini akan otomatis membuat folder 'storage/app/public/products'
        $path = $file->store('products', 'public');
        
        // Hasil $path adalah "products/nama_file.jpg"
        // Kita simpan URL lengkapnya ke database
        $validated['image_url'] = Storage::url($path);
    }

    Product::create($validated);

    return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
        'name' => 'required|string|max:255',
        'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('image')) {
        // Konsisten dengan fungsi store: pakai disk 'public'
        $path = $request->file('image')->store('products', 'public');
        
        // Storage::url akan menghasilkan "/storage/products/namafile.jpg"
        $validated['image_url'] = Storage::url($path);
        
        // Opsi: Hapus foto lama agar storage tidak penuh (Opsional)
        if ($product->image_url) {
            $oldPath = str_replace('storage/', 'public/', $product->image_url);
            Storage::delete($oldPath);
        }
    }

    $product->update($validated);

    return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        // Menggunakan SoftDeletes: Data tidak benar-benar terhapus dari DB
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus (disembunyikan).');
    }
}