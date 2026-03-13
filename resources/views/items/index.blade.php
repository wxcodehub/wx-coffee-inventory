@extends('layouts.app')

@section('title', 'Data Bahan Baku - WX Coffee')

@section('content')
<div class="flex h-screen w-full overflow-hidden bg-wx-bg">

    @include('layouts.sidebar')

    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <header
            class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-4 md:px-8 flex-shrink-0 shadow-sm z-10">
            <div class="flex items-center">
                <button onclick="toggleSidebar()"
                    class="mr-4 p-2 bg-wx-bg text-wx-brown rounded-xl md:hidden hover:bg-wx-light transition focus:outline-none shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <div>
                    <h2 class="text-xl font-bold text-wx-dark">Bahan Baku</h2>
                    <p class="text-xs text-gray-400 hidden md:block">Kelola semua daftar bahan baku (Items) untuk
                        kebutuhan WX Coffee.</p>
                </div>
            </div>
            <a href="{{ route('items.create') }}"
                class="flex items-center px-4 py-2 bg-wx-brown text-white rounded-lg font-bold text-sm hover:bg-wx-dark transition-colors shadow-md shadow-wx-brown/30 whitespace-nowrap">
                <svg class="w-5 h-5 mr-1 md:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span class="hidden md:inline">Tambah Bahan Baku</span>
                <span class="md:hidden">Tambah</span>
            </a>
        </header>

        <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
            @if(session('success'))
            <div
                class="mb-6 px-4 py-3 bg-green-50 border border-green-200 text-green-600 rounded-xl flex items-center justify-between shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-semibold text-sm">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.style.display='none'"
                    class="text-green-400 hover:text-green-600 focus:outline-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
            @endif

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
                    <div class="relative">
                        <input type="text" placeholder="Cari bahan baku..."
                            class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown w-64">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="text-xs text-gray-400 uppercase tracking-widest bg-gray-50 border-y border-gray-100">
                                <th class="px-6 py-4 font-bold">No</th>
                                <th class="px-6 py-4 font-bold">Nama Bahan</th>
                                <th class="px-6 py-4 font-bold">Kategori</th>
                                <th class="px-6 py-4 text-center font-bold">Stok Saat Ini</th>
                                <th class="px-6 py-4 text-center font-bold">Stok Min.</th>
                                <th class="px-6 py-4 font-bold">Supplier</th>
                                <th class="px-6 py-4 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="text-sm divide-y divide-gray-50">
                            @forelse($items as $index => $item)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-bold text-wx-dark">{{ $item->nama_bahan }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $item->kategori }}</td>

                                <td
                                    class="px-6 py-4 text-center font-black {{ $item->stok_saat_ini <= $item->stok_minimum ? 'text-red-500' : 'text-wx-dark' }}">
                                    {{-- Menghilangkan nol mubazir di belakang koma tapi tetap menjaga desimal --}}
                                    {{ number_format($item->stok_saat_ini, ($item->stok_saat_ini == floor($item->stok_saat_ini) ? 0 : 1), '.', '') }}
                                    <span class="text-xs font-normal text-gray-400">{{ $item->satuan }}</span>
                                </td>

                                <td class="px-6 py-4 text-center text-gray-500">
                                    {{ $item->stok_minimum + 0 }}
                                </td>

                                <td class="px-6 py-4 text-gray-500 text-xs">
                                    {{ $item->supplier ? $item->supplier->nama_supplier : '-' }}
                                </td>

                                <td class="px-6 py-4 text-center space-x-2">
                                    <a href="{{ route('items.edit', $item->id) }}"
                                        class="inline-block p-2 bg-blue-50 text-blue-500 rounded-lg hover:bg-blue-500 hover:text-white transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                            </path>
                                        </svg>
                                    </a>

                                    <form action="{{ route('items.destroy', $item->id) }}" method="POST"
                                        class="inline-block" onsubmit="return confirm('Yakin hapus?');">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-gray-400 italic">Belum ada data.</td>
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
