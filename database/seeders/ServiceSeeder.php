<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Grooming Lengkap',
                'description' => 'Mandi, potong kuku, dan pembersihan telinga.',
                'price' => 150000
            ],
            [
                'name' => 'Vaksinasi Rutin',
                'description' => 'Vaksin tahunan untuk menjaga kekebalan tubuh.',
                'price' => 250000
            ],
            [
                'name' => 'Penitipan Hewan (Per Malam)',
                'description' => 'Fasilitas menginap nyaman dengan pengawasan 24 jam.',
                'price' => 100000
            ],
            [
                'name' => 'Konsultasi Dokter',
                'description' => 'Cek kesehatan umum oleh dokter hewan profesional.',
                'price' => 200000
            ],
        ];

        foreach ($services as $s) {
            Service::create([
                'name' => $s['name'],
                'slug' => Str::slug($s['name']), // Otomatis buat slug
                'description' => $s['description'],
                'price' => $s['price'],
            ]);
        }
    }
}
