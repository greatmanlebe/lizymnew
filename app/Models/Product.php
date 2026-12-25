<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

    class Product extends Model
        {
            use HasFactory;

        protected $fillable = [
            'seller_id',
            'name',
            'price',        // Just the field name, no type definition
            'image',
            'category',
            'description',
        ];

        // If you want to cast the price to a decimal, use the $casts property instead
        protected $casts = [
            'price' => 'decimal:2', // This is where type casting belongs
        ];
            public function seller()
                {
                    return $this->belongsTo(\App\Models\Seller::class, 'seller_id', 'id');
                }

        }
