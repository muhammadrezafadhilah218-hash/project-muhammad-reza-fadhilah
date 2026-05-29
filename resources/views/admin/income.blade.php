@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Pemasukan Uang (Checkout)</h2>
        <a href="/dashboard" class="btn btn-outline-secondary">Dashboard</a>
    </div>

    <div class="alert alert-info">
        <b>Total Pemasukan:</b> Rp {{ number_format($total ?? 0, 0, ',', '.') }}
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header">Ringkasan per Jenis Pembayaran</div>
        <div class="card-body">
            @php
                $groupedSafe = $grouped ?? collect();
            @endphp
            @if($groupedSafe->isEmpty())
                <div class="text-muted">Belum ada transaksi.</div>
            @else
                <div class="row">
                    @foreach($groupedSafe as $method => $amount)
                        <div class="col-md-4 mb-2">
                            <div class="p-3 border rounded">
                                <div class="fw-bold">{{ $method }}</div>
                                <div>Rp {{ number_format($amount, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            Detail Transaksi (Payments)
        </div>
        <div class="card-body">
            @if($payments->count() === 0)
                <div class="text-muted">Belum ada transaksi.</div>
            @else
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Metode</th>
                            <th>Detail</th>
                            <th>Total</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>{{ $payment->payment_method }}</td>
                                <td>{{ $payment->payment_detail ?? '-' }}</td>
                                <td>Rp {{ number_format($payment->total, 0, ',', '.') }}</td>
                                <td>{{ $payment->created_at }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection


