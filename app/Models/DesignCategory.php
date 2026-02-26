<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesignCategory extends Model
{
    use HasFactory;
    protected $table = 'design_categories';
    protected $fillable = [
        'id','title','image','description','created_at','updated_at'
    ];
}
