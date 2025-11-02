<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'product_id',
        'quantity',
    ];

    // Relationship: Cart belongs to one Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Relationship: Cart belongs to one Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
