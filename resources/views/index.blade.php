@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Produk</h2>

        <a href="/products/create" class="btn btn-primary">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">

        @forelse($products as $product)

            <div class="col-md-4 mb-4">

                <div class="card shadow-sm">

                    {{-- GAMBAR --}}
                    @if($product->gambar)
                        <img src="{{ asset('uploads/'.$product->gambar) }}"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;">
                    @endif

                    <div class="card-body">

                        {{-- NAMA PRODUK --}}
                        <h5 class="card-title">
                            {{ $product->nama_produk }}
                        </h5>

                        {{-- DESKRIPSI --}}
                        <p class="card-text">
                            {{ Str::limit($product->deskripsi, 80) }}
                        </p>

                        {{-- HARGA --}}
                        <h6 class="text-primary">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </h6>

                        {{-- BUTTON --}}
                        <div class="d-flex gap-2 mt-3">

                            <a href="/products/{{ $product->id }}/edit"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="/products/{{ $product->id }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin hapus produk ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada produk
                </div>
            </div>

        @endforelse

    </div>

</div>

@endsection