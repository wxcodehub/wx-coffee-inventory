<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // 1. Menampilkan halaman daftar supplier
    public function index()
    {
        $suppliers = Supplier::orderBy('nama_supplier', 'asc')->get();
        return view('suppliers.index', compact('suppliers'));
    }

    // 2. Menampilkan form tambah supplier baru
    public function create()
    {
        return view('suppliers.create');
    }

    // 3. Menyimpan data supplier baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'kontak_person' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string'
        ]);

        Supplier::create($request->all());
        return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil ditambahkan!');
    }

    // 4. Menampilkan form edit supplier
    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    // 5. Menyimpan perubahan data supplier
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'kontak_person' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string'
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());

        return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil diperbarui!');
    }

    // 6. Menghapus data supplier
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil dihapus!');
    }
}
