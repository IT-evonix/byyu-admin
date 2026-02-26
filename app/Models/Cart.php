<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $table = 'cart';
    protected $fillable = [
        'cart_id','product_id','varient_id','user_id','qty','added_to_cart'
    ];
    public function product() {
        return $this->hasOne('App\Models\Product', 'product_id', 'product_id');
    }
    public function productVarient() {
        return $this->hasOne('App\Models\ProductVarient', 'varient_id', 'varient_id');
    }
    public function user() {
        return $this->hasOne('App\Models\User', 'user_id', 'id');
    }
}
