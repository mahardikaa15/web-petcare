@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h1 class="text-4xl font-extrabold text-gray-800">Daftar Pemesanan</h1>
            <p class="text-gray-500 mt-2 text-lg">Kelola jadwal perawatan hewan kesayangan Anda.</p>
        </div>
        <a href="/bookings/create" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg transition flex items-center gap-2">
            <i data-lucide="plus"></i> Booking Baru
        </a>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr class="text-gray-600 text-sm font-bold uppercase tracking-wider">
                    <th class="px-8 py-5">Layanan</th>
                    <th class="px-8 py-5">Tanggal</th>
                    <th class="px-8 py-5 text-center">Status</th>
                    <th class="px-8 py-5">Aksi</th>
                </tr>
            </thead>
            <tbody id="booking-list" class="divide-y divide-gray-100">
                <tr>
                    <td colspan="4" class="px-8 py-10 text-center text-gray-400 italic">Memuat data...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    async function loadBookings() {
        const token = localStorage.getItem('jwt_token');
        const list = document.getElementById('booking-list');

        try {
            const response = await fetch('/api/bookings', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) throw new Error('Unauthorized');

            const bookings = await response.json();
            list.innerHTML = '';

            if (bookings.length === 0) {
                list.innerHTML = '<tr><td colspan="4" class="px-8 py-10 text-center text-gray-500 italic">Belum ada pemesanan layanan.</td></tr>';
                return;
            }

            bookings.forEach(b => {
                // Gunakan tanda BACKTICK ( ` ) di bawah ini, bukan kutip biasa
                list.innerHTML += `
                    <tr class="hover:bg-teal-50/50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="font-bold text-gray-800 text-lg">${b.service.name}</div>
                            <div class="text-xs text-gray-400 font-mono mt-1">${b.uuid}</div>
                        </td>
                        <td class="px-8 py-6 text-gray-600 font-medium">${b.appointment_date}</td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700 uppercase">
                                ${b.status}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex gap-2">
                                <a href="/bookings/detail/${b.uuid}" class="p-2 text-teal-600 hover:bg-teal-100 rounded-lg transition" title="Detail">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </a>
                                <a href="/bookings/edit/${b.uuid}" class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition" title="Edit">
                                    <i data-lucide="edit-3" class="w-5 h-5"></i>
                                </a>
                                <button onclick="deleteBooking('${b.uuid}')" class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition" title="Hapus">
                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            lucide.createIcons(); // Penting: render ikon setelah data muncul

        } catch (error) {
            console.error(error);
            list.innerHTML = '<tr><td colspan="4" class="px-8 py-10 text-center text-red-500">Gagal memuat data. Silakan login ulang.</td></tr>';
        }
    }

    async function deleteBooking(uuid) {
        if (!confirm('Hapus pesanan ini?')) return;
        const token = localStorage.getItem('jwt_token');
        await fetch(`/api/bookings/${uuid}`, {
            method: 'DELETE',
            headers: { 'Authorization': `Bearer ${token}` }
        });
        loadBookings();
    }

    loadBookings();
</script>

<script>
    // Fungsi untuk mengambil data dari API Dashboard
    async function updateDashboardStats() {
        // Ambil token dari penyimpanan browser (setelah login)
        const token = localStorage.getItem('token');

        if (!token) {
            console.error('Token tidak ditemukan, silakan login kembali.');
            return;
        }

        try {
            // Panggil API Dashboard yang sudah kita buat di Laravel
            const response = await fetch('/api/dashboard', {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (response.ok) {
                // Ganti angka 0 di HTML dengan data asli dari database
                document.getElementById('total-pets').innerText = data.total_pets;
                document.getElementById('active-bookings').innerText = data.active_bookings;
            }
        } catch (error) {
            console.error('Error saat mengambil data dashboard:', error);
        }
    }

    // Jalankan fungsi ini setiap kali halaman dibuka
    updateDashboardStats();
</script>
@endsection
