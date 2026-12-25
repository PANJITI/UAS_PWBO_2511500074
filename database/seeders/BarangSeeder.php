<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = Kategori::where('nama_kategori', 'Komputer')->first() ?? Kategori::first();

        Barang::firstOrCreate(
            ['kode_barang' => 'BRG-0001'],
            [
                'kategori_id' => $kategori->id,
                'nama_barang' => 'PC Praktikum Core i5',
                'tahun_pengadaan' => 2024,
                'jumlah' => 20,
                'lokasi' => 'Lab Komputer 1, Meja A',
            ]
        );

        Barang::factory(20)->create();
    }
}