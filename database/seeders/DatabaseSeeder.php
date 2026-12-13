<?php
namespace Database\Seeders;

use App\Models\{Produk, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], ['password' => 'admin123']);
        $data = [
            ['Buku Tulis 58 Lembar', 'Buku', 6000, 120],
            ['Pulpen Gel Hitam', 'Alat Tulis', 4500, 200],
            ['Pensil 2B', 'Alat Tulis', 3000, 150],
            ['Stabilo Pastel', 'Alat Tulis', 9500, 60],
            ['Map Plastik A4', 'Perlengkapan', 5000, 80],
            ['Sketchbook A5', 'Buku', 22000, 35],
        ];
        foreach ($data as $i => [$n, $k, $h, $s]) {
            Produk::updateOrCreate(['nama_produk' => $n],
                ['kategori' => $k, 'harga' => $h, 'stok' => $s, 'gambar' => 'img' . ($i + 1) . '.jpg']);
        }
    }
}
