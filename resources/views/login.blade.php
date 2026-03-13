@extends('layouts.app')

@section('title', 'Login - WX Coffee')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 md:p-8 w-full">

    <div class="flex flex-col md:flex-row w-full max-w-5xl bg-white rounded-3xl shadow-[0_20px_50px_rgba(75,44,32,0.15)] overflow-hidden min-h-[550px]">

        <div class="w-full md:w-1/2 bg-wx-bg p-8 md:p-12 flex flex-col justify-center relative">

            <div class="flex items-center mb-10">
                <img src="{{ asset('images/logo-wx.png') }}" alt="WX Coffee Logo" class="h-20 w-auto mr-4 mix-blend-multiply">
            </div>

            <h2 class="text-3xl font-bold text-wx-dark mb-2">Welcome back</h2>
            <p class="text-sm text-gray-500 mb-8">Silakan masuk untuk mengelola inventaris.</p>

            <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                @csrf
                <div class="mb-5">
                    <label for="username" class="block text-sm font-semibold text-wx-dark mb-1">Username</label>
                    <div class="relative">
                        <input type="text" id="username" name="username" placeholder="Masukkan username" required
                            class="w-full pl-10 pr-4 py-2 border border-wx-light rounded-lg focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown bg-white transition-colors">
                        <svg class="w-5 h-5 text-wx-light absolute left-3 top-2.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>

                <div class="mb-5">
                    <label for="password" class="block text-sm font-semibold text-wx-dark mb-1">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" placeholder="••••••••" required
                            class="w-full pl-10 pr-10 py-2 border border-wx-light rounded-lg focus:outline-none focus:border-wx-brown focus:ring-1 focus:ring-wx-brown bg-white transition-colors">
                        <svg class="w-5 h-5 text-wx-light absolute left-3 top-2.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                        </svg>

                        <button type="button" id="togglePassword" class="absolute right-3 top-2.5 text-wx-brown hover:text-wx-dark focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="w-full bg-wx-brown hover:bg-wx-dark text-wx-bg font-bold py-3 rounded-lg transition-colors duration-300 flex justify-center items-center shadow-lg shadow-wx-brown/30">
                    <span id="btnText">Sign In</span>
                    <svg id="btnIcon" class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                    </svg>
                </button>
            </form>

            <div class="mt-8 text-center text-xs text-gray-400">
                <p>Secure System for WX Coffee Internal Staff</p>
            </div>
        </div>

        <div class="hidden md:block md:w-1/2 relative overflow-hidden bg-wx-dark">

            <div id="bg-1" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-100"
                style="background-image: url('https://images.unsplash.com/photo-1559525839-b184a4d698c7?q=80&w=1000&auto=format&fit=crop');">
            </div>

            <div id="bg-2" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0">
            </div>

            <div class="absolute inset-0 bg-gradient-to-t from-wx-dark/90 via-wx-dark/50 to-transparent z-10"></div>

            <div class="absolute bottom-12 left-10 right-10 z-20">
                <h2 class="text-4xl font-bold text-wx-bg mb-4 drop-shadow-md">Akurasi di Setiap Seduhan.</h2>
                <p class="text-wx-light text-sm mb-8 leading-relaxed">
                    Kelola stok bahan baku WX Coffee dengan mudah dan akurat. Pantau ketersediaan biji kopi pilihan hingga ke cangkir pelanggan.
                </p>

                <div class="flex border-t border-wx-brown/50 pt-4">
                    <div class="mr-10">
                        <p class="text-2xl font-bold text-wx-bg">100%</p>
                        <p class="text-xs text-wx-light uppercase tracking-wider">Stok Terkontrol</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-wx-bg">Real-time</p>
                        <p class="text-xs text-wx-light uppercase tracking-wider">Pemantauan Data</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
    <script src="{{ asset('js/login.js') }}"></script>
@endsection
