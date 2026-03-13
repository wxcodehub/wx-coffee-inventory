<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'WX Coffee Inventory')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo_wx_cangkir.png') }}">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'wx-dark': '#4B2C20',
                        'wx-brown': '#8B5A2B',
                        'wx-light': '#E2C499',
                        'wx-bg': '#F9F7F2',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-wx-bg font-sans text-wx-dark">

    @yield('content')

    @yield('scripts')

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            // Menggeser sidebar masuk/keluar layar
            sidebar.classList.toggle('-translate-x-full');

            // Menampilkan/menyembunyikan bayangan gelap di belakangnya
            if (overlay) {
                overlay.classList.toggle('hidden');
            }
        }
    </script>
</body>
</html>
