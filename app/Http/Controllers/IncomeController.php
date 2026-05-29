<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index()
    {
        $payments = Payment::with('user')
            ->latest()
            ->get();

        $total = $payments->sum('total');

        $grouped = $payments->groupBy('payment_method')->map(fn ($group) => $group->sum('total'));

        return view('admin.income', compact('payments', 'total', 'grouped'));
    }
}


