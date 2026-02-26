<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceCategory extends Model
{
    use HasFactory;
    protected $table = 'price_categories';
    protected $fillable = [
        'id','title','image','description','start_price','end_price','created_at','updated_at'
    ];
}
