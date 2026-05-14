<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu; // Tambahkan import model ini

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menghapus data lama agar tidak duplikat saat seeder dijalankan ulang
        Menu::truncate(); 

        Menu::insert([
            [
                'nama_menu' => 'Matcha Latte',
                'harga' => 25000,
                'gambar' => 'matcha.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Coffee Latte',
                'harga' => 22000,
                'gambar' => 'coffee_latte.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Americano',
                'harga' => 18000,
                'gambar' => 'americano.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}