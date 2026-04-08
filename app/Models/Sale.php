<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan kolom diisi otomatis
    protected $fillable = [
        'user_id',
        'nama_produk',
        'ukuran',
        'jumlah',
        'total_harga',
        'payment_method'
    ];

    // Relasi ke User (Agar nama pembeli muncul di laporan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
