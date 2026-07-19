<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'image'];

    // 1 Category ke bahut saare Product honge
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
