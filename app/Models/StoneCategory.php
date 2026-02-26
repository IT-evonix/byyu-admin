<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoneCategory extends Model
{
    use HasFactory;
    protected $table = 'stone_categories';
    protected $fillable = [
        'id','title','image','description','created_at','updated_at'
    ];
}
