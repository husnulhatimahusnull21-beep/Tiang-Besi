<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu; // Import model Menu

class MenuController extends Controller
{
    public function index()
    {
        // Mengambil semua data menu dari database
        $menus = Menu::all();

        // Mengirim data ke view 'welcome' (sesuaikan dengan nama file blade kamu)
        return view('welcome', compact('menus'));
    }
}