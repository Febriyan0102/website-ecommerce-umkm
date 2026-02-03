<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    protected $fillable = [
        'produk_id', 'nama_produk', 'harga', 'qty', 'total', 
        'nama_pembeli', 'alamat', 'metode_pembayaran'
    ];
}
