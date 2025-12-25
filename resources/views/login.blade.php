<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-teal-50 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-96">
        <h2 class="text-2xl font-bold text-center text-teal-700 mb-6">Login PetCare</h2>
        <form id="loginForm" class="space-y-4">
            <input type="email" id="email" placeholder="Email" class="w-full p-3 border rounded-lg" required>
            <input type="password" id="password" placeholder="Password" class="w-full p-3 border rounded-lg" required>
            <button type="submit" class="w-full bg-teal-600 text-white py-3 rounded-lg font-bold hover:bg-teal-700">Masuk</button>
        </form>
        <p class="mt-4 text-center text-sm">Belum punya akun? <a href="/register" class="text-teal-600 font-bold">Daftar</a></p>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const response = await fetch('/api/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, password })
            });

            const data = await response.json();
            if (response.ok) {
                localStorage.setItem('jwt_token', data.token); // Simpan JWT
                window.location.href = '/dashboard';
            } else {
                alert(data.error);
            }
        });
    </script>
</body>
</html>
