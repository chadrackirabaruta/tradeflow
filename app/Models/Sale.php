<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $casts = [
        'date' => 'datetime',
    ];
    
    protected $fillable = [
        'user_id', 
        'supplier_id', 
        'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function sale_products()
    {
        return $this->hasMany(Sale_product::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
