<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id','name','slug','sku','description',
        'price','offer_price','discount','brand','stock',
        'is_new','is_bestseller','rating'
    ];

    // 1 Product 1 Category ka hoga
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // 1 Product ki bahut saari Images
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    // 1 Product ke bahut saare Variants
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}
