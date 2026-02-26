<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;
    protected $table = 'wishlist';
    protected $fillable = [
        'wish_id','product_id','varient_id','user_id'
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
