<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomePage extends Model
{
    use HasFactory;
    protected $table = 'home_page_section';
    protected $fillable = [
        'title','section','description','image','created_at','updated_at'
    ];
}