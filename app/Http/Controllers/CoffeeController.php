<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coffee; // Pastikan Model ini sudah dibuat
use Illuminate\Support\Facades\Cookie;

class CoffeeController extends Controller 
{
    /**
     * Menampilkan halaman utama dengan daftar menu kopi.
     */
    public function index() 
    {
        // 1. Database: Mengambil semua data dari tabel coffees
        // Saya sarankan gunakan variabel $produks agar sesuai dengan kode @foreach yang kita bahas tadi
        $produks = Coffee::all();

        // 2. Cookie: Menyimpan jam kunjungan terakhir selama 2 jam
        Cookie::queue('last_visit', now()->format('H:i:s'), 120);

        // 3. Mengarahkan ke view 'welcome' (atau 'index') dengan data produk
        return view('welcome', compact('produks'));
    }

    /**
     * Menangani proses pemesanan kopi menggunakan Session Flash.
     */
    public function pesan(Request $request) 
    {
        
        // Validasi sederhana (Opsional)
        $request->validate([
            'nama' => 'required'
        ]);

        // Session: Membuat pesan notifikasi sementara
        session()->flash('status', 'Pesanan ' . $request->nama . ' sedang diracik oleh barista!');
        
        return redirect()->back();
    }
}