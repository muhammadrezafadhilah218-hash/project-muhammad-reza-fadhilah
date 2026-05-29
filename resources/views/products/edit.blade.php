@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Produk</h2>

    <form action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data" class="mt-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $product->nama_produk) }}" required>
            @error('nama_produk')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ old('harga', $product->harga) }}" required>
            @error('harga')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $product->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar (opsional)</label>
            @if($product->gambar)
                <div class="mb-2">
                    <img src="{{ asset('uploads/'.$product->gambar) }}" alt="Gambar Produk" style="max-height:150px; object-fit:cover;">
                </div>
            @endif
            <input type="file" name="gambar" class="form-control" accept="image/*">
            @error('gambar')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/products" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

