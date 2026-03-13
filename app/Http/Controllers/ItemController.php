<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Supplier; 
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // Menampilkan halaman utama
    public function index()
    {
        $items = Item::with('supplier')->orderBy('nama_bahan', 'asc')->get();
        return view('items.index', compact('items'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        // Ambil semua data supplier untuk dimasukkan ke pilihan (dropdown)
        $suppliers = Supplier::all();
        return view('items.create', compact('suppliers'));
    }

    // Menyimpan data ke database
    public function store(Request $request)
    {
        // 1. Validasi inputan (memastikan form diisi dengan benar)
        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'stok_saat_ini' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:50',
            'supplier_id' => 'nullable|exists:suppliers,id' // Boleh kosong jika belum ada supplier
        ]);

        // 2. Simpan ke database
        Item::create($request->all());

        // 3. Kembalikan ke halaman daftar items dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Bahan baku berhasil ditambahkan!');
    }
    // Menampilkan form edit beserta data lama
    public function edit($id)
    {
        $item = Item::findOrFail($id); // Cari data barang yang mau diedit
        $suppliers = Supplier::all(); // Ambil data supplier untuk dropdown

        return view('items.edit', compact('item', 'suppliers'));
    }

    // Menyimpan perubahan data ke database
    public function update(Request $request, $id)
    {
        // 1. Validasi inputan sama seperti create
        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'stok_saat_ini' => 'required|numeric',
            'stok_minimum' => 'required|numeric',
            'satuan' => 'required|string|max:50',
            'supplier_id' => 'nullable|exists:suppliers,id'
        ]);

        // 2. Cari data yang lama, lalu timpa dengan data yang baru (update)
        $item = Item::findOrFail($id);
        $item->update($request->all());

        // 3. Kembalikan ke halaman daftar dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Data bahan baku berhasil diperbarui!');
    }


    // Menghapus data dari database
    public function destroy($id)
    {
        $item = Item::findOrFail($id); // Cari datanya berdasarkan ID
        $item->delete(); // Hapus dari database

        // Kembalikan ke halaman index dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Data bahan baku berhasil dihapus!');
    }
}
