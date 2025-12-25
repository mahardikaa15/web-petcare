@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-xl border border-gray-100 mt-10">
    <h2 class="text-2xl font-bold text-teal-800 mb-8 flex items-center gap-3">
        <i data-lucide="calendar-plus" class="text-teal-600"></i> Pesan Layanan PetCare
    </h2>

    <!-- Tambahkan di file Sidebar Anda -->
<!-- Cari bagian menu 'Pesan Layanan' dan tempel di bawahnya -->
<div class="sidebar-item">
    <a href="/profile" class="flex items-center p-3 text-white hover:bg-emerald-700 rounded-lg transition">
        <div class="w-8">
            <i class="fas fa-user-circle"></i>
        </div>
        <span class="font-medium">Profil Saya</span>
    </a>
</div>

<style>
/* Tambahkan ini di bagian CSS agar tampilan konsisten */
.nav-link {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
    transition: 0.3s;
}
.nav-link:hover {
    background: rgba(255,255,255,0.1);
}
.icon-container {
    width: 30px;
    margin-right: 10px;
}
</style>

    <form id="bookingForm" class="space-y-6">
        <!-- Pilih Hewan -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Pilih Hewan Anda</label>
            <select id="pet_id" class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-teal-400 outline-none appearance-none transition-all" required>
                <option value="">Memuat daftar hewan...</option>
            </select>
            <p id="pet-helper" class="text-xs text-gray-400 mt-2">
                Belum ada hewan? <a href="/pets" class="text-teal-600 font-bold hover:underline">Tambah di sini</a>
            </p>
        </div>

        <!-- Pilih Layanan -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Pilih Layanan</label>
            <select id="service_id" class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-teal-400 outline-none appearance-none transition-all" required>
                <option value="">Memuat layanan...</option>
            </select>
        </div>

        <!-- Tanggal -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Tanggal Kedatangan</label>
            <input type="date" id="appointment_date" class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-teal-400 outline-none transition-all" required>
        </div>

        <div class="pt-6 flex gap-4">
            <button type="submit" id="btnConfirm" class="flex-1 bg-teal-600 text-white py-4 rounded-2xl font-bold hover:bg-teal-700 transition-all shadow-lg shadow-teal-100">
                Konfirmasi Booking
            </button>
            <a href="/dashboard" class="flex-1 bg-gray-100 text-gray-600 py-4 rounded-2xl font-bold text-center hover:bg-gray-200 transition-all">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    const token = localStorage.getItem('jwt_token');

    // Fungsi Utama untuk memuat data saat halaman dibuka
    async function initBookingPage() {
        try {
            // 1. Ambil Data Hewan (Butuh Token)
            const resPets = await fetch('/api/pets', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
            const pets = await resPets.json();
            const petSelect = document.getElementById('pet_id');
            petSelect.innerHTML = '<option value="">-- Pilih Hewan --</option>';

            if (pets.length > 0) {
                pets.forEach(p => {
                    petSelect.innerHTML += `<option value="${p.id}">${p.name} (${p.type})</option>`;
                });
            } else {
                petSelect.innerHTML = '<option value="">Anda belum mendaftarkan hewan</option>';
            }

            // 2. Ambil Data Layanan (Publik/Tanpa Token)
            const resServices = await fetch('/api/services', {
                headers: { 'Accept': 'application/json' }
            });
            const services = await resServices.json();
            const serviceSelect = document.getElementById('service_id');
            serviceSelect.innerHTML = '<option value="">-- Pilih Layanan --</option>';

            services.forEach(s => {
                serviceSelect.innerHTML += `<option value="${s.id}">${s.name} - Rp${parseInt(s.price).toLocaleString()}</option>`;
            });

        } catch (error) {
            console.error("Gagal memuat data:", error);
            alert("Terjadi kesalahan saat mengambil data dari server.");
        }
    }

    // Fungsi Simpan Booking
    document.getElementById('bookingForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('btnConfirm');
        btn.innerText = "Memproses...";
        btn.disabled = true;

        const payload = {
            pet_id: document.getElementById('pet_id').value,
            service_id: document.getElementById('service_id').value,
            appointment_date: document.getElementById('appointment_date').value
        };

        try {
            const response = await fetch('/api/bookings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            if (response.ok) {
                alert('Pemesanan Berhasil!');
                window.location.href = '/dashboard';
            } else {
                const err = await response.json();
                alert('Gagal: ' + (err.error || 'Cek kembali data Anda'));
            }
        } catch (error) {
            alert('Kesalahan koneksi server.');
        } finally {
            btn.innerText = "Konfirmasi Booking";
            btn.disabled = false;
        }
    });

    // Jalankan inisialisasi
    initBookingPage();
    lucide.createIcons();
</script>
@endsection
