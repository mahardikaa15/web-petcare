<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - PetCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-teal-50 flex items-center justify-center min-h-screen p-6">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-teal-700">🐾 PetCare</h2>
            <p class="text-gray-500 mt-2">Buat akun untuk mulai merawat anabul Anda</p>
        </div>

        <form id="registerForm" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" id="name" placeholder="Masukkan nama Anda"
                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email</label>
                <input type="email" id="email" placeholder="contoh@email.com"
                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" id="password" placeholder="••••••••"
                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-400 focus:outline-none" required>
            </div>

            <button type="submit" id="btnRegister"
                class="w-full bg-teal-600 text-white py-3 rounded-lg font-bold hover:bg-teal-700 transition duration-300 shadow-md">
                Daftar Sekarang
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Sudah punya akun?
                <a href="/login" class="text-teal-600 font-bold hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            // Ambil data dari input
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const btn = document.getElementById('btnRegister');

            // Ubah tombol jadi loading
            btn.innerText = "Memproses...";
            btn.disabled = true;

            try {
                const response = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ name, email, password })
                });

                const data = await response.json();

                if (response.ok) {
                    alert('Registrasi Berhasil! Silakan Login.');
                    window.location.href = '/login'; // Pindah ke halaman login
                } else {
                    // Tampilkan error (misal email sudah terdaftar)
                    alert('Gagal: ' + (data.message || 'Terjadi kesalahan saat mendaftar'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan koneksi ke server.');
            } finally {
                btn.innerText = "Daftar Sekarang";
                btn.disabled = false;
            }
        });
    </script>
</body>
</html>
