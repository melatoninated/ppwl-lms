<?php

namespace Database\Seeders;

use App\Models\Materi;
use Illuminate\Database\Seeder;

class MateriSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 20; $i++) {
            Materi::create([
                'judul' => fake()->sentence(3),
                'nama_guru' => fake()->name(),
                'harga' => fake()->numberBetween(20000, 150000),
                'tgl_terbit' => fake()->date(),
            ]);
        }
    }
}