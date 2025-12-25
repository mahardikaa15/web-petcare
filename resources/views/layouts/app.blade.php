<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare Dashboard</title>
    <!-- Tailwind & Lucide Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-900">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-teal-800 text-white hidden md:flex flex-col sticky top-0 h-screen shadow-xl">
            <div class="p-6 text-2xl font-bold border-b border-teal-700">🐾 PetCare</div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="/dashboard" class="flex items-center gap-3 py-3 px-4 rounded-xl hover:bg-teal-700 transition">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
                </a>
                <a href="/pets" class="flex items-center gap-3 py-3 px-4 rounded-xl hover:bg-teal-700 transition font-medium">
                    <i data-lucide="dog" class="w-5 h-5"></i> Hewan Saya
                </a>
                <a href="/bookings/create" class="flex items-center gap-3 py-3 px-4 rounded-xl hover:bg-teal-700 transition font-medium">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i> Pesan Layanan
                </a>
            </nav>
            <div class="p-4">
                <button onclick="logout()" class="w-full flex items-center gap-3 py-3 px-4 rounded-xl bg-red-600 hover:bg-red-700 transition font-bold shadow-lg">
                    <i data-lucide="log-out" class="w-5 h-5"></i> Keluar
                </button>
            </div>
        </aside>


        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="container mx-auto">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        // Inisialisasi Ikon
        lucide.createIcons();

        // Fungsi Logout
        function logout() {
            if(confirm('Apakah Anda ingin keluar?')) {
                localStorage.removeItem('jwt_token');
                window.location.href = '/login';
            }
        }

        // Proteksi Halaman (Redirect jika tidak ada token)
        if (!localStorage.getItem('jwt_token')) {
            window.location.href = '/login';
        }
    </script>
</body>
</html>
