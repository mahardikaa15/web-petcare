@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-xl border border-gray-100 mt-10">
    <h2 class="text-2xl font-bold text-teal-800 mb-8 flex items-center gap-3">
        <i data-lucide="edit-3" class="text-teal-600"></i> Edit Pesanan
    </h2>

    <form id="editBookingForm" class="space-y-6">
        <!-- Dropdown Layanan -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Pilih Layanan</label>
            <select id="service_id" class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-teal-400 focus:border-teal-400 outline-none transition-all appearance-none" required>
                <option value="">Memuat layanan...</option>
            </select>
        </div>

        <!-- Input Tanggal -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Ubah Tanggal Kedatangan</label>
            <input type="date" id="appointment_date" class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-teal-400 outline-none transition-all" required>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex gap-4 pt-6">
            <button type="submit" class="flex-1 bg-teal-600 text-white py-4 rounded-2xl font-bold hover:bg-teal-700 transition-all shadow-lg shadow-teal-200 transform hover:-translate-y-1">
                Simpan Perubahan
            </button>
            <a href="/dashboard" class="flex-1 bg-gray-100 text-gray-600 py-4 rounded-2xl font-bold text-center hover:bg-gray-200 transition-all">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    const uuid = "{{ $uuid }}"; // Mengambil UUID dari URL yang dilempar Laravel
    const token = localStorage.getItem('jwt_token');

    async function initEditPage() {
        try {
            // 1. Ambil daftar semua layanan untuk mengisi dropdown
            const resServices = await fetch('/api/services');
            const services = await resServices.json();
            const select = document.getElementById('service_id');

            select.innerHTML = '<option value="">-- Pilih Layanan --</option>';
            services.forEach(s => {
                select.innerHTML += `<option value="${s.id}">${s.name} - Rp${parseInt(s.price).toLocaleString()}</option>`;
            });

            // 2. Ambil data booking yang sedang diedit (berdasarkan UUID)
            const resBooking = await fetch(`/api/bookings/${uuid}`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });

            if (!resBooking.ok) {
                alert("Gagal mengambil data pesanan.");
                window.location.href = '/dashboard';
                return;
            }

            const booking = await resBooking.json();

            // 3. Masukkan data lama ke dalam form
            document.getElementById('service_id').value = booking.service_id;
            document.getElementById('appointment_date').value = booking.appointment_date;

        } catch (error) {
            console.error("Error init page:", error);
            alert("Terjadi kesalahan koneksi.");
        }
    }

    // Fungsi simpan perubahan (PUT)
    document.getElementById('editBookingForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const service_id = document.getElementById('service_id').value;
        const appointment_date = document.getElementById('appointment_date').value;

        try {
            const response = await fetch(`/api/bookings/${uuid}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ service_id, appointment_date })
            });

            if (response.ok) {
                alert('Pemesanan berhasil diperbarui!');
                window.location.href = '/dashboard';
            } else {
                const err = await response.json();
                alert('Gagal update: ' + (err.message || 'Cek kembali data Anda'));
            }
        } catch (error) {
            alert('Terjadi kesalahan sistem.');
        }
    });

    // Jalankan fungsi saat halaman dibuka
    initEditPage();
    lucide.createIcons();
</script>
@endsection
