<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LatihanController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\SlideshowController;
use App\Http\Controllers\ProdukPromoController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/halo', function() {
//     return "Hallo Nama Saya Albert";
// });

 Route::get('/latihan', [LatihanController::class, 'index']);
Route::get('/blog/{idblog}', [LatihanController::class, 'blog']);
 Route::get('/blog/{idblog}/komentar/{idkomentar}', [LatihanController::class, 'komentar']);
 Route::get('/beranda',[LatihanController::class, 'beranda']);

Route::get('/', [HomepageController::class, 'index']);

Route::get('/about', [HomepageController::class, 'about']);

Route::get('/kontak', [HomepageController::class, 'kontak']);

Route::get('/kategori', [HomepageController::class, 'kategori']);
Route::get('/', [HomepageController::class, 'index']); 
// Lihat keranjang
Route::get('/keranjang', [App\Http\Controllers\CartController::class, 'index'])->name('keranjang');

// Tambah ke keranjang
Route::post('/keranjang/tambah', [App\Http\Controllers\CartController::class, 'tambah'])->name('keranjang.tambah');

// Hapus item dari keranjang
Route::post('/keranjang/hapus/{id}', [App\Http\Controllers\CartController::class, 'hapus'])->name('keranjang.hapus');

// Update jumlah
Route::post('/keranjang/update/{id}', [App\Http\Controllers\CartController::class, 'update'])->name('keranjang.update');

// Halaman checkout
Route::get('/checkout', [App\Http\Controllers\CartController::class, 'checkout'])->name('checkout');

// Proses checkout
Route::post('/checkout', [App\Http\Controllers\CartController::class, 'prosesCheckout'])->name('checkout.proses');



// list kategori
Route::get('/kategori', [HomepageController::class, 'kategori']);

// produk per kategori (pakai slug)
Route::get('/kategori/{slug}', [HomepageController::class, 'kategoribyslug']);

// semua produk
Route::get('/produk', [HomepageController::class, 'produk']);

// detail produk (slug / id)
Route::get('/produk/{slug}', [HomepageController::class, 'produkdetail']);


Route::group(['prefix' => 'admin', 'middleware'=>'auth'], function() {
    Route::get('/', [DashboardController::class, 'index'])->name('admin');

    //Tambahan route package kategori
    Route::resource('/kategori', KategoriController::class)->names('kategori');
    // upload image kategori
      Route::post('imagekategori', [KategoriController::class, 'uploadimage']);
      // hapus image kategori
      Route::delete('imagekategori/{id}', [KategoriController::class, 'deleteimage']);

    //Tambahan route package produk
    Route::resource('/produk', ProdukController::class)->names('produk');

    // upload image produk
      Route::post('produkimage', [ProdukController::class, 'uploadimage']);
      // hapus image produk
      Route::delete('produkimage/{id}', [ProdukController::class, 'deleteimage']);

    //Tambahan route package customer
    Route::resource('/customer', CustomerController::class)->names('customer');

    //Tambahan route package transaksi
    Route::resource('/transaksi', TransaksiController::class)->names('transaksi');

    //Tambahan route package user
    Route::get('/profil', [UserController::class, 'index'])->name('profil');
    Route::get('/setting', [UserController::class, 'setting'])->name('setting');

    // image
      Route::get('image', [ImageController::class, 'index'])->name('image.index');
      // simpan image
      Route::post('image', [ImageController::class, 'store'])->name('image.store');
      // hapus image by id
      Route::delete('image/{id}', [ImageController::class, 'destroy'])->name('image.destroy');

      // slideshow
      Route::resource('slideshow', SlideshowController::class)->names('slideshow');

      // produk promo
      Route::resource('promo', ProdukPromoController::class)->names('promo');

      // load async produk
      Route::get('loadprodukasync/{id}', [ProdukController::class, 'loadasync']);
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
