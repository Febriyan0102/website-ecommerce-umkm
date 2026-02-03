<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukImage extends Model
{
    protected $table = 'produk_images'; // pastikan nama tabel sesuai migrasi
    protected $fillable = [
        'produk_id',
        'foto',
    ];
}
