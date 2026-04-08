<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Tambahkan baris ini agar Laravel mengizinkan penginputan data
    protected $fillable = [
    'nama_jaket',
    'deskripsi',
    'harga',
    'stok',
    'stok_s',
    'stok_m',
    'stok_l',
    'stok_xl',
    'image' // WAJIB ADA AGAR NAMA FILE TERSIMPAN
];
}
