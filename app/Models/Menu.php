<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
    'nama',
    'kategori', // 🔥 WAJIB ADA INI
    'harga',
    'gambar'
];
}