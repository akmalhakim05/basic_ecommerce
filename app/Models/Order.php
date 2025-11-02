<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model{
    
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'product_id',
        'quantity',
        'total_price',
    ];

    // Relationship: Order belongs to one Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Relationship: Order belongs to one Product
    public function product(){
        return $this->belongsTo(Product::class);
    }
}
