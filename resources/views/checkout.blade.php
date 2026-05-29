@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Checkout</h2>
        <a href="/products" class="btn btn-outline-secondary">Kembali</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf

        <div class="row">
            @foreach($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        @if($product->gambar)
                            <img src="{{ asset('uploads/'.$product->gambar) }}" class="card-img-top" style="height:200px;object-fit:cover;" />
                        @else
                            <img src="https://via.placeholder.com/300" class="card-img-top" style="height:200px;object-fit:cover;" />
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->nama_produk }}</h5>
                            <p class="card-text" style="flex:1">
                                {{ \Illuminate\Support\Str::limit($product->deskripsi, 80) }}
                            </p>
                            <h6 class="text-primary">Rp {{ number_format($product->harga, 0, ',', '.') }}</h6>

                            <div class="mt-3">
                                <label class="form-label">Qty</label>
                                <input type="number" min="0" name="items[{{ $product->id }}][qty]" value="0" class="form-control" />
                                <input type="hidden" name="items[{{ $product->id }}][product_id]" value="{{ $product->id }}" />
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5 class="mb-3">Jenis Pembayaran</h5>

                <div class="mb-2">
                    <label class="form-check-label me-3">
                        <input class="form-check-input" type="radio" name="payment_method" value="tunai" checked>
                        Tunai
                    </label>
                    <label class="form-check-label me-3">
                        <input class="form-check-input" type="radio" name="payment_method" value="transfer">
                        Transfer Bank
                    </label>
                    <label class="form-check-label me-3">
                        <input class="form-check-input" type="radio" name="payment_method" value="e_wallet">
                        E-Wallet
                    </label>
                </div>

                <div class="mb-2">
                    <label class="form-check-label me-3">
                        <input class="form-check-input" type="radio" name="payment_method" value="kartu_kredit">
                        Kartu Kredit
                    </label>
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="payment_method" value="kartu_debit">
                        Kartu Debit
                    </label>
                </div>

                <div class="mt-3">
                    <label class="form-label">Detail (opsional)</label>
                    <input type="text" name="payment_detail" class="form-control" placeholder="contoh: BCA / Gopay / Mandiri / No. Ref" />
                </div>
            </div>
        </div>

        <button class="btn btn-primary mt-3" type="submit">Selesaikan Checkout</button>
    </form>
</div>

<script>
    // Remove qty=0 items before submit
    document.querySelector('form')?.addEventListener('submit', function (e) {
        const form = e.target;
        const inputs = form.querySelectorAll('input[name^="items"][name$="[qty]"]');
        const items = {};
        inputs.forEach(input => {
            const match = input.name.match(/items\[(\d+)\]\[qty\]/);
            if (!match) return;
            const id = match[1];
            const qty = parseInt(input.value || '0', 10);
            if (qty > 0) {
                const productIdField = form.querySelector(`input[name="items[${id}][product_id]"]`);
                const productId = productIdField ? productIdField.value : id;
                items[id] = { qty, product_id: productId };
            }
        });

        // If none selected, stop with alert
        if (Object.keys(items).length === 0) {
            e.preventDefault();
            alert('Pilih minimal 1 produk dengan qty > 0');
            return false;
        }

        // Build minimal payload by disabling zero qty fields so validation passes.
        // We cannot easily rewrite FormData with standard HTML submit without JS; instead
        // we set qty=0 fields to disabled.
        inputs.forEach(input => {
            const match = input.name.match(/items\[(\d+)\]\[qty\]/);
            if (!match) return;
            const id = match[1];
            const qty = parseInt(input.value || '0', 10);
            if (qty <= 0) input.disabled = true;
            else input.disabled = false;
        });

        // Hidden product_id fields for disabled qty should be disabled as well.
        Object.keys(items).forEach(id => {
            const hidden = form.querySelector(`input[name="items[${id}][product_id]"]`);
            if (hidden) hidden.disabled = false;
        });
        document.querySelectorAll('input[name^="items"][name$="[product_id]"]').forEach(hidden => {
            hidden.disabled = !Object.prototype.hasOwnProperty.call(items, hidden.name.match(/items\[(\d+)\]/)?.[1]);
        });
    });
</script>
@endsection

