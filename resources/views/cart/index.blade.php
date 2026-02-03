@extends('layouts.template')

{{-- Atur judul halaman supaya tidak error di template --}}
@section('title', 'Keranjang Belanja')

@section('content')
<div class="container mt-4">
    <h2>Keranjang Belanja</h2>

    @if(count($cart) > 0)
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart as $item)
            <tr>
                <td>{{ $item['nama_produk'] }}</td>
                <td>Rp {{ number_format($item['harga'], 2, ',', '.') }}</td>
                <td>
                    <form action="{{ route('keranjang.update', $item['id']) }}" method="POST" class="d-flex">
                        @csrf
                        <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="form-control mr-2" style="width:80px;">
                        <button class="btn btn-primary btn-sm">Update</button>
                    </form>
                </td>
                <td>Rp {{ number_format($item['harga'] * $item['qty'], 2, ',', '.') }}</td>
                <td>
                    <form action="{{ route('keranjang.hapus', $item['id']) }}" method="POST">
                        @csrf
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
            <tr>
                <td colspan="3" class="text-end"><strong>Total</strong></td>
                <td colspan="2"><strong>Rp {{ number_format($total, 2, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>
    
    {{-- Tombol Checkout menuju halaman checkout --}}
    <a href="{{ route('checkout') }}" class="btn btn-success">Checkout</a>
    
    @else
    <p>Keranjang masih kosong.</p>
    @endif
</div>
@endsection
