<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori; // tambahkan ini
use App\Models\User;     // tambahkan ini
use App\Models\ProdukImage; // tambahkan ini jika pakai relasi images

class Produk extends Model
{
    protected $table = 'produks';
    protected $fillable = [
        'kategori_id',
        'user_id',
        'kode_produk',
        'nama_produk',
        'slug_produk',
        'deskripsi_produk',
        'foto',
        'qty',
        'satuan',
        'harga',
        'status',
    ];

    // relasi kategori
    public function kategori() {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // relasi user
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    // relasi images
    public function images() {
        return $this->hasMany(ProdukImage::class, 'produk_id');
    }
}
