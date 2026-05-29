@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard Admin</h2>
        <div class="d-flex gap-2">
            <a href="/checkout" class="btn btn-primary">Checkout</a>
            <a href="/admin/income" class="btn btn-outline-success">Pemasukan</a>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <p class="mb-0"><b>Total Produk:</b> {{ $totalProduk ?? 0 }}</p>
        </div>
    </div>
</div>
@endsection

