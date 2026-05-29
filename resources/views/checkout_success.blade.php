@extends('layouts.app')

@section('content')
<div class="container">
    <div class="alert alert-success">
        Checkout berhasil.
    </div>

    <div class="alert alert-info">
        Total (pemasukan dari checkout) saat ini: Rp {{ number_format($total ?? 0, 0, ',', '.') }}
    </div>

    @if(!empty($paymentMethod))
        <div class="alert alert-light border">
            <b>Metode Pembayaran:</b> {{ $paymentMethod }}
            @if(!empty($paymentDetail))
                <div><b>Detail:</b> {{ $paymentDetail }}</div>
            @endif
        </div>
    @endif

    <a href="/checkout" class="btn btn-primary">Checkout lagi</a>
    <a href="/products" class="btn btn-outline-secondary">Lihat Produk</a>
</div>
@endsection



