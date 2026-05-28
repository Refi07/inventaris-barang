<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // 1. HALAMAN UTAMA: Menampilkan semua daftar barang
    public function index()
    {
        $items = Item::with('category')->paginate(10);
        return view('items.index', compact('items'));
    }

    // 2. HALAMAN TAMBAH: Menampilkan form tambah barang
    public function create()
    {
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    // 3. AKSI SIMPAN: Memasukkan barang baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:items,code|max:50',
            'stock' => 'required|integer|min:0',
        ]);

        Item::create([
            'name' => $request->name,
            'code' => $request->code,
            'stock' => $request->stock,
            'category_id' => 1, // Otomatis masuk kategori pertama
        ]);

        return redirect()->route('items.index')->with('success', 'Barang baru berhasil ditambahkan!');
    }

    // 4. HALAMAN EDIT: Menampilkan form edit barang
    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('items.edit', compact('item', 'categories'));
    }

    // 5. AKSI UPDATE: Menyimpan perubahan data barang yang diedit
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:items,code,' . $item->id,
            'stock' => 'required|integer|min:0',
        ]);

        $item->update([
            'name' => $request->name,
            'code' => $request->code,
            'stock' => $request->stock,
        ]);

        return redirect()->route('items.index')->with('success', 'Data barang berhasil diubah!');
    }

    // 6. AKSI HAPUS: Menghapus barang dari database
    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus!');
    }
}