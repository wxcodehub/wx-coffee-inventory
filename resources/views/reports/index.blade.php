@extends('layouts.app')

@section('title', 'Laporan Inventaris - WX Coffee')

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
                    <h2 class="text-xl font-bold text-wx-dark">Cetak Laporan</h2>
                    <p class="text-xs text-gray-400 hidden md:block">Preview data inventaris sebelum dicetak atau diekspor ke PDF.</p>
                </div>
            </div>
            <a href="{{ route('reports.print') }}" target="_blank" class="flex items-center px-4 md:px-6 py-2 bg-wx-brown text-white rounded-lg font-bold text-sm hover:bg-wx-dark transition-colors shadow-md shadow-wx-brown/30 whitespace-nowrap">
                <svg class="w-5 h-5 mr-1 md:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span class="hidden md:inline">Cetak Laporan</span>
                <span class="md:hidden">Cetak</span>
            </a>
        </header>

        <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
                    <h3 class="font-black text-wx-dark uppercase tracking-tight">Data Stok Bahan Baku (Preview)</h3>
                    <p class="text-xs text-gray-500 font-bold">Tanggal: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs text-gray-400 uppercase tracking-widest bg-gray-50 border-y border-gray-100">
                                <th class="px-6 py-4 font-bold">No</th>
                                <th class="px-6 py-4 font-bold">Nama Bahan</th>
                                <th class="px-6 py-4 font-bold">Kategori</th>
                                <th class="px-6 py-4 font-bold">Supplier</th>
                                <th class="px-6 py-4 text-center font-bold">Stok Akhir</th>
                                <th class="px-6 py-4 text-center font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-50">
                            @forelse($items as $index => $item)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 font-bold text-wx-dark">{{ $item->nama_bahan }}</td>
                                    <td class="px-6 py-4 text-gray-500">{{ $item->kategori }}</td>
                                    <td class="px-6 py-4 text-gray-500">{{ $item->supplier->nama_supplier ?? '-' }}</td>
                                    <td class="px-6 py-4 text-center font-black {{ $item->stok_saat_ini <= $item->stok_minimum ? 'text-red-500' : 'text-wx-dark' }}">
                                        {{ $item->stok_saat_ini }} <span class="text-xs font-normal text-gray-400">{{ $item->satuan }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($item->stok_saat_ini <= $item->stok_minimum)
                                            <span class="px-2 py-1 bg-red-100 text-red-600 rounded-md text-[10px] font-black uppercase">Kritis</span>
                                        @else
                                            <span class="px-2 py-1 bg-green-100 text-green-600 rounded-md text-[10px] font-black uppercase">Aman</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">Tidak ada data untuk dicetak.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>
@endsection
