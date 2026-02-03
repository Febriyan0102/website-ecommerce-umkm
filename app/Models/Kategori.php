<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;   // tambahkan ini supaya relasi user tidak error
use App\Models\Produk; // tambahkan ini supaya bisa relasi produk

class Kategori extends Model
{
    protected $table = 'kategoris';
    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'slug_kategori',
        'deskripsi_kategori',
        'status',
        'foto',
        'user_id',
    ];

    // user yang menginput data kategori
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    // relasi ke produk
    public function produk() {
        return $this->hasMany(Produk::class, 'kategori_id');
    }
}
