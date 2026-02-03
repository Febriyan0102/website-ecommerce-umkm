@extends('layouts.template')

@section('content')
<div class="container mt-4">
    <h2>Checkout</h2>

    @if(count($cart) > 0)
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($cart as $item)
            @php $subtotal = $item['harga'] * $item['qty']; $total += $subtotal; @endphp
            <tr>
                <td>{{ $item['nama_produk'] }}</td>
                <td>Rp {{ number_format($item['harga'],2,',','.') }}</td>
                <td>{{ $item['qty'] }}</td>
                <td>Rp {{ number_format($subtotal,2,',','.') }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="3" class="text-end"><strong>Total</strong></td>
                <td><strong>Rp {{ number_format($total,2,',','.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <h4 class="mt-4">Data Pembeli</h4>
    <form action="{{ route('checkout.proses') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="COD">COD (Bayar di Tempat)</option>
                <option value="Transfer Bank">Transfer Bank</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success mt-3">Bayar Sekarang</button>
    </form>

    @else
    <p>Keranjang masih kosong.</p>
    @endif
</div>
@endsection
