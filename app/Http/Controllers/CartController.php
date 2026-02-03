<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('cart.index', [
            'cart' => $cart,
            'total' => $total,
            'title' => 'Keranjang Belanja'
        ]);
    }

    public function tambah(Request $request)
    {
        $produk = Produk::findOrFail($request->id);
        $cart = session()->get('cart', []);
        if (isset($cart[$produk->id])) {
            $cart[$produk->id]['qty']++;
        } else {
            $cart[$produk->id] = [
                'id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'harga' => $produk->harga,
                'qty' => 1,
                'foto' => $produk->foto
            ];
        }
        session()->put('cart', $cart);
        return redirect()->route('keranjang')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function hapus($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('keranjang')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['qty'] = max(1, (int)$request->qty);
            session()->put('cart', $cart);
        }
        return redirect()->route('keranjang')->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('cart.checkout', [
            'cart' => $cart,
            'total' => $total,
            'title' => 'Checkout'
        ]);
    }

    public function prosesCheckout(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'metode_pembayaran' => 'required|string'
        ]);

        $cart = session()->get('cart', []);
        if (!$cart || count($cart) == 0) {
            return redirect()->route('keranjang')->with('error', 'Keranjang masih kosong.');
        }

        // Simpan transaksi dan ambil ID transaksi terakhir
        $transaksiIds = [];
        foreach ($cart as $item) {
            $id = DB::table('transaksi')->insertGetId([
                'produk_id' => $item['id'],
                'nama_produk' => $item['nama_produk'],
                'harga' => $item['harga'],
                'qty' => $item['qty'],
                'total' => $item['harga'] * $item['qty'],
                'nama_pembeli' => $request->nama,
                'alamat' => $request->alamat,
                'metode_pembayaran' => $request->metode_pembayaran,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $transaksiIds[] = $id;
        }

        // Kosongkan keranjang
        session()->forget('cart');

        // Ambil transaksi yang baru saja dibuat
        $transaksi = DB::table('transaksi')
            ->whereIn('id', $transaksiIds)
            ->get();

        // Tampilkan halaman detail transaksi
        return view('cart.success', [
            'transaksi' => $transaksi,
            'title' => 'Detail Transaksi'
        ]);
    }
}
