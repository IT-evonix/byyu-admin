<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVarient extends Model
{
    use HasFactory;
    protected $table = 'product_varient';
    protected $fillable = [
        'varient_id','product_id','quantity','unit','carat','base_mrp','base_price','description','varient_image','ean','added_by','approved'
    ];
    public function product() {
        return $this->belongsTo('App\Models\Product', 'product_id', 'product_id');
    }
    public function productRating() {
        return $this->hasMany('App\Models\ProductRating', 'varient_id', 'varient_id');
    }
}
