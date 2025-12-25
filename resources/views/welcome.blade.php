<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare - Solusi Hewan Peliharaan Bahagia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="font-sans text-gray-800 bg-white">

    <!-- Header -->
    <header class="bg-teal-600 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center py-4 px-6">
            <h1 class="text-2xl font-bold flex items-center gap-2">
                <i data-lucide="dog"></i> PetCare
            </h1>
            <nav class="hidden md:block">
                <ul class="flex space-x-8 font-medium items-center">
                    <li><a href="#services" class="hover:text-yellow-300 transition">Layanan</a></li>
                    <li><a href="#about" class="hover:text-yellow-300 transition">Tentang</a></li>
                    <!-- Tombol Dinamis -->
                    <li id="nav-auth">
                        <a href="/login" class="bg-yellow-400 text-teal-900 px-6 py-2 rounded-full font-bold hover:bg-yellow-300 transition">Masuk</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative bg-teal-50 py-24 px-6 overflow-hidden">
        <div class="container mx-auto flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 text-center md:text-left z-10">
                <h2 class="text-4xl md:text-6xl font-extrabold text-teal-900 mb-6 leading-tight">
                    Kasih Sayang Terbaik <br> untuk Sahabat Bulu Anda
                </h2>
                <p class="text-lg text-gray-600 mb-8 max-w-lg">
                    Kami menyediakan layanan manajemen hewan peliharaan terpadu, mulai dari kesehatan hingga kebahagiaan mereka.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start" id="hero-btns">
                    <a href="/register" class="bg-teal-600 text-white px-8 py-4 rounded-full font-bold shadow-lg hover:bg-teal-700 transition transform hover:-translate-y-1 text-center">
                        Daftar Sekarang
                    </a>
                    <a href="/login" class="bg-white text-teal-600 border-2 border-teal-600 px-8 py-4 rounded-full font-bold hover:bg-teal-50 transition text-center">
                        Masuk Ke Akun
                    </a>
                </div>
            </div>
            <div class="md:w-1/2 mt-12 md:mt-0 relative">
                <img src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?w=600" alt="Pet Hero" class="rounded-3xl shadow-2xl">
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="bg-white py-20 px-6">
        <div class="container mx-auto text-center">
            <h3 class="text-3xl font-bold text-teal-800 mb-4">Layanan Kami</h3>
            <div class="grid md:grid-cols-3 gap-8 mt-12">
                <div class="p-8 bg-teal-50 rounded-3xl hover:shadow-xl transition">
                    <i data-lucide="bath" class="mx-auto mb-4 text-teal-600 w-12 h-12"></i>
                    <h4 class="text-xl font-bold mb-2">Grooming</h4>
                    <p class="text-gray-600">Perawatan kebersihan dan kecantikan untuk hewan Anda.</p>
                </div>
                <div class="p-8 bg-teal-50 rounded-3xl hover:shadow-xl transition">
                    <i data-lucide="stethoscope" class="mx-auto mb-4 text-teal-600 w-12 h-12"></i>
                    <h4 class="text-xl font-bold mb-2">Cek Kesehatan</h4>
                    <p class="text-gray-600">Konsultasi dokter hewan dan vaksinasi rutin.</p>
                </div>
                <div class="p-8 bg-teal-50 rounded-3xl hover:shadow-xl transition">
                    <i data-lucide="home" class="mx-auto mb-4 text-teal-600 w-12 h-12"></i>
                    <h4 class="text-xl font-bold mb-2">Penitipan</h4>
                    <p class="text-gray-600">Hotel hewan yang aman dan nyaman saat Anda bepergian.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-teal-900 text-white py-12 text-center">
        <p class="font-bold text-xl mb-4">🐾 PetCare Indonesia</p>
        <p class="opacity-60">© 2025 PetCare. Dibuat dengan kasih sayang untuk anabul.</p>
    </footer>

    <script>
        lucide.createIcons();

        // LOGIKA CEK LOGIN:
        // Jika ada token di localStorage, ubah tombol menjadi "Ke Dashboard"
        const token = localStorage.getItem('jwt_token');
        if (token) {
            // Ubah tombol di Navbar
            document.getElementById('nav-auth').innerHTML = `
                <a href="/dashboard" class="bg-yellow-400 text-teal-900 px-6 py-2 rounded-full font-bold hover:bg-yellow-300 transition">Dashboard</a>
            `;
            // Ubah tombol di Hero
            document.getElementById('hero-btns').innerHTML = `
                <a href="/dashboard" class="bg-teal-600 text-white px-8 py-4 rounded-full font-bold shadow-lg hover:bg-teal-700 transition transform hover:-translate-y-1 text-center">
                    Kembali Ke Dashboard
                </a>
            `;
        }
    </script>
</body>
</html>
