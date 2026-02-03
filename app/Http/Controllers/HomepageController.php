<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Slideshow;
use App\Models\ProdukPromo;

class HomepageController extends Controller
{
    // ==============================
    // HOMEPAGE
    // ==============================
    public function index()
    {
        $itemproduk = Produk::where('status','publish')
            ->orderBy('created_at','desc')
            ->limit(6)
            ->get();

        $itempromo = ProdukPromo::with('produk')
            ->orderBy('created_at','desc')
            ->limit(6)
            ->get();

        $itemkategori = Kategori::where('status','publish')
            ->orderBy('nama_kategori','asc')
            ->limit(6)
            ->get();

        $itemslide = Slideshow::orderBy('created_at','desc')->get();

        return view('homepage.index', [
            'title' => 'Homepage',
            'itemproduk' => $itemproduk,
            'itempromo' => $itempromo,
            'itemkategori' => $itemkategori,
            'itemslide' => $itemslide,
        ]);
    }

    // ==============================
    // ABOUT
    // ==============================
    public function about()
    {
        return view('homepage.about', [
            'title' => 'Tentang Kami'
        ]);
    }

    // ==============================
    // KONTAK
    // ==============================
    public function kontak()
    {
        return view('homepage.kontak', [
            'title' => 'Kontak Kami'
        ]);
    }

    // ==============================
    // HALAMAN KATEGORI (LIST KATEGORI + PRODUK TERBARU)
    // ==============================
    public function kategori()
    {
        $itemkategori = Kategori::where('status','publish')
            ->orderBy('nama_kategori','asc')
            ->get();

        $itemproduk = Produk::where('status','publish')
            ->orderBy('created_at','desc')
            ->limit(6)
            ->get();

        return view('homepage.kategori', [
            'title' => 'Kategori Produk',
            'itemkategori' => $itemkategori,
            'itemproduk' => $itemproduk
        ]);
    }

    // ==============================
    // PRODUK BERDASARKAN KATEGORI (slug)
    // ==============================
    public function kategoribyslug(Request $request, $slug)
    {
        $itemkategori = Kategori::where('slug_kategori',$slug)
            ->where('status','publish')
            ->firstOrFail();

        $itemproduk = Produk::where('kategori_id', $itemkategori->id)
            ->where('status','publish')
            ->orderBy('created_at','desc')
            ->paginate(12);

        $listkategori = Kategori::where('status','publish')
            ->orderBy('nama_kategori','asc')
            ->get();

        return view('homepage.produk', [
            'title' => $itemkategori->nama_kategori,
            'itemproduk' => $itemproduk,
            'listkategori' => $listkategori,
            'itemkategori' => $itemkategori,
        ]);
    }

    // ==============================
    // SEMUA PRODUK
    // ==============================
    public function produk()
    {
        $itemproduk = Produk::where('status','publish')
            ->orderBy('created_at','desc')
            ->paginate(12);

        $listkategori = Kategori::where('status','publish')
            ->orderBy('nama_kategori','asc')
            ->get();

        return view('homepage.produk', [
            'title' => 'Semua Produk',
            'itemproduk' => $itemproduk,
            'listkategori' => $listkategori
        ]);
    }

    // ==============================
    // DETAIL PRODUK
    // ==============================
    public function produkdetail($id)
    {
        $itemproduk = Produk::with('images')
            ->where('slug_produk', $id)
            ->orWhere('id', $id)
            ->where('status','publish')
            ->firstOrFail();

        return view('homepage.produkdetail', [
            'title' => $itemproduk->nama_produk,
            'itemproduk' => $itemproduk
        ]);
    }
}
