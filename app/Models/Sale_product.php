<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale_product extends Model
{
    use HasFactory;

    // Fields that can be mass-assigned
    protected $fillable = [
        'sale_id', 
        'product_id',
        'unit_price', 
        'quantity',
        'discount',   // This line allows mass assignment of the discount field
        'tax'         // This line allows mass assignment of the tax field
    ];

    /**
     * Get the user that owns the sale product.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the supplier associated with the sale product.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the sale that owns the sale product.
     */
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Get the product associated with the sale product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
