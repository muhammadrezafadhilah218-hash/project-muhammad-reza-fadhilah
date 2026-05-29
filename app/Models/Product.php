<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_produk',
        'harga',
        'deskripsi',
        'gambar'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}