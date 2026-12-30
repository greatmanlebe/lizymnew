<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'name',
        'price',
        'image',
        'category',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function seller()
    {
        return $this->belongsTo(\App\Models\Seller::class, 'seller_id', 'id');
    }

    protected static function booted(): void
    {
        static::deleting(function (Product $product) {
            if ($product->image) {
                $path = public_path('img/' . $product->image);
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
        });
    }
}
