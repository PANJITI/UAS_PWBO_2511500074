<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class BarangFactory extends Factory
{
    protected $model = Barang::class;

    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::inRandomOrder()->value('id'),
            'kode_barang' => $this->faker->unique()->numerify('BRG-####'),
            'nama_barang' => $this->faker->words(2, true),
            'tahun_pengadaan' => $this->faker->numberBetween(2000, 2025),
            'jumlah' => $this->faker->numberBetween(0, 50),
            'lokasi' => $this->faker->optional()->sentence(3),
        ];
    }
}