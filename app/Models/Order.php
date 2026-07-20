<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function items(){ return $this->hasMany(OrderItem::class); }
public function address(){ return $this->belongsTo(Address::class); }
}
<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Order extends Model{ protected $fillable=['user_id','order_id','total','status']; }
