<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coffee extends Model
{
    // Menentukan nama tabel jika berbeda dengan nama model
    protected $table = 'coffees';

    // Kolom yang boleh diisi secara massal
    protected $fillable = ['nama', 'harga', 'gambar'];
}