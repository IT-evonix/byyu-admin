<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCollection extends Model
{
    use HasFactory;
    protected $table = 'product_collection';
    protected $fillable = [
        'product_id','collection'
    ];
    public function product() {
        return $this->belongsTo('App\Models\Product', 'product_id', 'product_id');
    }
}
