<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;
    protected $table="society";
    protected $fillable = [
        'society_id','society_name','city_id','area_code','zone','lat','lng','flag'
    ];
    public function city() {
        return $this->belongsTo('App\Models\City', 'city_id', 'city_id');
    }
}
