@extends('layouts.app')

@section('title', 'Tambah Supplier - WX Coffee')

@section('content')
<div class="flex h-screen w-full overflow-hidden bg-wx-bg">

    @include('layouts.sidebar')

    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-8 flex-shrink-0 z-10">
            <div class="flex items-center">
                <a href="{{ route('suppliers.index') }}" class="mr-4 p-2 bg-gray-50 text-gray-400 rounded-lg hover:bg-gray-200 hover:text-wx-dark transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h2 class="text-xl font-bold text-wx-dark">Tambah Supplier</h2>
                    <p class="text-xs text-gray-400">Daftarkan vendor atau pemasok baru ke dalam sistem.</p>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">

            <div class="max-w-3xl bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <form action="{{ route('suppliers.store') }}" method="POST" class="p-8">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-wx-dark mb-2">Nama Perusahaan / Supplier <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_supplier" required placeholder="Contoh: PT. Biji Kopi Nusantara"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown transition">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-wx-dark mb-2">Nama Kontak Person</label>
                            <input type="text" name="kontak_person" placeholder="Contoh: Bpk. Budi"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown transition">
                            <p class="text-[10px] text-gray-400 mt-1">*Opsional</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-wx-dark mb-2">No. Telepon / WhatsApp</label>
                            <input type="text" name="telepon" placeholder="Contoh: 081234567890"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown transition">
                            <p class="text-[10px] text-gray-400 mt-1">*Opsional</p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-wx-dark mb-2">Alamat Lengkap</label>
                            <textarea name="alamat" rows="3" placeholder="Masukkan alamat lengkap supplier..."
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown transition resize-none"></textarea>
                            <p class="text-[10px] text-gray-400 mt-1">*Opsional</p>
                        </div>

                    </div>

                    <div class="mt-10 flex justify-end space-x-4 border-t border-gray-50 pt-6">
                        <a href="{{ route('suppliers.index') }}" class="px-6 py-3 bg-gray-100 text-gray-500 font-bold rounded-xl hover:bg-gray-200 transition">Batal</a>
                        <button type="submit" class="px-8 py-3 bg-wx-brown text-white font-bold rounded-xl hover:bg-wx-dark transition shadow-lg shadow-wx-brown/30">
                            Simpan Data
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</div>
@endsection
