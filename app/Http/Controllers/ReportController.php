<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // 1. Menampilkan halaman preview laporan
    public function index()
    {
        // Ambil semua data bahan baku beserta nama suppliernya
        $items = Item::with('supplier')->orderBy('nama_bahan', 'asc')->get();
        return view('reports.index', compact('items'));
    }

    // 2. Menampilkan halaman khusus untuk dicetak (Print/PDF)
    public function print()
    {
        $items = Item::with('supplier')->orderBy('nama_bahan', 'asc')->get();
        return view('reports.print', compact('items'));
    }
}
