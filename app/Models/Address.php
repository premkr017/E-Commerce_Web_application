<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{

}
<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Address extends Model{ protected $fillable=['user_id','name','phone','address','city','state','pincode','type','is_default']; }
