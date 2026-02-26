<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'cat_id','title','slug','url','image','parent','level','description','status','added_by','tax_type','tax_name','tax_per','tx_id','order_list','discount_per','sequence_list'
    ];
    public function parentCategory() {
        return $this->belongsTo('App\Models\Category', 'parent', 'cat_id');
     }
 
     public function children() {
         return $this->hasMany('App\Models\Category', 'parent', 'cat_id');
     }

     public function products() {
        return $this->hasMany('App\Models\Product', 'cat_id', 'cat_id');
    }
}
