@extends('layouts.template')

@push('styles')
<style>
  .product-images {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
  }
  .product-main-image {
    width: 100%;
    height: 400px;
    object-fit: cover;
  }
  .product-thumbnails {
    margin-top: 10px;
  }
  .product-thumbnails img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    margin-right: 10px;
    cursor: pointer;
    border-radius: 8px;
    border: 2px solid transparent;
  }
  .product-thumbnails img.active {
    border-color: #2563eb;
  }
  .product-detail h2 {
    font-weight: 700;
  }
  .price {
    font-size: 1.5rem;
    font-weight: 800;
    color: #dc2626;
  }
  .btn-buy {
    background-color: #2563eb;
    color: white;
    font-weight: 700;
  }
  .btn-buy:hover {
    background-color: #1d4ed8;
    color: white;
  }
</style>
@endpush

@section('content')
<div class="container py-4">

  {{-- Flash message --}}
  @if(session('success'))
  <div class="alert alert-success">
      {{ session('success') }}
  </div>
  @endif

  <div class="row">
    <!-- Gambar Produk -->
    <div class="col-md-6">
      <div class="product-images">
        <img id="mainImage" src="{{ $itemproduk->foto ? Storage::url($itemproduk->foto) : asset('images/no-image.png') }}" 
             class="product-main-image mb-3" alt="{{ $itemproduk->nama_produk }}">

        <div class="product-thumbnails d-flex">
          @foreach($itemproduk->images as $img)
          <img src="{{ Storage::url($img->foto) }}" 
               onclick="document.getElementById('mainImage').src='{{ Storage::url($img->foto) }}'"
               alt="Thumbnail">
          @endforeach
        </div>
      </div>
    </div>

    <!-- Detail Produk -->
    <div class="col-md-6 product-detail">
      <h2>{{ $itemproduk->nama_produk }}</h2>
      <p>Kategori: 
        <a href="{{ url('kategori/'.$itemproduk->kategori->slug_kategori) }}" class="text-decoration-none">
          {{ $itemproduk->kategori->nama_kategori }}
        </a>
      </p>
      <p class="price">Rp {{ number_format($itemproduk->harga,0,',','.') }}</p>
      <p>Stok: {{ $itemproduk->qty ?? '0' }} {{ $itemproduk->satuan }}</p>

      <div class="mt-3 mb-4">
        {{-- Form Tambah ke Keranjang --}}
        <form action="{{ route('keranjang.tambah') }}" method="POST" class="d-inline">
          @csrf
          <input type="hidden" name="id" value="{{ $itemproduk->id }}">
          <button type="submit" class="btn btn-buy btn-lg">Tambah ke Keranjang</button>
        </form>

        <button class="btn btn-outline-secondary btn-lg ml-2">Wishlist</button>
      </div>

      <hr>

      <h5>Deskripsi Produk</h5>
      <p>{!! nl2br(e($itemproduk->deskripsi_produk)) !!}</p>
    </div>
  </div>

  <!-- Produk Terkait -->
  @if(isset($itemproduk->kategori) && $itemproduk->kategori->produk()->where('id','!=',$itemproduk->id)->count() > 0)
  <div class="row mt-5">
    <div class="col-12">
      <h4>Produk Lainnya dari Kategori {{ $itemproduk->kategori->nama_kategori }}</h4>
    </div>
    @foreach($itemproduk->kategori->produk()->where('id','!=',$itemproduk->id)->take(4)->get() as $related)
    <div class="col-md-3 mt-3">
      <div class="card h-100">
        <a href="{{ url('produk/'.$related->slug_produk) }}">
          <img src="{{ $related->foto ? Storage::url($related->foto) : asset('images/no-image.png') }}" 
               class="card-img-top" alt="{{ $related->nama_produk }}">
        </a>
        <div class="card-body">
          <p class="card-text">{{ $related->nama_produk }}</p>
          <p class="font-weight-bold text-danger">Rp {{ number_format($related->harga,0,',','.') }}</p>
        </div>
      </div>
    </div>
    @endforeach
  </div>
  @endif
</div>
@endsection
