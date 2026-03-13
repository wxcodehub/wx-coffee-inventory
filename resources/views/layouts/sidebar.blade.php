<div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden transition-opacity duration-300"></div>

<aside id="sidebar" class="bg-[#382218] w-64 h-screen flex-shrink-0 fixed md:relative z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col shadow-2xl md:shadow-none">

    <div onclick="toggleSidebar()" class="h-20 flex items-center justify-center cursor-pointer hover:bg-white/5 transition border-b border-white/10 mt-4 md:mt-0">
        <h2 class="text-2xl font-black text-white tracking-widest flex items-center">
            <svg class="w-6 h-6 mr-2 text-wx-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            WX COFFEE
        </h2>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <a href="/dashboard" class="flex items-center px-4 py-3 {{ request()->is('dashboard') ? 'bg-wx-brown text-white' : 'text-wx-light hover:bg-wx-brown/30' }} rounded-xl transition-all">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="font-semibold">Dashboard</span>
        </a>

        <p class="px-4 pt-4 pb-2 text-xs font-bold text-wx-light/40 uppercase tracking-widest">Master Data</p>
        <a href="/items" class="flex items-center px-4 py-3 {{ request()->is('items*') ? 'bg-wx-brown text-white' : 'text-wx-light hover:bg-wx-brown/30' }} rounded-xl transition-all">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            <span class="font-medium">Bahan Baku</span>
        </a>
        <a href="/suppliers" class="flex items-center px-4 py-3 {{ request()->is('suppliers*') ? 'bg-wx-brown text-white' : 'text-wx-light hover:bg-wx-brown/30' }} rounded-xl transition-all">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            <span class="font-medium">Data Supplier</span>
        </a>

        <p class="px-4 pt-4 pb-2 text-xs font-bold text-wx-light/40 uppercase tracking-widest">Transaksi </p>
        <a href="/stock-entries" class="flex items-center px-4 py-3 {{ request()->is('stock-entries*') ? 'bg-wx-brown text-white' : 'text-wx-light hover:bg-wx-brown/30' }} rounded-xl transition-all">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            <span class="font-medium">Stok Masuk/Keluar</span>
        </a>

        <p class="px-4 pt-4 pb-2 text-xs font-bold text-wx-light/40 uppercase tracking-widest">Laporan </p>
        <a href="/reports" class="flex items-center px-4 py-3 {{ request()->is('reports*') ? 'bg-wx-brown text-white' : 'text-wx-light hover:bg-wx-brown/30' }} rounded-xl transition-all">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span class="font-medium">Cetak Laporan</span>
        </a>
    </nav>

    <div class="p-4 border-t border-wx-brown/20 bg-wx-dark/50">
        <a href="{{ route('logout') }}" class="flex items-center justify-center w-full px-4 py-2.5 text-sm font-bold text-red-400 bg-red-500/10 hover:bg-red-500 hover:text-white rounded-xl transition-all">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            Keluar Sistem
        </a>
    </div>

</aside>

