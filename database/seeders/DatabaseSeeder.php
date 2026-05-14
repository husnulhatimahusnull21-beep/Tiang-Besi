<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Coffee; // Pastikan menggunakan Model Coffee.php yang ada di gambar Anda

class CoffeeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // COFFEE SERIES (8 Produk)
            ['nama' => 'Aren Latte', 'harga' => 25000, 'gambar' => 'aren-latte.jpg', 'kategori' => 'Coffee'],
            ['nama' => 'Americano', 'harga' => 20000, 'gambar' => 'americano.jpg', 'kategori' => 'Coffee'],
            ['nama' => 'Caramel Macchiato', 'harga' => 30000, 'gambar' => 'caramel.jpg', 'kategori' => 'Coffee'],
            ['nama' => 'Cafe Latte', 'harga' => 25000, 'gambar' => 'cafe-latte.jpg', 'kategori' => 'Coffee'],
            ['nama' => 'Cappuccino', 'harga' => 25000, 'gambar' => 'cappuccino.jpg', 'kategori' => 'Coffee'],
            ['nama' => 'Mocaccino', 'harga' => 28000, 'gambar' => 'mocaccino.jpg', 'kategori' => 'Coffee'],
            ['nama' => 'Espresso', 'harga' => 15000, 'gambar' => 'espresso.jpg', 'kategori' => 'Coffee'],
            ['nama' => 'V60 Manual Brew', 'harga' => 22000, 'gambar' => 'v60.jpg', 'kategori' => 'Coffee'],
            
            // NON-COFFEE SERIES (7 Produk)
            ['nama' => 'Matcha Latte', 'harga' => 28000, 'gambar' => 'matcha.jpg', 'kategori' => 'Non-Coffee'],
            ['nama' => 'Chocolate Hazelnut', 'harga' => 27000, 'gambar' => 'choco.jpg', 'kategori' => 'Non-Coffee'],
            ['nama' => 'Red Velvet', 'harga' => 27000, 'gambar' => 'red-velvet.jpg', 'kategori' => 'Non-Coffee'],
            ['nama' => 'Taro Latte', 'harga' => 27000, 'gambar' => 'taro.jpg', 'kategori' => 'Non-Coffee'],
            ['nama' => 'Thai Tea', 'harga' => 18000, 'gambar' => 'thai-tea.jpg', 'kategori' => 'Non-Coffee'],
            ['nama' => 'Lemon Tea', 'harga' => 15000, 'gambar' => 'lemon-tea.jpg', 'kategori' => 'Non-Coffee'],
            ['nama' => 'Lychee Tea', 'harga' => 20000, 'gambar' => 'lychee-tea.jpg', 'kategori' => 'Non-Coffee'],
        ];

        foreach ($data as $item) {
            Coffee::create($item);
        }
    }
}