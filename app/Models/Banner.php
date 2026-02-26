<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Auth;
class Banner extends Model
{
    use HasFactory;
    protected $table = 'banner';
    protected $fillable = [
        'image','url','status','banner_support_image'
    ];
}
