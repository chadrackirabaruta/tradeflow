<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'image', 
        'description',
        'price', 
        'quantity_available',
        'category_id',
        'supplier_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function sale_products()
    {
        return $this->hasMany(Sale_product::class);
    }
    
    public function purchase_products()
    {
        return $this->hasMany(Purchase_product::class);
    }
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

// In Product.php model
public static function countLowStockProducts($threshold = 10)
{
    return self::where('quantity_available', '<', $threshold)->count();
}

}
