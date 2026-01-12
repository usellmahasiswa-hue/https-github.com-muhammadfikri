<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'buyer_id',
        'seller_id',
        'amount',
        'total_price',
        'status', // 'pending', 'selesai', dll
    ];

    // Relasi ke produk yang dibeli
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi ke pembeli
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
}
