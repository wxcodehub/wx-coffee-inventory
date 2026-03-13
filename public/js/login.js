const images = [
    'https://images.unsplash.com/photo-1559525839-b184a4d698c7?q=80&w=1000&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=1000&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1511920170033-f8396924c348?q=80&w=1000&auto=format&fit=crop'
];

let currentIndex = 0;
const bg1 = document.getElementById('bg-1');
const bg2 = document.getElementById('bg-2');

// Fungsi Slideshow Cross-fade
if (bg1 && bg2) {
    setInterval(() => {
        // Cari gambar berikutnya
        currentIndex = (currentIndex + 1) % images.length;
        const nextImage = images[currentIndex];

        // Logika pergantian: Mana yang sedang tampil, dia akan memudar (opacity 0)
        // Dan yang sedang sembunyi akan mengambil gambar baru lalu muncul (opacity 100)
        if (bg1.classList.contains('opacity-100')) {
            bg2.style.backgroundImage = `url('${nextImage}')`;
            bg1.classList.replace('opacity-100', 'opacity-0');
            bg2.classList.replace('opacity-0', 'opacity-100');
        } else {
            bg1.style.backgroundImage = `url('${nextImage}')`;
            bg2.classList.replace('opacity-100', 'opacity-0');
            bg1.classList.replace('opacity-0', 'opacity-100');
        }
    }, 5000); // Ganti setiap 5 detik
}


// 2. Fitur Toggle Show/Hide Password
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');

if(togglePassword && passwordInput) {
    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('opacity-50');
    });
}

// 3. Fitur Animasi Tombol Submit
const loginForm = document.getElementById('loginForm');
const submitBtn = document.getElementById('submitBtn');
const btnText = document.getElementById('btnText');
const btnIcon = document.getElementById('btnIcon');

if(loginForm) {
    loginForm.addEventListener('submit', function(e) {
        // e.preventDefault(); // <-- HAPUS ATAU JADIKAN KOMENTAR BARIS INI NANTI SAAT DISAMBUNG KE CONTROLLER LARAVEL

        btnText.innerText = "Memproses...";
        btnIcon.classList.add('animate-spin');
        submitBtn.classList.add('opacity-75', 'cursor-not-allowed');

        setTimeout(() => {
            btnText.innerText = "Sign In";
            btnIcon.classList.remove('animate-spin');
            submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
        }, 2000);
    });
}
