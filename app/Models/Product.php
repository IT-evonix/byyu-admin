<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Auth;
class Product extends Model
{
    use HasFactory;
    protected $table = 'product';
    protected $fillable = [
        'product_id','cat_id','brand_id','product_name','product_image','type','hide','added_by','approved','is_subscription','product_thumbnail'
    ];
    public function varient() {
        return $this->hasMany('App\Models\ProductVarient', 'product_id', 'product_id');
    }
    public function images() {
        return $this->hasMany('App\Models\ProductImage', 'product_id', 'product_id')->where('type',1);
    }
    public function mainImage() {
        return $this->hasMany('App\Models\ProductImage', 'product_id', 'product_id')->where('type',0);
    }
    public function collections() {
        return $this->hasMany('App\Models\ProductCollection', 'product_id', 'product_id');
    }
    public function wishlist() {
        return $this->belongsTo('App\Models\Wishlist', 'product_id', 'product_id')->where('user_id',Auth::guard('frontend')->user()->id);
    }
}
