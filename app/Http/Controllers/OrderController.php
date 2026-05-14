<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar menu di halaman utama.
     */
    public function index() 
    {
        $menus = [
            [
                'id' => 1,
                'nama' => 'Matcha Latte',
                'harga' => 25000,
                'img' => 'matcha.jpg'
            ],
            [
                'id' => 2,
                'nama' => 'Coffee Caramel',
                'harga' => 22000,
                'img' => 'Coffee Caramel.jpg' 
            ],
            [
                'id' => 3,
                'nama' => 'Americano',
                'harga' => 18000,
                'img' => 'americano.jpg'
            ],
            [
                'id' => 4,
                'nama' => 'Coffee Latte',
                'harga' => 22000,
                'img' => 'Coffee Latte.jpg'
            ],
            [
                'id' => 5,
                'nama' => 'Coffee Aren',
                'harga' => 20000,
                'img' => 'Coffee Aren.jpg'
            ],
            [
                'id' => 6,
                'nama' => 'Coffee Butterscotch',
                'harga' => 23000,
                'img' => 'Coffee butterscotch.jpg'
            ],
            [
                'id' => 7,
                'nama' => 'Coffee Hazelnut',
                'harga' => 23000,
                'img' => 'Coffee Hazelnut.jpg'
            ],
        ];

        return view('welcome', compact('menus'));
    }

    /**
     * Memproses data keranjang dan mengalihkan ke WhatsApp.
     */
    public function checkout(Request $request) 
    {
        // Validasi data yang masuk
        $request->validate([
            'cart_data' => 'required'
        ]);

        $items = json_decode($request->cart_data, true);
        
        // Cek jika keranjang kosong setelah didecode
        if (empty($items)) {
            return redirect()->back()->with('error', 'Keranjang masih kosong!');
        }

        $total = 0;
        $pesan = "Halo *Admin Tiang Besi*, saya ingin memesan:\n";
        $pesan .= "----------------------------------\n";

        foreach ($items as $item) {
            $qty = $item['qty'] ?? 1; // Pastikan ada nilai qty
            $subtotal = $item['harga'] * $qty;
            $pesan .= "✅ " . $item['nama'] . " (" . $qty . "x) - Rp " . number_format($subtotal, 0, ',', '.') . "\n";
            $total += $subtotal;
        }

        $pesan .= "----------------------------------\n";
        $pesan .= "*Total Pembayaran: Rp " . number_format($total, 0, ',', '.') . "*\n\n";
        $pesan .= "Mohon segera diproses ya, terima kasih!";

        // Ganti nomor di bawah ini dengan nomor WA tujuan (awali dengan 62)
        $no_hp = "628234182xxxx"; 
        
        // Generate URL WhatsApp
        $url = "https://wa.me/" . $no_hp . "?text=" . urlencode($pesan);

        return redirect()->away($url);
    }
}