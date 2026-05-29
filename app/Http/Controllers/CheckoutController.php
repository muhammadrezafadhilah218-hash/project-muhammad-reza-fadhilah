<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('checkout', compact('products'));
    }

    public function store(Request $request)
    {
        // Normalisasi payload items dari form:
        // bentuk dari blade: items[{product_id}][qty] & items[{product_id}][product_id]
        // Kita filter hanya qty > 0 agar validator dan perhitungan total aman.
        $rawItems = $request->input('items', []);
        $normalizedItems = [];

        foreach ($rawItems as $key => $item) {
            $qty = isset($item['qty']) ? (int) $item['qty'] : 0;

            if ($qty <= 0) {
                continue;
            }

            $productId = isset($item['product_id']) ? (int) $item['product_id'] : (is_numeric($key) ? (int) $key : 0);

            if ($productId <= 0) {
                continue;
            }

            $normalizedItems[] = [
                'product_id' => $productId,
                'qty' => $qty,
            ];
        }

        // Validasi setelah normalisasi
        $request->merge([
            'items' => $normalizedItems,
        ]);

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'payment_method' => 'required|string|in:tunai,transfer,e_wallet,kartu_kredit,kartu_debit',
            'payment_detail' => 'nullable|string|max:100',
        ]);

        $user = $request->user();

        DB::transaction(function () use ($request, $user) {
            $total = 0;
            $items = $request->input('items');

            // hitung total
            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = (int) $item['qty'];
                $total += $qty * (int) $product->harga;
            }

            $payment = Payment::create([
                'user_id' => $user->id,
                'payment_method' => $request->input('payment_method'),
                'payment_detail' => $request->input('payment_detail'),
                'total' => $total,
            ]);

            // buat order per item
            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = (int) $item['qty'];

                Order::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'payment_id' => $payment->id,
                ]);
            }
        });

        return redirect()->route('checkout.success')
            ->with('success', 'Checkout berhasil.');
    }


    public function success()
    {
        $user = request()->user();
        $payment = Payment::where('user_id', $user->id)->latest()->first();

        $total = $payment?->total ?? 0;
        $paymentMethod = $payment?->payment_method ?? null;
        $paymentDetail = $payment?->payment_detail ?? null;

        return view('checkout_success', compact('total', 'paymentMethod', 'paymentDetail'));
    }
}


