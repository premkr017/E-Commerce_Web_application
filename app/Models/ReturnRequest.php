<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    //
}
<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
class ReturnRequest extends Model{ protected $fillable=['order_id','reason','status']; protected $table='returns'; }
