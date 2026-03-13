<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - WX Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS khusus saat di-print ke kertas */
        @media print {
            @page { margin: 1cm; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-white text-gray-800 p-8" onload="window.print()"> <div class="text-center border-b-2 border-gray-800 pb-6 mb-6">
        <h1 class="text-3xl font-black uppercase tracking-widest">WX Coffee</h1>
        <p class="text-sm text-gray-600 mt-1">Laporan Inventaris & Sisa Stok Bahan Baku</p>
        <p class="text-xs text-gray-500 mt-2">Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y H:i') }} | Oleh: {{ Auth::user()->name }}</p>
    </div>

    <table class="w-full text-left border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100 text-xs uppercase tracking-wider">
                <th class="border border-gray-300 px-4 py-3 text-center w-10">No</th>
                <th class="border border-gray-300 px-4 py-3">Nama Bahan Baku</th>
                <th class="border border-gray-300 px-4 py-3">Kategori</th>
                <th class="border border-gray-300 px-4 py-3">Supplier</th>
                <th class="border border-gray-300 px-4 py-3 text-center">Stok Akhir</th>
                <th class="border border-gray-300 px-4 py-3 text-center">Keterangan</th>
            </tr>
        </thead>
        <tbody class="text-sm">
            @foreach($items as $index => $item)
                <tr>
                    <td class="border border-gray-300 px-4 py-3 text-center">{{ $index + 1 }}</td>
                    <td class="border border-gray-300 px-4 py-3 font-bold">{{ $item->nama_bahan }}</td>
                    <td class="border border-gray-300 px-4 py-3">{{ $item->kategori }}</td>
                    <td class="border border-gray-300 px-4 py-3">{{ $item->supplier->nama_supplier ?? '-' }}</td>
                    <td class="border border-gray-300 px-4 py-3 text-center font-bold">
                        {{ $item->stok_saat_ini }} {{ $item->satuan }}
                    </td>
                    <td class="border border-gray-300 px-4 py-3 text-center text-xs">
                        {{ $item->stok_saat_ini <= $item->stok_minimum ? 'PERLU RESTOCK' : 'Aman' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-16 flex justify-end">
        <div class="text-center">
            <p class="text-sm mb-16">Mengetahui,</p>
            <p class="font-bold border-b border-gray-800 pb-1 px-4 text-sm">{{ Auth::user()->name }}</p>
            <p class="text-xs text-gray-500 mt-1">Admin / Manager</p>
        </div>
    </div>

    <div class="mt-10 text-center no-print">
        <button onclick="window.close()" class="px-6 py-2 bg-gray-200 text-gray-600 rounded-lg hover:bg-gray-300 transition text-sm font-bold">
            Tutup Halaman Ini
        </button>
    </div>

</body>
</html>

