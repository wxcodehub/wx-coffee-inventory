<?php

namespace App\Http\Controllers;

use App\Models\StockLog;
use App\Models\Item;
use Illuminate\Http\Request;

class StockLogController extends Controller
{
    // Menampilkan halaman daftar riwayat transaksi
    public function index()
    {
        $logs = StockLog::with('item')->orderBy('tanggal_transaksi', 'desc')->get();
        $items = Item::orderBy('nama_bahan', 'asc')->get(); // Untuk pilihan di form tambah

        return view('stock-entries.index', compact('logs', 'items'));
    }

    // Menyimpan transaksi dan MENGUPDATE STOK SECARA OTOMATIS
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'tipe_transaksi' => 'required|in:Masuk,Keluar',
            'jumlah' => 'required|numeric|min:0.1',
            'tanggal_transaksi' => 'required|date',
            'keterangan' => 'nullable|string|max:255'
        ]);

        // 1. Catat ke tabel riwayat (stock_logs)
        StockLog::create($request->all());

        // 2. Cari barangnya di tabel items
        $item = Item::findOrFail($request->item_id);

        // 3. Logika penambahan/pengurangan stok
        if ($request->tipe_transaksi == 'Masuk') {
            $item->stok_saat_ini += $request->jumlah; // Kalau masuk, stok bertambah
        } else {
            $item->stok_saat_ini -= $request->jumlah; // Kalau keluar, stok berkurang
        }

        // 4. Simpan update stok terbaru ke database
        $item->save();

        return redirect()->route('stock-entries.index')->with('success', 'Transaksi stok berhasil dicatat & stok bahan baku telah diupdate!');
    }
}
