@extends('layouts.template')
@section('content')
<div class="container py-4">

  <div class="row">
    {{-- SIDEBAR KATEGORI --}}
    <div class="col-lg-3 mb-4">
      <div class="card">
        <div class="card-header bg-primary text-white font-weight-bold">
          Kategori
        </div>
        <ul class="list-group list-group-flush">
          @foreach($listkategori as $kategori)
          <a href="{{ url('kategori/'.$kategori->slug_kategori) }}" class="text-decoration-none">
            <li class="list-group-item">{{ $kategori->nama_kategori }}</li>
          </a>
          @endforeach
        </ul>
      </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="col-lg-9">
      @if(isset($itemkategori))
        <h3 class="mb-4">{{ $itemkategori->nama_kategori }}</h3>
      @else
        <h3 class="mb-4">Semua Produk</h3>
      @endif

      <div class="row">
        @foreach($itemproduk as $produk)
        <div class="col-md-4 mb-4">
          <div class="card h-100 shadow-sm border-0 rounded-lg">
            
            {{-- GAMBAR PRODUK --}}
            <a href="{{ url('produk/'.$produk->slug_produk) }}">
              <div class="position-relative">
                <img src="{{ $produk->foto ? Storage::url($produk->foto) : asset('images/no-image.png') }}" 
                     class="card-img-top" style="height:220px; object-fit:cover;">
                
                @if(isset($produk->terjual))
                  <span class="badge badge-success position-absolute" style="top:10px; left:10px;">
                    Terjual {{ $produk->terjual }}
                  </span>
                @endif
              </div>
            </a>

            {{-- DETAIL PRODUK --}}
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">
                <a href="{{ url('produk/'.$produk->slug_produk) }}" class="text-decoration-none text-dark">
                  {{ $produk->nama_produk }}
                </a>
              </h5>

              <p class="text-primary font-weight-bold mb-3">
                Rp {{ number_format($produk->harga,0,',','.') }}
              </p>

              <div class="mt-auto d-flex justify-content-between align-items-center">
                <button class="btn btn-outline-secondary btn-sm">
                  <i class="far fa-heart"></i>
                </button>
                <a href="{{ url('produk/'.$produk->slug_produk) }}" class="btn btn-primary btn-sm">
                  Detail
                </a>
              </div>
            </div>

          </div>
        </div>
        @endforeach
      </div>

      {{-- PAGINATION --}}
      <div class="row mt-3">
        <div class="col">
          {{ $itemproduk->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
