@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="/dashboard" class="text-teal-600 flex items-center gap-2 mb-6 hover:underline">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Dashboard
    </a>

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
        <div class="bg-teal-600 p-8 text-white">
            <h2 class="text-3xl font-bold">Detail Reservasi</h2>
            <p class="opacity-80">ID: {{ $uuid }}</p>
        </div>

        <div id="detail-content" class="p-8 space-y-6">
            <div class="animate-pulse flex space-x-4">
                <div class="flex-1 space-y-6 py-1">
                    <div class="h-2 bg-slate-200 rounded"></div>
                    <div class="h-2 bg-slate-200 rounded"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    async function loadDetail() {
        const token = localStorage.getItem('jwt_token');
        const response = await fetch("/api/bookings/{{ $uuid }}", {
            headers: { 'Authorization': `Bearer ${token}` }
        });
        const b = await response.json();

        document.getElementById('detail-content').innerHTML = `
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <label class="text-sm text-gray-400 uppercase font-bold tracking-wider">Layanan</label>
                    <p class="text-xl font-bold text-gray-800">${b.service.name}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-400 uppercase font-bold tracking-wider">Status</label>
                    <div><span class="px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-700 font-bold">${b.status}</span></div>
                </div>
                <div>
                    <label class="text-sm text-gray-400 uppercase font-bold tracking-wider">Tanggal Perawatan</label>
                    <p class="text-lg text-gray-700">${b.appointment_date}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-400 uppercase font-bold tracking-wider">Harga Layanan</label>
                    <p class="text-lg font-bold text-teal-600">Rp${parseInt(b.service.price).toLocaleString()}</p>
                </div>
            </div>
            <div class="pt-6 border-t mt-6">
                <label class="text-sm text-gray-400 uppercase font-bold tracking-wider">Deskripsi Layanan</label>
                <p class="text-gray-600 italic mt-2">"${b.service.description}"</p>
            </div>
        `;
    }
    loadDetail();
</script>
@endsection
