@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Hewan Peliharaan Saya</h1>
        <button onclick="document.getElementById('modal-pet').classList.remove('hidden')" class="bg-teal-600 text-white px-6 py-2 rounded-xl font-bold shadow-lg">+ Tambah Hewan</button>
    </div>

    <div id="pet-list" class="grid md:grid-cols-2 gap-6">
        <!-- Data Hewan akan muncul di sini -->
    </div>

    <!-- Modal Tambah Hewan -->
    <div id="modal-pet" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4">
        <div class="bg-white p-8 rounded-3xl w-full max-w-md">
            <h2 class="text-2xl font-bold mb-4">Tambah Hewan Baru</h2>
            <form id="petForm" class="space-y-4">
                <input type="text" id="pet_name" placeholder="Nama Hewan" class="w-full p-3 border rounded-xl" required>
                <select id="pet_type" class="w-full p-3 border rounded-xl">
                    <option value="Kucing">Kucing</option>
                    <option value="Anjing">Anjing</option>
                    <option value="Burung">Burung</option>
                </select>
                <input type="text" id="pet_breed" placeholder="Ras (Contoh: Anggora)" class="w-full p-3 border rounded-xl">
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-teal-600 text-white py-3 rounded-xl font-bold">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-pet').classList.add('hidden')" class="flex-1 bg-gray-100 py-3 rounded-xl">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const token = localStorage.getItem('jwt_token');

    async function loadPets() {
        const list = document.getElementById('pet-list');
        try {
            const res = await fetch('/api/pets', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
            const pets = await res.json();

            list.innerHTML = '';

            if (pets.length === 0) {
                list.innerHTML = '<p class="text-gray-500 italic">Belum ada hewan terdaftar.</p>';
            }

            pets.forEach(p => {
                list.innerHTML += `
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex justify-between items-center hover:shadow-md transition">
                        <div>
                            <h3 class="text-xl font-bold text-teal-700">${p.name}</h3>
                            <p class="text-gray-500">${p.type} ${p.breed ? '• ' + p.breed : ''}</p>
                        </div>
                        <button onclick="deletePet(${p.id})" class="text-red-500 p-2 hover:bg-red-50 rounded-xl transition">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </button>
                    </div>
                `;
            });
            lucide.createIcons();
        } catch (error) {
            console.error("Gagal memuat hewan:", error);
        }
    }

    document.getElementById('petForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = e.target.querySelector('button[type="submit"]');
        btn.innerText = "Menyimpan...";

        try {
            const response = await fetch('/api/pets', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: document.getElementById('pet_name').value,
                    type: document.getElementById('pet_type').value,
                    breed: document.getElementById('pet_breed').value,
                })
            });

            if (response.ok) {
                document.getElementById('modal-pet').classList.add('hidden');
                document.getElementById('petForm').reset();
                loadPets(); // Refresh daftar hewan
            } else {
                alert("Gagal menyimpan hewan.");
            }
        } catch (error) {
            alert("Terjadi kesalahan koneksi.");
        } finally {
            btn.innerText = "Simpan";
        }
    });

    loadPets();
</script>
@endsection
