<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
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

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchase_products()
    {
        return $this->hasMany(Purchase_product::class);
    }
    
}
