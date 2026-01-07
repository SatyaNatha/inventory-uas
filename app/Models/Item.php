<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\StockTransaction;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'quantity',
        'price',
        'image',
        'created_by',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function getStockAttribute()
    {
        $stockIn = $this->stockTransactions()
            ->where('type', 'in')
            ->sum('quantity');

        $stockOut = $this->stockTransactions()
            ->where('type', 'out')
            ->sum('quantity');

        return $stockIn - $stockOut;
    }

    public function getAssetValueAttribute()
    {
        return $this->stock * $this->price;
    }

}
