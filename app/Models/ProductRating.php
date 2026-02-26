<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductRating extends Model
{
    use HasFactory;
    protected $table = 'product_rating';
    protected $fillable = [
        'rate_id','store_id','varient_id','rating','description','user_id'
    ];
    public function productVarient() {
        return $this->belongsTo('App\Models\ProductVarient', 'varient_id', 'varient_id');
    }
    public function users() {
        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }
}
