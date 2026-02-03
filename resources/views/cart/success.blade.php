@extends('layouts.template')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Detail Transaksi</h2>

    @if($transaksi->count() > 0)
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @foreach($transaksi as $item)
                    @php $grandTotal += $item->total; @endphp
                    <tr>
                        <td>{{ $item->nama_produk }}</td>
                        <td>Rp {{ number_format($item->harga, 2, ',', '.') }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>Rp {{ number_format($item->total, 2, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total Pembayaran</th>
                        <th>Rp {{ number_format($grandTotal, 2, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>

            <div class="mt-4">
                <h5>Data Pembeli</h5>
                <ul class="list-group">
                    <li class="list-group-item"><strong>Nama:</strong> {{ $transaksi[0]->nama_pembeli }}</li>
                    <li class="list-group-item"><strong>Alamat:</strong> {{ $transaksi[0]->alamat }}</li>
                    <li class="list-group-item"><strong>Metode Pembayaran:</strong> {{ $transaksi[0]->metode_pembayaran }}</li>
                </ul>
            </div>

            <div class="mt-4 text-center">
                <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Kembali ke Home</a>
            </div>
        </div>
    </div>
    @else
    <p>Transaksi tidak ditemukan.</p>
    @endif
</div>
@endsection
