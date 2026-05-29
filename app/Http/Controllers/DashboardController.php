<?php

namespace App\Http\Controllers;

use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();

        return view('dashboard', compact('totalProduk'));

        
    }
}
    
