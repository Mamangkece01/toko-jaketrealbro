<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $fillable = ['user_id', 'nama_produk', 'harga_satuan', 'jumlah', 'total_harga'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
