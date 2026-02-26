<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedAddresses extends Model
{
    use HasFactory;
    protected $table = 'saved_address';
    protected $fillable = [
        'user_id','name','country_code','prefix_code','phone_number','building_villa','street','email','area','city','landmark','created_at','society','lat','lng'
    ];
    public function users() {
        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }
    public function cityDetail() {
        return $this->belongsTo('App\Models\City', 'city', 'city_id');
    }
    public function areaDetail() {
        return $this->belongsTo('App\Models\Area', 'area', 'society_id');
    }
}
