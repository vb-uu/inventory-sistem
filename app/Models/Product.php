<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'no',
        'name',
        'category',
        'price',
        'stock',
    ];

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class);
    }
}
