@extends('layouts.app')

@section('title', 'Edit Bahan Baku - WX Coffee')

@section('content')
<div class="flex h-screen w-full overflow-hidden bg-wx-bg">

    @include('layouts.sidebar')

    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <header
            class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-8 flex-shrink-0 z-10">
            <div class="flex items-center">
                <a href="{{ route('items.index') }}"
                    class="mr-4 p-2 bg-gray-50 text-gray-400 rounded-lg hover:bg-gray-200 hover:text-wx-dark transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-bold text-wx-dark">Edit Bahan Baku</h2>
                    <p class="text-xs text-gray-400">Perbarui informasi bahan baku {{ $item->nama_bahan }}.</p>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">

            <div class="max-w-3xl bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <form action="{{ route('items.update', $item->id) }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-wx-dark mb-2">Nama Bahan Baku <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nama_bahan" required value="{{ $item->nama_bahan }}"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown transition">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-wx-dark mb-2">Kategori <span
                                    class="text-red-500">*</span></label>
                            <select name="kategori" required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown transition appearance-none">
                                <option value="Biji Kopi" {{ $item->kategori == 'Biji Kopi' ? 'selected' : '' }}>Biji
                                    Kopi</option>
                                <option value="Susu & Dairy" {{ $item->kategori == 'Susu & Dairy' ? 'selected' : '' }}>
                                    Susu & Dairy</option>
                                <option value="Sirup & Perasa"
                                    {{ $item->kategori == 'Sirup & Perasa' ? 'selected' : '' }}>Sirup & Perasa</option>
                                <option value="Cup & Packaging"
                                    {{ $item->kategori == 'Cup & Packaging' ? 'selected' : '' }}>Cup & Packaging
                                </option>
                                <option value="Lainnya" {{ $item->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-wx-dark mb-2">Supplier (Pemasok)</label>
                            <select name="supplier_id"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown transition appearance-none">
                                <option value="">-- Pilih Supplier (Opsional) --</option>
                                @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ $item->supplier_id == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-wx-dark mb-2">Stok Saat Ini <span
                                    class="text-red-500">*</span></label>
                            <input type="number" name="stok_saat_ini" required min="0" step="0.01"
                                value="{{ $item->stok_saat_ini }}"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown transition">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-wx-dark mb-2">Batas Stok Minimum <span
                                    class="text-red-500">*</span></label>
                            <input type="number" name="stok_minimum" required min="0" step="0.01"
                                value="{{ $item->stok_minimum }}"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown transition">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-wx-dark mb-2">Satuan Ukur <span
                                    class="text-red-500">*</span></label>
                            <div class="flex gap-4">
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="radio" name="satuan" value="Kg" required
                                        {{ $item->satuan == 'Kg' ? 'checked' : '' }}
                                        class="text-wx-brown focus:ring-wx-brown">
                                    <span class="text-sm font-semibold text-gray-600">Kilogram (Kg)</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="radio" name="satuan" value="Liter"
                                        {{ $item->satuan == 'Liter' ? 'checked' : '' }}
                                        class="text-wx-brown focus:ring-wx-brown">
                                    <span class="text-sm font-semibold text-gray-600">Liter (L)</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="radio" name="satuan" value="Pcs"
                                        {{ $item->satuan == 'Pcs' ? 'checked' : '' }}
                                        class="text-wx-brown focus:ring-wx-brown">
                                    <span class="text-sm font-semibold text-gray-600">Pieces (Pcs)</span>
                                </label>
                            </div>
                        </div>

                    </div>

                    <div class="mt-10 flex justify-end space-x-4 border-t border-gray-50 pt-6">
                        <a href="{{ route('items.index') }}"
                            class="px-6 py-3 bg-gray-100 text-gray-500 font-bold rounded-xl hover:bg-gray-200 transition">Batal</a>
                        <button type="submit"
                            class="px-8 py-3 bg-wx-brown text-white font-bold rounded-xl hover:bg-wx-dark transition shadow-lg shadow-wx-brown/30">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</div>
@endsection
