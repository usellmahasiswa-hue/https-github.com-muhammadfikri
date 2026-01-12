<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal (Mass Assignment).
     * Pastikan 'stock' dan 'user_id' ada di sini agar data tersimpan ke DB.
     */
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'price',
        'stock',
        'category',
        'images',
        'status',
    ];

    /**
     * Casting data otomatis.
     * Mengubah JSON di database menjadi Array agar bisa dilooping di Blade.
     */
    protected $casts = [
        'images' => 'array',
        'price' => 'integer',
        'stock' => 'integer',
    ];

    /**
     * Relasi ke User (Penjual).
     * Menghubungkan kolom 'user_id' di tabel products ke 'id' di tabel users.
     */
    public function user()
    {
        // belongsTo akan mencari data User berdasarkan user_id produk
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name' => 'Penjual Terhapus', // Mencegah error jika akun penjual sudah tidak ada
        ]);
    }

    /**
     * Accessor (Opsional): Untuk memudahkan pemanggilan gambar pertama.
     * Digunakan di Blade: {{ $product->first_image }}
     */
    public function getFirstImageAttribute()
    {
        if ($this->images && count($this->images) > 0) {
            return asset('storage/' . $this->images[0]);
        }
        return asset('images/no-image.png'); // Ganti dengan path gambar default Anda
    }
}