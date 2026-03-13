@extends('layouts.app')

@section('title', 'Dashboard - WX Coffee')

@section('content')
<div class="flex h-screen w-full overflow-hidden bg-wx-bg">

    @include('layouts.sidebar')

    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-4 md:px-8 flex-shrink-0 z-10">

            <div class="flex items-center">
                <button onclick="toggleSidebar()" class="mr-4 p-2 bg-wx-bg text-wx-brown rounded-xl md:hidden hover:bg-wx-light transition focus:outline-none shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <div>
                    <h2 class="text-xl font-bold text-wx-dark">Ringkasan Inventaris</h2>
                    <p class="text-xs text-gray-400 hidden md:block">Selamat datang kembali, <span class="text-wx-brown font-semibold">{{ Auth::user()->name }}</span></p>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="text-right hidden md:block">
                    <p id="hari-ini" class="text-xs text-gray-400 font-bold uppercase">Memuat...</p>
                    <p id="tanggal-ini" class="text-sm font-bold text-wx-dark">Memuat...</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-wx-light/30 flex items-center justify-center text-wx-brown border border-wx-light/50 shadow-sm">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>

        </header>

        <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-20 h-20 bg-wx-light/10 rounded-full group-hover:scale-110 transition-transform"></div>
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Total Bahan</p>
                    <h3 class="text-3xl font-black text-wx-dark">{{ $totalBahan }}</h3>
                    <p class="text-xs {{ $persentaseBahan >= 0 ? 'text-green-500' : 'text-red-500' }} mt-2 font-bold">
                        {{ $persentaseBahan >= 0 ? '↑' : '↓' }} {{ abs($persentaseBahan) }}% <span class="text-gray-300 font-normal">vs bulan lalu</span>
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm flex flex-col justify-between {{ $stokKritis > 0 ? 'border border-red-100' : 'border border-gray-100' }}">
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Stok Kritis</p>
                        <h3 class="text-3xl font-black {{ $stokKritis > 0 ? 'text-red-600' : 'text-wx-dark' }}">
                            {{ $stokKritis }}
                        </h3>
                    </div>
                    @if($stokKritis > 0)
                        <span class="mt-2 text-[10px] font-bold py-1 px-2 bg-red-100 text-red-600 rounded-lg w-fit">Perlu Restock Segera</span>
                    @else
                        <p class="text-xs text-wx-brown mt-2 font-bold">Semua Stok Aman</p>
                    @endif
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Total Supplier</p>
                    <h3 class="text-3xl font-black text-wx-dark">{{ $totalSupplier }}</h3>
                    <p class="text-xs text-wx-brown mt-2 font-bold">
                        +{{ $mitraBaru }} <span class="text-gray-300 font-normal">Mitra baru (Bulan ini)</span>
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Transaksi Hari Ini</p>
                    <h3 class="text-3xl font-black text-wx-dark">{{ $transaksiHariIni }}</h3>
                    <p class="text-xs {{ $transaksiHariIni > 0 ? 'text-green-500' : 'text-gray-400' }} mt-2 font-bold">
                        {{ $transaksiHariIni > 0 ? 'Terpantau Lancar' : 'Belum ada transaksi' }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                        <h3 class="font-black text-wx-dark uppercase tracking-tight">Peringatan Stok Rendah</h3>
                        <a href="/items" class="text-xs font-bold text-wx-brown hover:underline">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[10px] text-gray-400 uppercase tracking-widest bg-gray-50/50">
                                    <th class="px-6 py-4">Bahan Baku</th>
                                    <th class="px-6 py-4 text-center">Stok</th>
                                    <th class="px-6 py-4 text-center">Status</th>
                                    <th class="px-6 py-4"></th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-50">
                                @forelse($lowStockItems as $item)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4 font-bold text-wx-dark italic">{{ $item->nama_bahan }}</td>

                                    <td class="px-6 py-4 text-center text-red-600 font-black">
                                        {{ $item->stok_saat_ini + 0 }} {{ $item->satuan }}
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <span class="px-2 py-1 bg-red-100 text-red-600 rounded-md text-[10px] font-black uppercase">Low</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('items.edit', $item->id) }}" class="text-wx-brown font-bold text-xs hover:text-wx-dark">Update</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-400 font-medium">
                                        Keren! Semua stok bahan baku WX Coffee saat ini aman.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-black text-wx-dark uppercase tracking-tight mb-6">Aktivitas Terakhir</h3>
                    <div class="space-y-6">
                        @forelse($aktivitasTerakhir as $aktivitas)
                        <div class="flex items-start">
                            <div class="w-2 h-2 mt-2 rounded-full mr-4 ring-4 {{ $aktivitas->tipe_transaksi == 'Masuk' ? 'bg-green-500 ring-green-100' : 'bg-red-500 ring-red-100' }}"></div>
                            <div>
                                <p class="text-xs font-bold text-wx-dark">
                                    Stok {{ $aktivitas->tipe_transaksi }}:
                                    {{ $aktivitas->item ? $aktivitas->item->nama_bahan : 'Barang Dihapus' }}
                                </p>
                                <p class="text-[10px] text-gray-400 italic">
                                    {{ $aktivitas->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        @empty
                        <p class="text-xs text-gray-400 italic text-center py-4">Belum ada aktivitas terbaru.</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </main>
</div>

<script>
    function updateWaktu() {
        const sekarang = new Date();

        // Daftar nama hari dan bulan dalam bahasa Indonesia
        const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        // Mengambil data hari ini
        const hari = namaHari[sekarang.getDay()];
        const tanggal = sekarang.getDate();
        const bulan = namaBulan[sekarang.getMonth()];
        const tahun = sekarang.getFullYear();

        // Memasukkan data ke dalam HTML secara langsung
        document.getElementById('hari-ini').innerText = hari;
        document.getElementById('tanggal-ini').innerText = tanggal + ' ' + bulan + ' ' + tahun;
    }

    // Jalankan fungsi updateWaktu setiap 1 detik
    setInterval(updateWaktu, 1000);

    // Panggil langsung saat halaman pertama kali dibuka
    updateWaktu();
</script>

@endsection
