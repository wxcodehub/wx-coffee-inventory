@extends('layouts.app')

@section('title', 'Transaksi Stok - WX Coffee')

@section('content')
<div class="flex h-screen w-full overflow-hidden bg-wx-bg">

    @include('layouts.sidebar')

    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-4 md:px-8 flex-shrink-0 shadow-sm z-10">
            <div class="flex items-center">
                <button onclick="toggleSidebar()" class="mr-4 p-2 bg-wx-bg text-wx-brown rounded-xl md:hidden hover:bg-wx-light transition focus:outline-none shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div>
                    <h2 class="text-xl font-bold text-wx-dark">Transaksi Stok</h2>
                    <p class="text-xs text-gray-400 hidden md:block">Catat barang masuk (restock) atau barang keluar (pemakaian).</p>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">

            @if(session('success'))
            <div class="mb-6 px-4 py-3 bg-green-50 border border-green-200 text-green-600 rounded-xl flex items-center justify-between shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-semibold text-sm">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.style.display='none'" class="text-green-400 hover:text-green-600 focus:outline-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 h-fit">
                    <h3 class="font-black text-wx-dark uppercase tracking-tight mb-6 border-b border-gray-100 pb-4">Form Transaksi</h3>

                    <form action="{{ route('stock-entries.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-sm font-bold text-wx-dark mb-2">Tanggal</label>
                            <input type="date" name="tanggal_transaksi" value="{{ date('Y-m-d') }}" required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-bold text-wx-dark mb-2">Pilih Bahan Baku</label>
                            <select name="item_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown appearance-none">
                                <option value="" disabled selected>-- Pilih Barang --</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama_bahan }} (Sisa: {{ $item->stok_saat_ini }} {{ $item->satuan }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-[10px] text-red-500 mt-1">*Pastikan barang sudah didaftarkan di Master Data</p>
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-bold text-wx-dark mb-2">Jenis Transaksi</label>
                            <div class="flex space-x-4 bg-gray-50 p-2 rounded-xl border border-gray-200">
                                <label class="flex-1 flex items-center justify-center p-2 rounded-lg cursor-pointer hover:bg-green-50 transition">
                                    <input type="radio" name="tipe_transaksi" value="Masuk" required class="w-4 h-4 text-green-500 focus:ring-green-500">
                                    <span class="ml-2 text-sm font-bold text-green-600">Masuk (+)</span>
                                </label>
                                <div class="w-px bg-gray-200 my-1"></div>
                                <label class="flex-1 flex items-center justify-center p-2 rounded-lg cursor-pointer hover:bg-red-50 transition">
                                    <input type="radio" name="tipe_transaksi" value="Keluar" required class="w-4 h-4 text-red-500 focus:ring-red-500">
                                    <span class="ml-2 text-sm font-bold text-red-600">Keluar (-)</span>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-bold text-wx-dark mb-2">Jumlah</label>
                            <input type="number" step="0.01" name="jumlah" required min="0.1" placeholder="0.00"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown">
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-bold text-wx-dark mb-2">Keterangan / Catatan</label>
                            <textarea name="keterangan" rows="2" placeholder="Misal: Restock dari supplier / Barang tumpah..."
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-wx-brown text-white font-bold py-3 rounded-xl hover:bg-wx-dark transition shadow-lg shadow-wx-brown/30">
                            Simpan Transaksi
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden h-fit">
                    <div class="p-6 border-b border-gray-50 bg-gray-50/30">
                        <h3 class="font-black text-wx-dark uppercase tracking-tight">Riwayat Transaksi Terbaru</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[11px] text-gray-400 uppercase tracking-widest bg-gray-50 border-b border-gray-100">
                                    <th class="px-6 py-4 font-bold">Tanggal</th>
                                    <th class="px-6 py-4 font-bold">Bahan Baku</th>
                                    <th class="px-6 py-4 text-center font-bold">Jenis</th>
                                    <th class="px-6 py-4 text-center font-bold">Jumlah</th>
                                    <th class="px-6 py-4 font-bold">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-50">
                                @forelse($logs as $log)
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-6 py-4 text-gray-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($log->tanggal_transaksi)->format('d M Y') }}</td>

                                        <td class="px-6 py-4 font-bold text-wx-dark">
                                            {{ $log->item ? $log->item->nama_bahan : 'Barang Dihapus' }}
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            @if($log->tipe_transaksi == 'Masuk')
                                                <span class="px-2 py-1 bg-green-100 text-green-600 rounded-md text-[10px] font-black uppercase tracking-wider">Masuk</span>
                                            @else
                                                <span class="px-2 py-1 bg-red-100 text-red-600 rounded-md text-[10px] font-black uppercase tracking-wider">Keluar</span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-center font-black {{ $log->tipe_transaksi == 'Masuk' ? 'text-green-500' : 'text-red-500' }}">
                                            {{ $log->tipe_transaksi == 'Masuk' ? '+' : '-' }}{{ $log->jumlah }} <span class="text-xs font-normal text-gray-400">{{ $log->item->satuan ?? '' }}</span>
                                        </td>

                                        <td class="px-6 py-4 text-gray-500 text-xs italic">{{ $log->keterangan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                            <svg class="w-12 h-12 mx-auto mb-3 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            <p class="font-bold">Belum ada aktivitas keluar/masuk barang.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>
</div>
@endsection

