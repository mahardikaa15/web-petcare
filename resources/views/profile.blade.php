<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - PetCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- Untuk notifikasi bagus -->
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; display: flex; }
        .main-content { flex: 1; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px; }
        h2 { color: #0d7a5f; margin-top: 0; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-save { background: #0d7a5f; color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-save:hover { background: #0a634d; }
        .divider { margin: 30px 0; border-top: 1px solid #eee; }
    </style>
</head>
<body>

    <div class="main-content">
        <div class="card">
            <h2><i class="fas fa-user-edit"></i> Pengaturan Profil</h2>

            <!-- Form Update Profil -->
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" id="name" placeholder="Loading...">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="email" placeholder="Loading...">
            </div>
            <button class="btn-save" onclick="updateProfile()">Simpan Perubahan</button>

            <div class="divider"></div>

            <h2><i class="fas fa-lock"></i> Ganti Password</h2>
            <div class="form-group">
                <label>Password Lama</label>
                <input type="password" id="old_password">
            </div>
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" id="new_password">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" id="new_password_confirmation">
            </div>
            <button class="btn-save" style="background: #444;" onclick="updatePassword()">Update Password</button>
        </div>
    </div>

    <script>
        const token = localStorage.getItem('token'); // Pastikan token disimpan di localStorage saat login

        // 1. Ambil data profil saat halaman dibuka
        async function loadProfile() {
            try {
                const response = await fetch('/api/profile', {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                const data = await response.json();
                document.getElementById('name').value = data.user.name;
                document.getElementById('email').value = data.user.email;
            } catch (error) {
                console.error('Gagal mengambil data profil');
            }
        }

        // 2. Fungsi Update Profil (Nama & Email)
        async function updateProfile() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;

            const response = await fetch('/api/profile', {
                method: 'PUT',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ name, email })
            });

            const result = await response.json();
            if(response.ok) {
                Swal.fire('Berhasil!', 'Profil Anda telah diperbarui.', 'success');
            } else {
                Swal.fire('Gagal!', result.message || 'Cek kembali data Anda.', 'error');
            }
        }

        // 3. Fungsi Update Password
        async function updatePassword() {
            const old_password = document.getElementById('old_password').value;
            const new_password = document.getElementById('new_password').value;
            const new_password_confirmation = document.getElementById('new_password_confirmation').value;

            const response = await fetch('/api/profile/password', {
                method: 'PUT',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ old_password, new_password, new_password_confirmation })
            });

            if(response.ok) {
                Swal.fire('Berhasil!', 'Password berhasil diganti.', 'success');
                // Kosongkan input
                document.getElementById('old_password').value = '';
                document.getElementById('new_password').value = '';
                document.getElementById('new_password_confirmation').value = '';
            } else {
                Swal.fire('Error!', 'Pastikan password lama benar dan minimal 8 karakter.', 'error');
            }
        }

        loadProfile();
    </script>
</body>
</html>
