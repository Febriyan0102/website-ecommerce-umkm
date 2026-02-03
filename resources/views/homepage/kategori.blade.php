@extends('layouts.template')
@section('content')

<div class="container">

{{-- KATEGORI --}}
<div class="row mt-4">
    <div class="col-12 mb-4">
        <h2 class="text-center">Kategori Produk</h2>
    </div>

    @foreach($itemkategori as $k)
    <div class="col-md-4">
        <div class="card mb-4 shadow-sm">
            <a href="{{ url('kategori/'.$k->slug_kategori) }}">
                <img src="{{ $k->foto ? Storage::url($k->foto) : asset('images/no-image.png') }}"
                     class="card-img-top">
            </a>
            <div class="card-body text-center">
                <a href="{{ url('kategori/'.$k->slug_kategori) }}" class="text-decoration-none">
                    <p class="card-text">{{ $k->nama_kategori }}</p>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- PRODUK --}}
<div class="row mt-4">
    <div class="col-12 mb-4">
        <h2 class="text-center">Produk Terbaru</h2>
    </div>

    @foreach($itemproduk as $p)
    <div class="col-md-4">
        <div class="card mb-4 shadow-sm">
            <a href="{{ url('produk/'.$p->slug_produk) }}">
                <img src="{{ $p->foto ? Storage::url($p->foto) : asset('images/no-image.png') }}"
                     class="card-img-top">
            </a>
            <div class="card-body">
                <a href="{{ url('produk/'.$p->slug_produk) }}" class="text-decoration-none">
                    <p class="card-text">{{ $p->nama_produk }}</p>
                </a>
                <div class="row mt-3">
                    <div class="col"></div>
                    <div class="col-auto">
                        <strong>Rp {{ number_format($p->harga) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

</div>
@endsection
